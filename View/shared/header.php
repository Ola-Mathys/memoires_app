<?php
if (session_status() === PHP_SESSION_NONE) session_start();
require_once __DIR__ . '/../../Config/config.php';
$role     = $_SESSION['role']     ?? '';
$nom      = $_SESSION['nom']      ?? '';
$prenom   = $_SESSION['prenom']   ?? '';
$idCompte = $_SESSION['idCompte'] ?? '';
$nbNotifs = 0;
if ($idCompte) {
    require_once __DIR__ . '/../../classes/Notification.php';
    $nbNotifs = Notification::compterNonLus($idCompte);
}

function renderSidebar($role, $currentPage='') {
    global $nbNotifs;
    $dashUrl = match($role) {
        'DE'             => '../de/dashboard.php',
        'PROFESSEUR'     => '../professeur/dashboard.php',
        'BIBLIOTHECAIRE' => '../bibliothecaire/dashboard.php',
        default          => '../etudiant/dashboard.php'
    };
    $items = [];
    $items[] = ['icon'=>'fa-home',  'label'=>'Accueil',  'url'=>$dashUrl];
    $items[] = ['icon'=>'fa-book',  'label'=>'Mémoires', 'url'=>'../shared/liste_memoires.php'];
    $items[] = ['icon'=>'fa-bell',  'label'=>'Notifs',   'url'=>'../shared/notifications.php','badge'=>$nbNotifs];

    if ($role==='DE') {
        $items[] = ['icon'=>'fa-users',              'label'=>'Étudiants', 'url'=>'../de/liste_etudiants.php'];
        $items[] = ['icon'=>'fa-chalkboard-teacher', 'label'=>'Profs',     'url'=>'../de/liste_profs.php'];
        $items[] = ['icon'=>'fa-check-double',       'label'=>'Valider',   'url'=>'../de/valider_memoires.php'];
        $items[] = ['icon'=>'fa-eye',                'label'=>'Visibilité','url'=>'../de/gestion_visibilite.php'];
        $items[] = ['icon'=>'fa-upload',             'label'=>'Import',    'url'=>'../de/upload_ancien.php'];
        $items[] = ['icon'=>'fa-user',               'label'=>'Profil',    'url'=>'../de/profil.php'];
    }
    if ($role==='PROFESSEUR') {
        $items[] = ['icon'=>'fa-check-circle','label'=>'Valider','url'=>'../professeur/validation.php'];
        $items[] = ['icon'=>'fa-user',        'label'=>'Profil', 'url'=>'../professeur/profil.php'];
    }
    if ($role==='BIBLIOTHECAIRE') {
        $items[] = ['icon'=>'fa-tasks','label'=>'À publier','url'=>'../bibliothecaire/dashboard.php'];
        $items[] = ['icon'=>'fa-user', 'label'=>'Profil',   'url'=>'../bibliothecaire/profil.php'];
    }
    if ($role==='ETUDIANT') {
        // Vérifier en base si l'upload est activé (pour ne plus dépendre de la session)
        $pdo = getConnexion();
        $stmt = $pdo->prepare("SELECT peutUploader FROM etudiant WHERE idUtilisateur = ?");
        $stmt->execute([$_SESSION['idUtilisateur']]);
        $peutUploaderReel = (bool)$stmt->fetchColumn();
        if ($peutUploaderReel)
            $items[] = ['icon'=>'fa-cloud-upload-alt','label'=>'Soumettre','url'=>'../etudiant/upload.php'];
        $items[] = ['icon'=>'fa-user','label'=>'Profil','url'=>'../etudiant/profil.php'];

        // Ajout du lien "Mon mémoire" si l'étudiant a un mémoire validé
        $idCompte = $_SESSION['idCompte'] ?? '';
        if ($idCompte) {
            $stmt = $pdo->prepare("
                SELECT m.idMemoire FROM memoire m 
                WHERE (m.idCompte = ? OR m.idMemoire IN (SELECT idMemoire FROM co_auteur WHERE idCompte = ? AND statut = 'ACCEPTE'))
                AND m.statut = 'VALIDE' LIMIT 1
            ");
            $stmt->execute([$idCompte, $idCompte]);
            $memValide = $stmt->fetch(PDO::FETCH_ASSOC);
            if ($memValide) {
                $items[] = ['icon'=>'fa-chart-line', 'label'=>'Mon mémoire', 'url'=>'../etudiant/mon_memoire.php?id='.$memValide['idMemoire']];
            }
        }
    }

    echo '<div class="sidebar">';
    foreach ($items as $item) {
        $active = basename($currentPage)===basename($item['url']) ? ' active' : '';
        $badge  = isset($item['badge'])&&$item['badge']>0
                ? '<br><span style="background:#ef4444;color:#fff;border-radius:10px;padding:1px 5px;font-size:.5rem;">'.$item['badge'].'</span>' : '';
        echo '<a href="'.$item['url'].'" class="sitem'.$active.'">'
            .'<div class="si"><i class="fas '.$item['icon'].'"></i></div>'
            .'<div class="sl">'.$item['label'].$badge.'</div></a>';
    }
    echo '</div>';
}
?>
<!DOCTYPE html>
<html lang="fr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title><?= htmlspecialchars($pageTitle??'Mémoires Soutenus') ?> — UATM GASA</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<link rel="stylesheet" href="<?= ASSETS_URL ?>/css/style.css">
<script src="<?= ASSETS_URL ?>/js/main.js" defer></script>
</head>
<body>
<div class="topbar">
  <a href="#" class="brand">
    <div class="brand-logo"><img src="<?= BASE_URL ?>/icone.jpg" alt="Logo" style="width:42px;height:42px;border-radius:8px;"></div>
    <div><div class="brand-name">Mémoires Soutenus</div><div class="brand-sub">UATM GASA Formation</div></div>
  </a>
  <?php if ($idCompte): ?>
  <div class="topbar-right">
    <a href="../shared/notifications.php" class="notif-btn">
      <i class="fas fa-bell"></i>
      <?php if ($nbNotifs>0): ?><span class="notif-badge"><?= $nbNotifs ?></span><?php endif; ?>
    </a>
    <div class="user-info">
      <span class="user-name"><?= htmlspecialchars($prenom.' '.$nom) ?></span>
      <span class="user-role"><?= htmlspecialchars($role) ?></span>
    </div>
    <div class="avatar" style="background:<?= match($role){'DE'=>'#0f766e','PROFESSEUR'=>'#7c3aed','BIBLIOTHECAIRE'=>'#78350f',default=>'#1b998b'} ?>">
      <?= strtoupper(substr($prenom,0,1).substr($nom,0,1)) ?>
    </div>
    <a href="<?= BASE_URL ?>/Controller/traitement_auth.php?action=logout" class="btn btn-ghost btn-sm">Déconnexion</a>
  </div>
  <?php endif; ?>
</div>