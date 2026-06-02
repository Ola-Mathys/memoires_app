<?php
/**
 * AuthController
 * ---------------
 * Gère toute l'authentification :
 *  - inscription en une seule étape
 *  - connexion (login)
 *  - déconnexion (logout)
 *  - changement de mot de passe (depuis le profil)
 *
 * La logique métier (rôles, profils, etc.) est inchangée par rapport
 * à la version d'origine. Le code a été restructuré en méthodes courtes,
 * lisibles, sans duplication.
 */

require_once __DIR__ . '/../classes/Compte.php';
require_once __DIR__ . '/../classes/Etudiant.php';
require_once __DIR__ . '/../classes/Professeur.php';
require_once __DIR__ . '/../classes/DE.php';
require_once __DIR__ . '/../Repository/CompteRepository.php';
require_once __DIR__ . '/../Config/connexion.php';

class AuthController
{
    // ----------------------------------------------------------------------
    // INSCRIPTION (en une seule étape)
    // ----------------------------------------------------------------------

    /**
     * Inscription d'un utilisateur préalablement enregistré par la Direction.
     * Vérifie l'identifiant, contrôle le mot de passe, puis crée le compte
     * avec la classe métier adaptée au rôle (Étudiant, Professeur, DE…).
     */
    public static function register(): void
    {
    if (!isset($_POST['btn_register'])) {
        return;
    }

    $idUtilisateur = trim($_POST['idUtilisateur'] ?? '');
    $username      = trim($_POST['username'] ?? '');
    $motDePasse    = trim($_POST['motDePasse'] ?? '');
    $confirmation  = trim($_POST['confirmer'] ?? '');

    $_SESSION['form_register'] = [
        'idUtilisateur' => $idUtilisateur,
        'username'      => $username,
    ];

    // Validation des champs
    if ($idUtilisateur === '' || $username === '' || $motDePasse === '') {
        self::backToRegister("Tous les champs sont obligatoires.");
        return;
    }

    if (strlen($motDePasse) < 6) {
        self::backToRegister("Le mot de passe doit contenir au moins 6 caractères.");
        return;
    }

    if ($motDePasse !== $confirmation) {
        self::backToRegister("Les mots de passe ne correspondent pas.");
        return;
    }

    // Vérification de l'identifiant
    $utilisateur = CompteRepository::verifierIdentifiant($idUtilisateur);

    if (!$utilisateur) {
        self::backToRegister("Identifiant inconnu. Contactez la Direction des Études.");
        return;
    }

    // Vérification compte déjà existant
    if (CompteRepository::compteExiste($idUtilisateur)) {
        self::backToRegister("Un compte existe déjà pour ce matricule. Connectez-vous.");
        return;
    }

    // Charger les détails du rôle
    $details = self::chargerDetailsRole($idUtilisateur);

    $utilisateur = array_merge(
        $utilisateur,
        $details['data']
    );

    $utilisateur['role'] = $details['role'];

    // Création du compte
    try {
        $ok = self::creerCompteSelonRole(
            $utilisateur,
            $username,
            $motDePasse
        );
    } catch (PDOException $e) {
        self::backToRegister(
            "Ce nom d'utilisateur est déjà pris. Choisissez-en un autre."
        );
        return;
    }

    if (!$ok) {
        self::backToRegister(
            "Impossible de créer le compte. Vérifiez vos informations."
        );
        return;
    }

    unset($_SESSION['form_register']);

    $_SESSION['succes'] =
        "Compte créé avec succès. Vous pouvez vous connecter.";

    header('Location: ../View/auth/login.php');
    exit;
    }

    /**
     * Lit dans la base les informations spécifiques au rôle de l'utilisateur
     * (étudiant : filière, niveau ; professeur : spécialité, grade ; DE : bureau).
     */
    private static function chargerDetailsRole(string $idUtilisateur): array
    {
        $pdo = getConnexion();

        $tables = [
            'ETUDIANT'       => 'etudiant',
            'PROFESSEUR'     => 'professeur',
            'DE'             => 'de',
            'BIBLIOTHECAIRE' => 'bibliothecaire',
        ];

        foreach ($tables as $role => $table) {
            $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE idUtilisateur = ?");
            $stmt->execute([$idUtilisateur]);
            $row = $stmt->fetch();
            if ($row) {
                return ['role' => $role, 'data' => $row];
            }
        }

        return ['role' => 'UNKNOWN', 'data' => []];
    }

    /**
     * Instancie la classe métier adaptée et appelle creerCompte().
     */
    private static function creerCompteSelonRole(array $data, string $username, string $motDePasse): bool
    {
        switch ($data['role']) {
            case 'ETUDIANT':
                $etudiant = new Etudiant(
                    $data['idUtilisateur'], $data['nom'], $data['prenom'], $data['email'],
                    $data['dateNaissance'] ?? '',
                    $data['filiere']       ?? '',
                    $data['option_etu']    ?? '',
                    $data['niveau']        ?? '',
                    (bool) ($data['peutUploader'] ?? false)
                );
                return $etudiant->creerCompte($username, $motDePasse);

            case 'PROFESSEUR':
                $prof = new Professeur(
                    $data['idUtilisateur'], $data['nom'], $data['prenom'], $data['email'],
                    $data['specialite'] ?? '',
                    $data['grade']      ?? '',
                    $data['filiere']    ?? ''
                );
                return $prof->creerCompte($username, $motDePasse);

            case 'DE':
            case 'BIBLIOTHECAIRE':
                return (bool) CompteRepository::create($data['idUtilisateur'], $username, $motDePasse);
        }

        return false;
    }

    /** Petit helper pour rediriger vers le formulaire avec un message d'erreur. */
    private static function backToRegister(string $message): void
    {
        $_SESSION['erreur'] = $message;
        header('Location: ../View/auth/register.php');
        exit;
    }

    // ----------------------------------------------------------------------
    // CONNEXION / DÉCONNEXION
    // ----------------------------------------------------------------------

    public static function login(): void
    {
        if (!isset($_POST['btn_login'])) {
            return;
        }

        $username   = trim($_POST['username']   ?? '');
        $motDePasse = trim($_POST['motDePasse'] ?? '');

        $compte = CompteRepository::login($username, $motDePasse);
        if (!$compte) {
            $_SESSION['erreur'] = "Identifiant ou mot de passe incorrect.";
            header('Location: ../View/auth/login.php');
            exit;
        }

        // On hydrate la session avec les informations utiles
        $_SESSION['idCompte']      = $compte['idCompte'];
        $_SESSION['idUtilisateur'] = $compte['idUtilisateur'];
        $_SESSION['username']      = $compte['username'];
        $_SESSION['nom']           = $compte['nom'];
        $_SESSION['prenom']        = $compte['prenom'];
        $_SESSION['role']          = $compte['role'];
        $_SESSION['peutUploader']  = $compte['peutUploader'] ?? 0;

        $dashboards = [
            'DE'             => '../View/de/dashboard.php',
            'PROFESSEUR'     => '../View/professeur/dashboard.php',
            'BIBLIOTHECAIRE' => '../View/bibliothecaire/dashboard.php',
            'ETUDIANT'       => '../View/etudiant/dashboard.php',
        ];
        header('Location: ' . ($dashboards[$compte['role']] ?? '../View/etudiant/dashboard.php'));
        exit;
    }

    public static function logout(): void
    {
        $_SESSION = [];
        session_destroy();
        header('Location: ../View/auth/login.php');
        exit;
    }

    // ----------------------------------------------------------------------
    // GARDES D'ACCÈS
    // ----------------------------------------------------------------------

    public static function requireLogin(): void
    {
        if (!isset($_SESSION['idCompte'])) {
            header('Location: ../../View/auth/login.php');
            exit;
        }
    }

    public static function requireRole(string $role): void
    {
        self::requireLogin();
        if (($_SESSION['role'] ?? '') !== $role) {
            header('Location: ../../View/auth/login.php');
            exit;
        }
    }

    // ----------------------------------------------------------------------
    // CHANGEMENT DE MOT DE PASSE (depuis le profil)
    // ----------------------------------------------------------------------

    public static function changerMotDePasse(): void
    {
        self::requireLogin();
        if (!isset($_POST['btn_changer_mdp'])) {
            return;
        }

        $actuel    = trim($_POST['mot_de_passe_actuel']    ?? '');
        $nouveau   = trim($_POST['nouveau_mot_de_passe']   ?? '');
        $confirmer = trim($_POST['confirmer_mot_de_passe'] ?? '');

        $pdo  = getConnexion();
        $stmt = $pdo->prepare("SELECT motDePasse FROM compte WHERE idCompte = ?");
        $stmt->execute([$_SESSION['idCompte']]);
        $compte = $stmt->fetch();

        $retour = '../View/' . strtolower($_SESSION['role']) . '/profil.php';
        if ($_SESSION['role'] === 'BIBLIOTHECAIRE') {
            $retour = '../View/bibliothecaire/profil.php';
        }

        if (!$compte || !password_verify($actuel, $compte['motDePasse'])) {
            $_SESSION['erreur'] = "Mot de passe actuel incorrect.";
            header('Location: ' . $retour);
            exit;
        }
        if ($nouveau !== $confirmer) {
            $_SESSION['erreur'] = "Les deux nouveaux mots de passe ne correspondent pas.";
            header('Location: ' . $retour);
            exit;
        }
        if (strlen($nouveau) < 6) {
            $_SESSION['erreur'] = "Le nouveau mot de passe doit contenir au moins 6 caractères.";
            header('Location: ' . $retour);
            exit;
        }

        CompteRepository::changerMotDePasse($_SESSION['idCompte'], $nouveau);
        $_SESSION['succes'] = "Mot de passe modifié avec succès.";
        header('Location: ' . $retour);
        exit;
    }
}
