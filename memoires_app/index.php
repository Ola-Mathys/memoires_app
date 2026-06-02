<?php
/**
 * Page d'accueil publique.
 * Si l'utilisateur est déjà connecté, on le redirige vers son tableau de bord.
 */
session_start();
require_once __DIR__ . '/Config/connexion.php';
require_once __DIR__ . '/Config/config.php';

if (isset($_SESSION['idCompte'])) {
    $dashboards = [
        'DE'             => 'View/de/dashboard.php',
        'PROFESSEUR'     => 'View/professeur/dashboard.php',
        'BIBLIOTHECAIRE' => 'View/bibliothecaire/dashboard.php',
        'ETUDIANT'       => 'View/etudiant/dashboard.php',
    ];
    header('Location: ' . ($dashboards[$_SESSION['role']] ?? 'View/etudiant/dashboard.php'));
    exit;
}

// Quelques chiffres pour donner du contexte sur la page d'accueil
$pdo = getConnexion();
$stats = [
    'memoires'   => (int) $pdo->query("SELECT COUNT(*) FROM memoire WHERE statut = 'VALIDE'")->fetchColumn(),
    'etudiants'  => (int) $pdo->query("SELECT COUNT(*) FROM etudiant")->fetchColumn(),
    'professeurs'=> (int) $pdo->query("SELECT COUNT(*) FROM professeur")->fetchColumn(),
];
?>
<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title><?= APP_NAME ?> — <?= UNIVERSITY ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="<?= BASE_URL ?>/icone.jpg">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = {
      theme: {
        extend: {
          fontFamily: { sans: ['Plus Jakarta Sans', 'system-ui', 'sans-serif'] },
          colors: {
            navy:    { 50:'#eef2fb', 600:'#1a3a7a', 700:'#0a2463', 900:'#061640' },
            emerald: { 500:'#1b998b', 400:'#2dc4b2' },
            gold:    { 400:'#ffd166', 500:'#f4b942' },
          },
        },
      },
    };
  </script>
</head>
<body class="font-sans bg-slate-50 min-h-screen flex flex-col">

  <!-- Bandeau supérieur -->
  <header class="bg-white border-b border-slate-200">
    <div class="max-w-7xl mx-auto px-6 py-4 flex items-center justify-between">
      <div class="flex items-center gap-3">
        <img src="<?= BASE_URL ?>/icone.jpg" alt="Logo UATM" class="w-11 h-11 rounded-xl object-cover">
        <div>
          <div class="text-sm font-bold text-navy-700 leading-tight"><?= APP_NAME ?></div>
          <div class="text-[11px] tracking-wider text-emerald-500 font-semibold uppercase"><?= UNIVERSITY ?></div>
        </div>
      </div>
      <div class="hidden sm:flex items-center gap-3">
        <a href="View/auth/login.php"
           class="px-4 py-2 text-sm font-semibold text-navy-700 hover:text-navy-900">Connexion</a>
        <a href="View/auth/register.php"
           class="px-5 py-2 text-sm font-semibold bg-navy-700 text-white rounded-lg hover:bg-navy-900 transition">
          Créer un compte
        </a>
      </div>
    </div>
  </header>

  <!-- Hero -->
  <main class="flex-1">
    <section class="max-w-6xl mx-auto px-6 py-16 lg:py-24 grid lg:grid-cols-2 gap-12 items-center">
      <div>
        <span class="inline-block px-3 py-1 text-xs font-semibold tracking-wider text-emerald-500 bg-emerald-500/10 rounded-full uppercase">
          Plateforme officielle
        </span>
        <h1 class="mt-5 text-4xl lg:text-5xl font-extrabold text-navy-900 leading-tight">
          La bibliothèque <span class="text-emerald-500">numérique</span> des mémoires soutenus.
        </h1>
        <p class="mt-5 text-base text-slate-600 leading-relaxed">
          Consultez, déposez et faites valider les travaux de fin d'études de l'<?= UNIVERSITY ?>.
          Accessible 24h/24, sécurisé et pensé pour les étudiants, les encadreurs et la Direction.
        </p>

        <div class="mt-8 flex flex-wrap gap-3">
          <a href="View/auth/login.php"
             class="inline-flex items-center gap-2 px-6 py-3 bg-navy-700 text-white rounded-lg font-semibold hover:bg-navy-900 transition shadow-lg shadow-navy-700/20">
            <i class="fas fa-sign-in-alt"></i> Se connecter
          </a>
          <a href="View/auth/register.php"
             class="inline-flex items-center gap-2 px-6 py-3 bg-white border-2 border-navy-700 text-navy-700 rounded-lg font-semibold hover:bg-navy-50 transition">
            <i class="fas fa-user-plus"></i> Créer mon compte
          </a>
        </div>

        <div class="mt-10 grid grid-cols-3 gap-6 max-w-md">
          <?php foreach ([
            ['n' => $stats['memoires'],    'l' => 'Mémoires'],
            ['n' => $stats['etudiants'],   'l' => 'Étudiants'],
            ['n' => $stats['professeurs'], 'l' => 'Encadreurs'],
          ] as $s): ?>
          <div>
            <div class="text-3xl font-extrabold text-navy-900"><?= $s['n'] ?></div>
            <div class="text-xs text-slate-500 mt-1 uppercase tracking-wider"><?= $s['l'] ?></div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>

      <!-- Illustration / aperçu -->
      <div class="relative">
        <div class="absolute -inset-4 bg-gradient-to-br from-emerald-500/20 to-navy-700/20 rounded-3xl blur-2xl"></div>
        <div class="relative bg-white rounded-2xl shadow-2xl border border-slate-200 p-6 space-y-4">
          <div class="flex items-center gap-3 pb-3 border-b border-slate-100">
            <div class="w-10 h-10 rounded-xl bg-emerald-500 flex items-center justify-center text-white">
              <i class="fas fa-book-open"></i>
            </div>
            <div>
              <div class="text-sm font-bold text-navy-900">Mémoire récent</div>
              <div class="text-xs text-slate-500">Filière Génie Électrique · M2</div>
            </div>
          </div>
          <?php foreach ([
            ['icon'=>'fa-search',      'title'=>'Recherche puissante', 'desc'=>'Par filière, année, centre ou mot-clé.'],
            ['icon'=>'fa-comments',    'title'=>'Échanges constructifs', 'desc'=>'Commentaires et notes entre étudiants.'],
            ['icon'=>'fa-shield-alt',  'title'=>'Consultation sécurisée', 'desc'=>'Lecture en ligne, sans téléchargement.'],
          ] as $f): ?>
          <div class="flex items-start gap-3">
            <div class="w-9 h-9 rounded-lg bg-navy-50 text-navy-700 flex items-center justify-center flex-shrink-0">
              <i class="fas <?= $f['icon'] ?>"></i>
            </div>
            <div>
              <div class="text-sm font-semibold text-navy-900"><?= $f['title'] ?></div>
              <div class="text-xs text-slate-500"><?= $f['desc'] ?></div>
            </div>
          </div>
          <?php endforeach; ?>
        </div>
      </div>
    </section>
  </main>

  <footer class="border-t border-slate-200 py-6 text-center text-xs text-slate-500">
    © <?= date('Y') ?> <?= UNIVERSITY ?> — Tous droits réservés.
  </footer>
</body>
</html>
