<?php
/**
 * Inscription en une seule étape :
 *  - matricule fourni par l'administration (vérifié côté serveur)
 *  - choix d'un nom d'utilisateur et d'un mot de passe
 */
session_start();
require_once __DIR__ . '/../../Config/config.php';

if (isset($_SESSION['idCompte'])) {
    header('Location: ../etudiant/dashboard.php');
    exit;
}

include __DIR__ . '/_auth_layout_open.php';
?>
  <h1 class="text-2xl font-extrabold text-navy-900">Créer mon compte</h1>
  <p class="mt-2 text-sm text-slate-500">
    Munissez-vous de votre matricule étudiant ou de votre numéro d'employé.
  </p>

  <?php if (!empty($_SESSION['erreur'])): ?>
    <div class="mt-5 px-4 py-3 rounded-lg bg-red-50 border border-red-200 text-red-700 text-sm flex items-start gap-2">
      <i class="fas fa-exclamation-circle mt-0.5"></i>
      <span><?= htmlspecialchars($_SESSION['erreur']) ?></span>
    </div>
    <?php unset($_SESSION['erreur']); ?>
  <?php endif; ?>

  <form method="POST" action="<?= BASE_URL ?>/Controller/traitement_auth.php" class="mt-6 space-y-4">
    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Matricule / Numéro employé</label>
      <div class="relative">
        <i class="fas fa-id-card absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
        <input type="text" name="idUtilisateur" required autofocus
               value="<?= htmlspecialchars($_SESSION['form_register']['idUtilisateur'] ?? '') ?>"
               class="w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
               placeholder="ex : 2021GE0001">
      </div>
      <p class="mt-1 text-[11px] text-slate-400">L'identifiant doit être préalablement enregistré par la Direction.</p>
    </div>

    <div>
      <label class="block text-xs font-semibold text-slate-700 mb-1.5">Nom d'utilisateur</label>
      <div class="relative">
        <i class="fas fa-user absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
        <input type="text" name="username" required minlength="3" maxlength="50"
               value="<?= htmlspecialchars($_SESSION['form_register']['username'] ?? '') ?>"
               class="w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
               placeholder="ex : jean.dupont">
      </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Mot de passe</label>
        <div class="relative">
          <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input type="password" name="motDePasse" required minlength="6"
                 class="w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                 placeholder="••••••••">
        </div>
      </div>
      <div>
        <label class="block text-xs font-semibold text-slate-700 mb-1.5">Confirmation</label>
        <div class="relative">
          <i class="fas fa-lock absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-sm"></i>
          <input type="password" name="confirmer" required minlength="6"
                 class="w-full pl-10 pr-3 py-2.5 border border-slate-300 rounded-lg text-sm focus:outline-none focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/20 transition"
                 placeholder="••••••••">
        </div>
      </div>
    </div>

    <button type="submit" name="btn_register"
            class="w-full bg-emerald-500 hover:bg-emerald-600 text-white font-semibold py-2.5 rounded-lg transition flex items-center justify-center gap-2">
      <i class="fas fa-user-plus"></i> Créer mon compte
    </button>
  </form>

  <div class="mt-6 text-center text-sm text-slate-500">
    Vous avez déjà un compte ?
    <a href="login.php" class="text-emerald-500 font-semibold hover:underline">Se connecter</a>
  </div>

<?php
unset($_SESSION['form_register']);
include __DIR__ . '/_auth_layout_close.php';
?>
