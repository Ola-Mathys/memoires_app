<!DOCTYPE html>
<html lang="fr">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Authentification — <?= APP_NAME ?></title>
  <script src="https://cdn.tailwindcss.com"></script>
  <link rel="icon" href="<?= BASE_URL ?>/icone.jpg">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
  <script>
    tailwind.config = { theme: { extend: {
      fontFamily: { sans: ['Plus Jakarta Sans','system-ui','sans-serif'] },
      colors: {
        navy:{50:'#eef2fb',600:'#1a3a7a',700:'#0a2463',900:'#061640'},
        emerald:{500:'#1b998b',600:'#16877a'},
      },
    }}};
  </script>
</head>
<body class="font-sans bg-slate-100 min-h-screen flex items-center justify-center p-4">
  <div class="w-full max-w-5xl grid lg:grid-cols-2 bg-white rounded-2xl shadow-2xl overflow-hidden border border-slate-200">

    <!-- Panneau de gauche : branding -->
    <div class="hidden lg:flex flex-col justify-between p-10 bg-gradient-to-br from-navy-900 via-navy-700 to-emerald-500 text-white relative overflow-hidden">
      <div class="absolute -top-20 -right-20 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>
      <div class="absolute -bottom-20 -left-20 w-72 h-72 bg-white/10 rounded-full blur-3xl"></div>

      <div class="relative">
        <a href="<?= BASE_URL ?>/index.php" class="inline-flex items-center gap-3">
          <img src="<?= BASE_URL ?>/icone.jpg" alt="Logo" class="w-12 h-12 rounded-xl">
          <div>
            <div class="text-base font-bold leading-tight"><?= APP_NAME ?></div>
            <div class="text-xs text-white/70"><?= UNIVERSITY ?></div>
          </div>
        </a>
      </div>

      <div class="relative">
        <h2 class="text-3xl font-extrabold leading-tight">
          La mémoire collective<br>de l'<?= UNIVERSITY ?>.
        </h2>
        <p class="mt-3 text-sm text-white/80 leading-relaxed">
          Une plateforme unique pour déposer, encadrer, valider et consulter
          les mémoires soutenus, accessible à tous les acteurs de l'université.
        </p>
      </div>

      <div class="relative text-xs text-white/60">
        © <?= date('Y') ?> <?= UNIVERSITY ?>
      </div>
    </div>

    <!-- Panneau de droite : formulaire -->
    <div class="p-8 sm:p-10 lg:p-12 flex flex-col justify-center">
      <a href="<?= BASE_URL ?>/index.php" class="lg:hidden mb-6 inline-flex items-center gap-2 text-sm text-slate-500">
        <i class="fas fa-arrow-left"></i> Retour à l'accueil
      </a>
