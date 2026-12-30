<?php
require_once dirname(__DIR__) . '/app/Auth/session.php';

if (!isset($_SESSION['student_id']) || !is_numeric($_SESSION['student_id'])) {
	header('Location: /login.php');
	exit();
}

$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

require dirname(__DIR__) . '/templates/layout/head.php';
require dirname(__DIR__) . '/templates/layout/navbar.php';

if (is_array($flash) && $flash['type'] === 'connect'): ?>
	<div id="flash-msg" class="m-auto mt-4 w-max max-w-[calc(100%-2rem)] rounded-card border-l-4 border-brand-500 bg-brand-50 px-4 py-3 text-sm text-brand-900 shadow-card" role="status">
		<?= htmlspecialchars((string) $flash['message'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>
	</div>
<?php endif; ?>

<main class="mx-auto max-w-4xl px-4 py-12 sm:py-16">
	<section class="rounded-card border border-line bg-surface px-6 py-12 text-center shadow-card sm:px-12">
		<p class="eyebrow">Espace étudiant</p>
		<h1 class="mt-3 font-display text-3xl font-extrabold uppercase text-ink-950 sm:text-4xl">Bienvenue aux Rives</h1>
		<p class="mx-auto mt-4 max-w-2xl leading-7 text-muted">Vous êtes connecté à votre espace étudiant. Retrouvez le campus, vos formations et la vie universitaire au bord du fleuve.</p>
		<a href="/" class="btn-primary mt-8">Retour à l’accueil</a>
	</section>
</main>

<?php require dirname(__DIR__) . '/templates/layout/footer.php';

?>




 