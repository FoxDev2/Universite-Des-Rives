<?php
require_once dirname(__DIR__) . '/app/Auth/session.php';

// La confirmation n'est accessible qu'avec un flash de succès encore actif.
$flash = $_SESSION['flash'] ?? null;
unset($_SESSION['flash']);

if (!is_array($flash) || ($flash['type'] ?? null) !== 'success') {
    header('Location: /inscription.php');
    exit();
}

$page_title = 'Université des Rives | Confirmation';
require dirname(__DIR__) . '/templates/layout/head.php';
require dirname(__DIR__) . '/templates/layout/navbar.php';
?>

<main class="mx-auto max-w-4xl px-4 py-12 sm:py-16">
    <section class="rounded-card border border-line bg-surface px-6 py-12 text-center shadow-card sm:px-12" aria-live="polite">
        <span class="mx-auto grid size-14 place-items-center rounded-full bg-brand-500 text-2xl font-bold text-white" aria-hidden="true">✓</span>
        <p class="eyebrow mt-6">Confirmation</p>
        <h1 class="mt-3 font-display text-3xl font-extrabold uppercase text-ink-950 sm:text-4xl">Inscription enregistrée</h1>
        <p class="mx-auto mt-4 max-w-2xl leading-7 text-muted">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <a href="/" class="btn-primary mt-8">
            Retour à l’accueil
        </a>
    </section>
</main>

<?php require dirname(__DIR__) . '/templates/layout/footer.php'; ?>