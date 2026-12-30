<?php
require_once dirname(__DIR__) . '/app/Auth/session.php';

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);


$page_title = 'Université des Rives | Connexion étudiant';
require dirname(__DIR__) . '/templates/layout/head.php';
require dirname(__DIR__) . '/templates/layout/navbar.php';
?>

<?php if (is_array($flash) && ($flash['type'] ?? null) === 'redirect') : ?>
  <section class="mx-auto my-4 w-full max-w-7xl rounded-card border border-line bg-surface px-5 py-6 shadow-card sm:px-8" aria-live="polite">
    <p class="eyebrow">Redirection</p>
    <p class="mt-4 max-w-2xl wrap-break-word font-semibold leading-7 text-ink-800">
      <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
    </p>
  </section>
<?php endif; ?>




<main class="mx-auto grid min-h-[calc(100vh-149px)] max-w-7xl bg-surface shadow-card md:grid-cols-2">



  <section class="flex items-center px-5 py-12 sm:px-10 lg:px-16">
    <div class="mx-auto w-full max-w-md">
      <p class="eyebrow">Espace étudiant</p>
      <h1 class="mt-3 font-display text-3xl font-extrabold uppercase text-ink-950 sm:text-4xl">Heureux de vous retrouver</h1>
      <p class="mt-3 leading-6 text-muted">Connectez-vous pour accéder à votre espace étudiant.</p>

      <?php if (is_array($flash) && ($flash['type'] ?? null) === 'error') : ?>
        <div class="mt-6 border-l-4 border-brand-500 bg-brand-50 px-4 py-3 text-sm text-brand-900" role="status">
          <?php echo $flash['message'] ?>
        </div>
      <?php endif; ?>

      <form class="mt-8 space-y-5" method="POST" action="/submit-login.php">
        <div>
          <label for="email" class="label">Adresse e-mail étudiante</label>
          <input id="email" name="email" type="email" autocomplete="username" class="champ" placeholder="prenom.nom@gmail.com" />

          <?php
          if (isset($_SESSION['errors']['email'])) : ?>
            <p class="field-error"><?php echo htmlspecialchars($_SESSION['errors']['email']); ?></p>
          <?php endif;
          unset($_SESSION['errors']['email']); ?>


        </div>
        <div>
          <label for="password" class="label">Mot de passe</label>
          <input id="password" name="password" type="password" autocomplete="current-password" class="champ" placeholder="Votre mot de passe" />

          <?php
          if (isset($_SESSION['errors']['password'])) : ?>
            <p class="field-error"><?php echo htmlspecialchars($_SESSION['errors']['password']); ?></p>
          <?php endif;
          unset($_SESSION['errors']['password']); ?>


        </div>
        <button type="submit" name="submit" class="btn-primary w-full">Se connecter</button>
      </form>

      <p class="mt-6 text-sm text-muted">Pas encore inscrit ? <a href="/inscription.php" class="font-semibold text-brand-600 underline-offset-4 hover:text-brand-500 hover:underline">Déposer un dossier</a></p>
    </div>
  </section>

  <aside class="relative hidden min-h-128 md:block">
    <img class="absolute inset-0 size-full object-cover" src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1400&q=85" alt="Bâtiment universitaire contemporain entouré d’arbres" />
    <div class="absolute inset-0 bg-ink-950/55"></div>
    <div class="absolute bottom-10 left-10 right-10 text-white lg:bottom-14 lg:left-14">
      <p class="eyebrow !text-brand-400">Université des Rives</p>
      <p class="mt-3 max-w-md font-display text-3xl font-extrabold uppercase leading-tight">Les prochaines découvertes se font ensemble</p>
    </div>
  </aside>
</main>

<?php
require dirname(__DIR__) . '/templates/layout/footer.php';
?>