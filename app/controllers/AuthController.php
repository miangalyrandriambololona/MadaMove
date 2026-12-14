<?php

declare(strict_types=1);

class AuthController
{
    private UserRepository $userRepo;
    private PasswordResetRepository $resetRepo;
    private AuditLogRepository $auditRepo;

    public function __construct(UserRepository $userRepo, PasswordResetRepository $resetRepo, AuditLogRepository $auditRepo)
    {
        $this->userRepo  = $userRepo;
        $this->resetRepo = $resetRepo;
        $this->auditRepo = $auditRepo;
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

        $userId = null;
        try {
            $token = bin2hex(random_bytes(32));
            $userId = $this->userRepo->createUser([
                'nom'          => $nom,
                'email'        => $email,
                'mot_de_passe' => $motDePasse,
            ], $token);
            $baseUrl = rtrim((string)(getenv('MADAMOVE_BASE_URL') ?: 'http://127.0.0.1:8000'), '/');
            $lien = $baseUrl . '/verifier-email?token=' . urlencode($token);
            $this->envoyerEmailVerification($email, $lien);
                } catch (Throwable $e) {
            error_log('Erreur inscription utilisateur : ' . $e->getMessage());
            if ($userId !== null) {
                try {
                    $this->userRepo->deleteUnverifiedUser((int)$userId, $token);

                    $this->auditRepo->enregistrer(
                        null,
                        'suppression_definitive',
                        'utilisateurs',
                        (int)$userId,
                        'nettoyage inscription echouee email=' . $email
                    );
                } catch (Throwable $cleanupError) {
                    error_log('Erreur nettoyage compte non vérifié : ' . $cleanupError->getMessage());
                }
            }
            $_SESSION['register_errors'] = [
                'general' => 'Le compte n\'a pas pu être créé ou le lien de vérification n\'a pas pu être envoyé. '
                    . 'Veuillez réessayer.',
            ];
            $_SESSION['register_old'] = [
                'nom'   => $nom,
                'email' => $email,
            ];
            Flight::redirect('/inscription');
            return;
        }

        $_SESSION['flash_success'] = 'Compte créé. Un lien de vérification a été envoyé à votre adresse e-mail.';
        Flight::redirect('/connexion');
    }

    public function loginForm(): void
    {
        $this->demarrerSession();

        if (!empty($_SESSION['user_id'])) {
            Flight::redirect('/');
            return;
        }

        $errors = $_SESSION['login_errors'] ?? [];
        $old    = $_SESSION['login_old'] ?? [];
        unset($_SESSION['login_errors'], $_SESSION['login_old']);

        Flight::render('auth/connexion', [
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function login(): void
    {
        $this->demarrerSession();

        if (!empty($_SESSION['user_id'])) {
            Flight::redirect('/');
            return;
        }

        $raw = Flight::request()->data->getData();

        $email      = trim((string)($raw['email'] ?? ''));
        $motDePasse = (string)($raw['mot_de_passe'] ?? '');

        $errors = [];

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors['email'] = 'Veuillez saisir une adresse e-mail valide.';
        }

        if ($motDePasse === '') {
            $errors['mot_de_passe'] = 'Veuillez saisir votre mot de passe.';
        }

        if (!empty($errors)) {
            $_SESSION['login_errors'] = $errors;
            $_SESSION['login_old'] = [
                'email' => $email,
            ];
            Flight::redirect('/connexion');
            return;
        }

        try {
            $user = $this->userRepo->findByEmail($email);
            $hash = (string)($user['mot_de_passe_hash'] ?? '');

            if ($user === null || $hash === '' || !password_verify($motDePasse, $hash)) {
                if ($user === null) {
                    $this->auditRepo->enregistrer(null, 'connexion_echouee', null, null, 'email=' . $email);
                } else {
                    $this->auditRepo->enregistrer((int)$user['id'], 'connexion_echouee', 'utilisateurs', (int)$user['id'], 'email=' . $email);
                }
                $_SESSION['login_errors'] = [
                    'general' => 'Adresse e-mail ou mot de passe incorrect.',
                ];
                $_SESSION['login_old'] = [
                    'email' => $email,
                ];
                Flight::redirect('/connexion');
                return;
            }

            if (empty($user['email_verified_at']) && !empty($user['email_verification_token'])) {
                $this->auditRepo->enregistrer((int)$user['id'], 'connexion_refusee_non_verifiee', 'utilisateurs', (int)$user['id'], 'email=' . $email);
                $_SESSION['login_errors'] = [
                    'general' => 'Veuillez vérifier votre adresse e-mail avant de vous connecter. '
                        . 'Le lien de démonstration se trouve dans storage/logs/reset_links.log.',
                ];
                $_SESSION['login_old'] = [
                    'email' => $email,
                ];
                Flight::redirect('/connexion');
                return;
            }

            session_regenerate_id(true);
            $_SESSION['user_id']       = (int)$user['id'];
            $_SESSION['user_nom']      = (string)$user['nom'];
            $_SESSION['user_email']    = (string)$user['email'];
            $_SESSION['user_role']     = (string)($user['role'] ?? 'utilisateur');
            $_SESSION['flash_success'] = 'Connexion réussie. Bon retour, ' . (string)$user['nom'] . ' !';

            Flight::redirect('/');
        } catch (Throwable $e) {
            error_log('Erreur connexion utilisateur : ' . $e->getMessage());
            $_SESSION['login_errors'] = [
                'general' => 'Une erreur est survenue lors de la connexion.',
            ];
            $_SESSION['login_old'] = [
                'email' => $email,
            ];
            Flight::redirect('/connexion');
        }
    }
    public function logout(): void
    {
        $this->demarrerSession();

        $_SESSION = [];

        if (ini_get('session.use_cookies')) {
            $params = session_get_cookie_params();
            setcookie(
                session_name(),
                '',
                [
                    'expires'  => time() - 42000,
                    'path'     => $params['path'] ?? '/',
                    'domain'   => $params['domain'] ?? '',
                    'secure'   => (bool)($params['secure'] ?? false),
                    'httponly' => (bool)($params['httponly'] ?? true),
                    'samesite' => $params['samesite'] ?? 'Lax',
                ]
            );
        }

        session_destroy();

        session_start();
        session_regenerate_id(true);
        $_SESSION['flash_success'] = 'Vous êtes maintenant déconnecté.';

        Flight::redirect('/connexion');
    }
    public function showForgotPassword(): void
    {
        Flight::render('auth/mot_de_passe_oublie', [
            'message' => null,
            'error' => null,
            'email' => ''
        ]);
    }

public function handleForgotPassword(): void
    {
        $request = Flight::request();
        $email   = trim((string) $request->data->email);

        if ($email === '' || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
            Flight::render('auth/mot_de_passe_oublie', [
                'message' => null,
                'error'   => 'Veuillez saisir une adresse e-mail valide.',
                'email'   => $email,
            ]);
            return;
        }

        try {
            $user = $this->userRepo->findByEmail($email);

if ($user !== null && !empty($user['id'])) {
                $userId = (int) $user['id'];
                if ($this->resetRepo->compterDemandesRecentes($userId, 15) < 3) {
                    $token = $this->resetRepo->creerJeton($userId, 30);
                    $lien  = 'http://127.0.0.1:8000/reinitialiser-mot-de-passe?token=' . urlencode($token);
                    $this->envoyerLienSimulation($email, $lien);
                }
            }
        } catch (Throwable $e) {
            error_log('Erreur génération jeton mot de passe oublié : ' . $e->getMessage());
        }

        Flight::render('auth/mot_de_passe_oublie', [
            'message' => 'Si un compte est associé à cette adresse, un lien de réinitialisation a été envoyé.',
            'error'   => null,
            'email'   => '',
        ]);
    }
    private function envoyerLienSimulation(string $email, string $lien): void
{
    $dossier = dirname(__DIR__, 2) . '/storage/logs';
    if (!is_dir($dossier)) {
        @mkdir($dossier, 0775, true);
    }

    $ligne = sprintf(
        "[%s] E-mail : %s | Lien : %s\n",
        date('Y-m-d H:i:s'),
        $email,
        $lien
    );

    if (@file_put_contents($dossier . '/reset_links.log', $ligne, FILE_APPEND) === false) {
        error_log('Lien de réinitialisation simulé (' . $email . ') : ' . $lien);
    }
}
    private function envoyerEmailVerification(string $email, string $lien): void
    {
        $expediteur = (string)(getenv('MADAMOVE_EMAIL_FROM') ?: 'no-reply@localhost');
        if (!filter_var($expediteur, FILTER_VALIDATE_EMAIL)) {
            throw new RuntimeException('MADAMOVE_EMAIL_FROM doit contenir une adresse e-mail valide.');
        }

        $baseUrl = (string)(getenv('MADAMOVE_BASE_URL') ?: 'http://127.0.0.1:8000');
        if (filter_var($baseUrl, FILTER_VALIDATE_URL) === false
            || !in_array(parse_url($baseUrl, PHP_URL_SCHEME), ['http', 'https'], true)) {
            throw new RuntimeException('MADAMOVE_BASE_URL doit être une URL HTTP ou HTTPS valide.');
        }

        $sujet = mb_encode_mimeheader('Vérifiez votre adresse e-mail - MadaMove', 'UTF-8');
        $message = "Bonjour,\n\n"
            . "Pour activer votre compte MadaMove, ouvrez ce lien :\n"
            . $lien
            . "\n\nSi vous n'êtes pas à l'origine de cette inscription, ignorez ce message.";
        $entetes = implode("\r\n", [
            'From: MadaMove <' . $expediteur . '>',
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
        ]);

        if (!mail($email, $sujet, $message, $entetes)) {
            throw new RuntimeException('Le serveur de messagerie a refusé le lien de vérification.');
        }
    }
public function showResetPassword(): void
    {
        $this->demarrerSession();

        $token = trim((string)(Flight::request()->query->token ?? ''));
        $reset = $this->resetRepo->trouverJetonValide($token);

        $errors = $_SESSION['reset_errors'] ?? [];
        unset($_SESSION['reset_errors']);

        Flight::render('auth/reinitialiser_mot_de_passe', [
            'token'      => $token,
            'tokenError' => $reset === null ? 'Ce lien de réinitialisation est invalide ou a expiré.' : null,
            'errors'     => $errors,
        ]);
    }

    public function handleResetPassword(): void
    {
        $this->demarrerSession();

        $raw          = Flight::request()->data->getData();
        $token        = trim((string)($raw['token'] ?? ''));
        $motDePasse   = (string)($raw['mot_de_passe'] ?? '');
        $confirmation = (string)($raw['mot_de_passe_confirmation'] ?? '');

        $reset = $this->resetRepo->trouverJetonValide($token);
        if ($reset === null) {
            Flight::render('auth/reinitialiser_mot_de_passe', [
                'token'      => '',
                'tokenError' => 'Ce lien de réinitialisation est invalide ou a expiré.',
                'errors'     => [],
            ]);
            return;
        }

        $errors = [];

        if ($motDePasse === '') {
            $errors['mot_de_passe'] = 'Le mot de passe est obligatoire.';
        } elseif (mb_strlen($motDePasse) < 6) {
            $errors['mot_de_passe'] = 'Le mot de passe doit contenir au moins 6 caractères.';
        }

        if ($confirmation === '' || $motDePasse !== $confirmation) {
            $errors['mot_de_passe_confirmation'] = 'La confirmation du mot de passe ne correspond pas.';
        }

        if (!empty($errors)) {
            Flight::render('auth/reinitialiser_mot_de_passe', [
                'token'      => $token,
                'tokenError' => null,
                'errors'     => $errors,
            ]);
            return;
        }

        try {
            $userId = (int)($reset['user_id'] ?? 0);
            $this->userRepo->updatePassword($userId, $motDePasse);
            $this->resetRepo->marquerUtilise((int)$reset['id']);

            $_SESSION['flash_success'] = 'Votre mot de passe a bien été réinitialisé. Vous pouvez maintenant vous connecter.';
            Flight::redirect('/connexion');
        } catch (Throwable $e) {
            error_log('Erreur réinitialisation mot de passe : ' . $e->getMessage());
            Flight::render('auth/reinitialiser_mot_de_passe', [
                'token'      => $token,
                'tokenError' => null,
                'errors'     => [
                    'general' => 'Une erreur est survenue lors de la réinitialisation.',
                ],
            ]);
        }
    }
    public function verifyEmail(): void
    {
        $this->demarrerSession();
        $token = trim((string)(Flight::request()->query->token ?? ''));

        if ($token === '') {
            $_SESSION['flash_error'] = 'Lien de vérification invalide.';
            Flight::redirect('/connexion');
            return;
        }

        $user = $this->userRepo->findByVerificationToken($token);

        if ($user === null) {
            $_SESSION['flash_error'] = 'Lien de vérification invalide ou déjà utilisé.';
            Flight::redirect('/connexion');
            return;
        }

        $this->userRepo->markEmailAsVerified((int)$user['id']);
        $_SESSION['flash_success'] = 'Votre adresse e-mail est maintenant vérifiée. Vous pouvez vous connecter.';
        Flight::redirect('/connexion');
    }
}