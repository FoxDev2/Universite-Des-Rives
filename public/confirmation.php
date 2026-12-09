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

<main class="mx-auto max-w-4xl px-4 py-12">
    <section class="border-y border-slate-200 py-10 my-1 mx-auto" aria-live="polite">
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-emerald-800">Confirmation</p>
        <h1 class="mt-3 font-serif text-3xl text-emerald-950 sm:text-4xl">Inscription enregistrée</h1>
        <p class="mt-4 max-w-2xl leading-7 text-slate-600">
            <?= htmlspecialchars($flash['message'], ENT_QUOTES, 'UTF-8') ?>
        </p>
        <a href="/" class="mt-8 inline-flex min-h-12 items-center justify-center rounded-sm bg-orange-700 px-6 text-sm font-semibold text-white transition-colors hover:bg-orange-800">
            Retour à l’accueil
        </a>
    </section>
</main>

<?php require dirname(__DIR__) . '/templates/layout/footer.php'; ?>