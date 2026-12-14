<?php

class ClientController
{
private $clientRepo;
private $auditRepo;

public function __construct($clientRepo, $auditRepo = null)
{
    $this->clientRepo = $clientRepo;
    $this->auditRepo  = $auditRepo;
}

        public function index()
    {
        $parPage = 10;

        $page = 1;
        if (isset($_GET["page"])) {
            $valeur = filter_var($_GET["page"], FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)));
            if ($valeur !== false) {
                $page = $valeur;
            }
        }

        $erreur = "";
        $clients = array();
        $total = 0;
        $totalPages = 1;

        try {
            $total = $this->clientRepo->compterClients();
            $totalPages = (int) ceil($total / $parPage);
            if ($totalPages < 1) {
                $totalPages = 1;
            }
            if ($page > $totalPages) {
                $page = $totalPages;
            }
            $decalage = ($page - 1) * $parPage;
            $clients = $this->clientRepo->listerClients($parPage, $decalage);
        } catch (Exception $e) {
            error_log("Liste des clients : " . $e->getMessage());
            $erreur = "Impossible d'afficher la liste des clients pour le moment.";
        }

        $debut = 0;
        $fin = 0;
        if (count($clients) > 0) {
            $debut = (($page - 1) * $parPage) + 1;
            $fin = $debut + count($clients) - 1;
        }

        Flight::render("clients/liste", array(
            "clients" => $clients,
            "erreur" => $erreur,
            "page" => $page,
            "totalPages" => $totalPages,
            "total" => $total,
            "debut" => $debut,
            "fin" => $fin
        ));
    }


        public function detail($id)
    {
        $page = 1;
        if (isset($_GET["page"])) {
            $valeur = filter_var($_GET["page"], FILTER_VALIDATE_INT, array("options" => array("min_range" => 1)));
            if ($valeur !== false) {
                $page = $valeur;
            }
        }

        $idNum = (int) $id;
        if ($idNum <= 0) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $erreur = "";
        $client = null;
        $reservations = array();

        try {
            $client = $this->clientRepo->trouverParId($idNum);
            if ($client !== null) {
                $reservations = $this->clientRepo->listerReservationsClient($idNum);
            }
        } catch (Exception $e) {
            error_log("Detail du client : " . $e->getMessage());
            $erreur = "Impossible d'afficher ce client pour le moment.";
        }

        if ($client === null && $erreur == "") {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        if ($erreur != "") {
            Flight::response()->status(500);
        }

        Flight::render("clients/detail", array(
            "client" => $client,
            "reservations" => $reservations,
            "erreur" => $erreur,
            "page" => $page
        ));
    }

        private function afficherIntrouvable($message)
    {
        Flight::response()->status(404);
        Flight::render("erreurs/404", array("message" => $message));
    }

    private function ensureSession(): void
    {
        if (session_status() !== PHP_SESSION_ACTIVE) {
            session_start();
        }
    }

private function checkCanCreateClient(): void
    {
        $this->ensureSession();

        // TODO (Étape authentification / autorisation) : vérifier $_SESSION['utilisateur']['role']
        $role = $_SESSION['utilisateur']['role'] ?? 'utilisateur';
        if (!in_array($role, ['utilisateur', 'gestionnaire', 'administrateur'], true)) {
            Flight::halt(403, 'Accès refusé : droits insuffisants.');
        }
    }  


    public function createForm(): void
    {
        $this->checkCanCreateClient();

        $errors = $_SESSION['form_errors'] ?? [];
        $old    = $_SESSION['form_old'] ?? [
            'nom'       => '',
            'telephone' => '',
            'email'     => '',
            'adresse'   => '',
        ];
        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        Flight::render('clients/create', [
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function store(): void
    {
        $this->checkCanCreateClient();

        $rawInput = Flight::request()->data->getData();

        $validator = (new Validator($rawInput))
            ->required('nom', 'Le nom du client est obligatoire.')
            ->minLength('nom', 2, 'Le nom doit contenir au moins 2 caractères.')
            ->maxLength('nom', 120, 'Le nom ne doit pas dépasser 120 caractères.')
            ->required('telephone', 'Le numéro de téléphone est obligatoire.')
            ->phone('telephone', 'Le téléphone doit contenir 10 chiffres et commencer par 033, 032, 034, 038 ou 020.')
            ->email('email', 'L\'adresse e-mail n\'est pas valide.')
            ->maxLength('email', 150, 'L\'adresse e-mail est trop longue.')
            ->maxLength('adresse', 255, 'L\'adresse ne doit pas dépasser 255 caractères.');

        if ($validator->fails()) {
            $_SESSION['form_errors'] = $validator->errors();
            $_SESSION['form_old'] = [
                'nom'       => trim((string)($rawInput['nom'] ?? '')),
                'telephone' => trim((string)($rawInput['telephone'] ?? '')),
                'email'     => trim((string)($rawInput['email'] ?? '')),
                'adresse'   => trim((string)($rawInput['adresse'] ?? '')),
            ];
            Flight::redirect('/clients/create');
            return;
        }

        try {
            $newId = $this->clientRepo->create($validator->sanitized());
            $_SESSION['flash_success'] = 'Client créé avec succès.';
            Flight::redirect('/clients/' . $newId);
        } catch (Throwable $e) {
            error_log('Erreur création client : ' . $e->getMessage());
            $_SESSION['form_errors'] = [
                'general' => 'Une erreur est survenue lors de l\'enregistrement.'
            ];
            $_SESSION['form_old'] = [
                'nom'       => trim((string)($rawInput['nom'] ?? '')),
                'telephone' => trim((string)($rawInput['telephone'] ?? '')),
                'email'     => trim((string)($rawInput['email'] ?? '')),
                'adresse'   => trim((string)($rawInput['adresse'] ?? '')),
            ];
            Flight::redirect('/clients/create');
        }
    }
    public function editForm($id): void
    {
        $this->checkCanCreateClient();

        $idNum = (int)$id;
        if ($idNum <= 0) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $client = $this->clientRepo->trouverParId($idNum);
        if ($client === null) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $emailActuel = (string)($client['email'] ?? '');
        $telExtrait = '';
        if (preg_match('/^client_(\d{10})_[a-z0-9]+@madamove\.local$/i', $emailActuel, $m)) {
            $telExtrait = $m[1];
            $emailActuel = '';
        }

        $errors = $_SESSION['form_errors'] ?? [];
        $old    = $_SESSION['form_old'] ?? [
            'nom'       => (string)($client['nom'] ?? ''),
            'telephone' => $telExtrait,
            'email'     => $emailActuel,
            'adresse'   => '',
        ];
        unset($_SESSION['form_errors'], $_SESSION['form_old']);

        Flight::render('clients/edit', [
            'client' => $client,
            'errors' => $errors,
            'old'    => $old,
        ]);
    }

    public function update($id): void
    {
        $this->checkCanCreateClient();

        $idNum = (int)$id;
        if ($idNum <= 0) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $client = $this->clientRepo->trouverParId($idNum);
        if ($client === null) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $rawInput = Flight::request()->data->getData();

        $validator = (new Validator($rawInput))
            ->required('nom', 'Le nom du client est obligatoire.')
            ->minLength('nom', 2, 'Le nom doit contenir au moins 2 caractères.')
            ->maxLength('nom', 120, 'Le nom ne doit pas dépasser 120 caractères.')
            ->required('telephone', 'Le numéro de téléphone est obligatoire.')
            ->phone('telephone', 'Le téléphone doit contenir 10 chiffres et commencer par 033, 032, 034, 038 ou 020.')
            ->email('email', 'L\'adresse e-mail n\'est pas valide.')
            ->maxLength('email', 150, 'L\'adresse e-mail est trop longue.')
            ->maxLength('adresse', 255, 'L\'adresse ne doit pas dépasser 255 caractères.');

        $errors = $validator->errors();
        $clean  = $validator->sanitized();

        if (!isset($errors['email']) && ($clean['email'] ?? '') !== '') {
            if ($this->clientRepo->emailExistePourAutre($clean['email'], $idNum)) {
                $errors['email'] = 'Cette adresse e-mail est déjà utilisée par un autre compte.';
            }
        }

        if (!empty($errors)) {
            $_SESSION['form_errors'] = $errors;
            $_SESSION['form_old'] = [
                'nom'       => trim((string)($rawInput['nom'] ?? '')),
                'telephone' => trim((string)($rawInput['telephone'] ?? '')),
                'email'     => trim((string)($rawInput['email'] ?? '')),
                'adresse'   => trim((string)($rawInput['adresse'] ?? '')),
            ];
            Flight::redirect('/clients/' . $idNum . '/edit');
            return;
        }

        try {
            $this->clientRepo->update($idNum, $clean);
            $_SESSION['flash_success'] = 'Les informations du client ont bien été mises à jour.';
            Flight::redirect('/clients/' . $idNum);
        } catch (Throwable $e) {
            error_log('Erreur modification client : ' . $e->getMessage());
            $_SESSION['form_errors'] = [
                'general' => 'Une erreur est survenue lors de la modification.'
            ];
            $_SESSION['form_old'] = [
                'nom'       => trim((string)($rawInput['nom'] ?? '')),
                'telephone' => trim((string)($rawInput['telephone'] ?? '')),
                'email'     => trim((string)($rawInput['email'] ?? '')),
                'adresse'   => trim((string)($rawInput['adresse'] ?? '')),
            ];
            Flight::redirect('/clients/' . $idNum . '/edit');
        }
    }
    public function confirmDelete($id): void
    {
        $this->checkCanCreateClient();

        $idNum = (int)$id;
        if ($idNum <= 0) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $client = $this->clientRepo->trouverParId($idNum);
        if ($client === null) {
            $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
            return;
        }

        $erreur = $_SESSION['form_errors']['general'] ?? '';
        unset($_SESSION['form_errors']);

        Flight::render('clients/delete', [
            'client' => $client,
            'erreur' => $erreur,
        ]);
    }

public function delete($id): void
{
    $this->checkCanCreateClient();

    $idNum = (int)$id;
    if ($idNum <= 0) {
        $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
        return;
    }

    $client = $this->clientRepo->trouverParId($idNum);
    if ($client === null) {
        $this->afficherIntrouvable("Ce client n'existe pas ou n'existe plus.");
        return;
    }

    try {
        if ($this->clientRepo->aDesReservations($idNum)) {
            $_SESSION['form_errors'] = [
                'general' => 'Suppression impossible : ce client possède déjà des réservations.'
            ];
            Flight::redirect('/clients/' . $idNum . '/delete');
            return;
        }

        $email = $client['email'] ?? '';
        $this->clientRepo->delete($idNum);

        if ($this->auditRepo !== null) {
            $acteur = isset($_SESSION['user_id']) ? (int)$_SESSION['user_id'] : null;
            $this->auditRepo->enregistrer(
                $acteur,
                'suppression_definitive',
                'utilisateurs',
                $idNum,
                'email=' . $email
            );
        }

        $_SESSION['flash_success'] = 'Le client a bien été supprimé.';
        Flight::redirect('/clients');
    } catch (Throwable $e) {
        error_log('Erreur suppression client : ' . $e->getMessage());
        $_SESSION['form_errors'] = [
            'general' => 'Une erreur est survenue lors de la suppression.'
        ];
        Flight::redirect('/clients/' . $idNum . '/delete');
    }
}
}