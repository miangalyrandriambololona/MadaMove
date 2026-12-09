<?php

declare(strict_types=1);

class AuthController
{
    private UserRepository $userRepo;

    public function __construct(UserRepository $userRepo)
    {
        $this->userRepo = $userRepo;
    }

    private function demarrerSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

    public function registerForm(): void
    {
        $this->demarrerSession();

        if (!empty($_SESSION['user_id'])) {
            Flight::redirect('/');
            return;
        }

        $errors = $_SESSION['register_errors'] ?? [];
        $old    = $_SESSION['register_old'] ?? [];
        unset($_SESSION['register_errors'], $_SESSION['register_old']);

        Flight::render('auth/inscription', [
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function register(): void
    {
        $this->demarrerSession();

        if (!empty($_SESSION['user_id'])) {
            Flight::redirect('/');
            return;
        }

        $raw = Flight::request()->data->getData();

        $nom             = trim((string)($raw['nom'] ?? ''));
        $email           = trim((string)($raw['email'] ?? ''));
        $motDePasse      = (string)($raw['mot_de_passe'] ?? '');
        $confirmationMdp = (string)($raw['mot_de_passe_confirmation'] ?? '');

        $errors = [];

        if ($nom === '') {
            $errors['nom'] = 'Le nom est obligatoire.';
        } elseif (mb_strlen($nom) < 2) {
            $errors['nom'] = 'Le nom doit contenir au moins 2 caractères.';
        } elseif (mb_strlen($nom) > 120) {
            $errors['nom'] = 'Le nom ne doit pas dépasser 120 caractères.';
        }

        if ($email === '') {
            $errors['email'] = 'L\'adresse e-mail est obligatoire.';
        } elseif (mb_strlen($email) > 150 || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'L\'adresse e-mail n\'est pas valide.';
        } elseif ($this->userRepo->emailExiste($email)) {
            $errors['email'] = 'Cette adresse e-mail est déjà utilisée.';
        }

        if ($motDePasse === '') {
            $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        } elseif (mb_strlen($motDePasse) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if ($confirmationMdp === '' || $motDePasse !== $confirmationMdp) {
            $errors['mot_de_passe_confirmation'] = 'La confirmation du mot de passe ne correspond pas.';
        }

        if (!empty($errors)) {
            $_SESSION['register_errors'] = $errors;
            $_SESSION['register_old'] = [
                'nom'   => $nom,
                'email' => $email,
            ];
            Flight::redirect('/inscription');
            return;
        }

        try {
            $userId = $this->userRepo->createUser([
                'nom'          => $nom,
                'email'        => $email,
                'mot_de_passe' => $motDePasse,
            ]);

            session_regenerate_id(true);
            $_SESSION['user_id']       = $userId;
            $_SESSION['user_nom']      = $nom;
            $_SESSION['user_email']    = mb_strtolower($email);
            $_SESSION['user_role']     = 'utilisateur';
            $_SESSION['flash_success'] = 'Votre compte a bien été créé. Bienvenue sur MadaMove !';

            Flight::redirect('/');
        } catch (Throwable $e) {
            error_log('Erreur inscription utilisateur : ' . $e->getMessage());
            $_SESSION['register_errors'] = [
                'general' => 'Une erreur est survenue lors de l\'inscription.',
            ];
            $_SESSION['register_old'] = [
                'nom'   => $nom,
                'email' => $email,
            ];
            Flight::redirect('/inscription');
        }
    }
}