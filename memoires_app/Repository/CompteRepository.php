<?php
require_once __DIR__ . '/../Config/connexion.php';

class CompteRepository {

    public static function login(string $username, string $motDePasse): ?array {
        $pdo  = getConnexion();
        $stmt = $pdo->prepare("
            SELECT c.*, u.nom, u.prenom, u.email, u.role,
                   e.filiere, e.option_etu, e.niveau, e.peutUploader,
                   p.specialite, p.grade,
                   d.bureau
            FROM compte c
            JOIN utilisateur u ON c.idUtilisateur = u.idUtilisateur
            LEFT JOIN etudiant e      ON u.idUtilisateur = e.idUtilisateur
            LEFT JOIN professeur p    ON u.idUtilisateur = p.idUtilisateur
            LEFT JOIN de d            ON u.idUtilisateur = d.idUtilisateur
            WHERE c.username = ?
        ");
        $stmt->execute([$username]);
        $data = $stmt->fetch(PDO::FETCH_ASSOC);
        if (!$data) return null;
        if (!password_verify($motDePasse, $data['motDePasse'])) return null;
        return $data;
    }

    public static function verifierIdentifiant(string $id): ?array {
        $pdo  = getConnexion();
        $stmt = $pdo->prepare("SELECT * FROM utilisateur WHERE idUtilisateur = ?");
        $stmt->execute([$id]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function compteExiste(string $id): bool {
        $pdo  = getConnexion();
        $stmt = $pdo->prepare("SELECT COUNT(*) FROM compte WHERE idUtilisateur = ?");
        $stmt->execute([$id]);
        return (int)$stmt->fetchColumn() > 0;
    }

    public static function create(string $idUtilisateur, string $username, string $motDePasse): string {
        $pdo   = getConnexion();
        $n     = (int)$pdo->query("SELECT COUNT(*) FROM compte")->fetchColumn();
        $idCpt = 'CPT' . str_pad($n + 1, 5, '0', STR_PAD_LEFT);
        $hash  = password_hash($motDePasse, PASSWORD_DEFAULT);
        $pdo->prepare("INSERT INTO compte (idCompte,idUtilisateur,username,motDePasse) VALUES (?,?,?,?)")
            ->execute([$idCpt, $idUtilisateur, $username, $hash]);
        return $idCpt;
    }

    public static function findById(string $idCompte): ?array {
        $pdo  = getConnexion();
        $stmt = $pdo->prepare("
            SELECT c.*, u.nom, u.prenom, u.email, u.role
            FROM compte c JOIN utilisateur u ON c.idUtilisateur = u.idUtilisateur
            WHERE c.idCompte = ?");
        $stmt->execute([$idCompte]);
        return $stmt->fetch(PDO::FETCH_ASSOC) ?: null;
    }

    public static function changerMotDePasse(string $idCompte, string $nouveau): bool {
        $hash = password_hash($nouveau, PASSWORD_DEFAULT);
        return getConnexion()->prepare("UPDATE compte SET motDePasse=? WHERE idCompte=?")
                             ->execute([$hash, $idCompte]);
    }
}
