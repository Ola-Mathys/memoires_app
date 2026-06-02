<?php
/**
 * Formulaire de connexion (étape unique).
 * Si un utilisateur est déjà identifié, on le redirige vers son dashboard.
 */
session_start();
require_once __DIR__ . '/../../Config/config.php';

if (isset($_SESSION['idCompte'])) {
    $dashboards = [
        'DE'             => '../de/dashboard.php',
        'PROFESSEUR'     => '../professeur/dashboard.php',
        'BIBLIOTHECAIRE' => '../bibliothecaire/dashboard.php',
        'ETUDIANT'       => '../etudiant/dashboard.php',
    ];
    header('Location: ' . ($dashboards[$_SESSION['role']] ?? '../etudiant/dashboard.php'));
    exit;
}

include __DIR__ . '/_auth_layout_open.php';
?>
  <h1 class="text-2xl font-extrabold text-navy-900">Heureux de vous revoir</h1>
  <p class="mt-2 text-sm text-slate-500">Connectez-vous pour accéder à votre espace.</p>

  <?php if (!empty($_SESSION['erreur'])): ?>
    <div class="mt-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm flex items-start gap-2">
      <i class="fas fa-exclamation-circle mt-0.5"></i>
      <span><?= htmlspecialchars($_SESSION['erreur']) ?></span>
    </div>
    <?php unset($_SESSION['erreur']); ?>
  <?php endif; ?>

  <?php if (!empty($_SESSION['succes'])): ?>
    <div class="mt-5 px-4 py-3 rounded-lg bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm flex items-start gap-2">
      <i class="fas fa-check-circle mt-0.5"></i>
      <span><?= htmlspecialchars($_SESSION['succes']) ?></span>
    </div>
    <?php unset($_SESSION['succes']); ?>
  <?php endif; ?>

  <form method="POST" action="<?= BASE_URL ?>/Controller/traitement_auth.php" class="mt-6 space-y-4">
    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nom d'utilisateur</label>
      <div class="relative">
        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
        <input type="text" name="username" required autofocus
               class="w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
               placeholder="ex : jean.dupont">
      </div>
    </div>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mot de passe</label>
      <div class="relative">
        <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
        <input type="password" name="motDePasse" required
               class="w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
               placeholder="••••••••">
      </div>
    </div>

    <button type="submit" name="btn_login"
            class="w-full bg-navy-700 hover:bg-navy-900 text-white font-semibold py-2.5 rounded-lg transition flex items-center justify-center gap-2">
      <i class="fas fa-sign-in-alt"></i> Se connecter
    </button>
  </form>

  <div class="mt-6 text-center text-sm text-slate-500">
    Pas encore de compte ?
    <a href="register.php" class="text-emerald-500 font-semibold hover:underline">Créer mon compte</a>
  </div>

<?php include __DIR__ . '/_auth_layout_close.php'; ?>
