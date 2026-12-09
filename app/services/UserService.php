<?php

class UserService
{
    private $repo;

    public function __construct($repo)
    {
        $this->repo = $repo;
    }

    public function hacherMotDePasse($motDePasse)
    {
        return password_hash((string) $motDePasse, PASSWORD_DEFAULT);
    }

    public function verifierConnexion($email, $motDePasse)
    {
        $utilisateur = $this->repo->trouverParEmail($email);
        if ($utilisateur === null) {
            return null;
        }

        if (!isset($utilisateur["actif"]) || (int) $utilisateur["actif"] !== 1) {
            return null;
        }

        if (!isset($utilisateur["mot_de_passe_hash"]) || !password_verify((string) $motDePasse, (string) $utilisateur["mot_de_passe_hash"])) {
            return null;
        }

        unset($utilisateur["mot_de_passe_hash"]);
        return $utilisateur;
    }

    public function aLeRole($utilisateur, $rolesAutorises)
    {
        if (!is_array($utilisateur) || !isset($utilisateur["role"])) {
            return false;
        }

        return in_array($utilisateur["role"], $rolesAutorises, true);
    }
}