<?php
$page_title = 'Université des Rives';
require dirname(__DIR__) . '/templates/layout/head.php';
require dirname(__DIR__) . '/templates/layout/navbar.php';
?>

<main>
    <!-- Hero -->
    <section class="relative overflow-hidden bg-ink-950 text-white">
        <img
            class="absolute inset-0 h-full w-full object-cover"
            src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=2000&q=85"
            alt=""
            fetchpriority="high" />
        <div class="absolute inset-0 bg-ink-950/70"></div>

        <div class="relative mx-auto max-w-4xl px-5 py-24 text-center sm:py-32">
            <p class="animate-rise text-sm font-bold uppercase tracking-[0.2em] text-white/90">Université des Rives · Depuis 1974</p>
            <h1 class="mt-4 font-display text-4xl font-extrabold uppercase leading-[1.05] sm:text-6xl">
                Le savoir prend racine.<br />
                <span class="text-brand-400">L’avenir s’ouvre.</span>
            </h1>
            <p class="mx-auto mt-6 max-w-2xl text-base leading-7 text-white/80 sm:text-lg">
                À la rencontre des idées et des territoires, nous formons celles et ceux qui feront avancer le monde de demain.
            </p>
            <div class="mt-9 flex flex-wrap items-center justify-center gap-4">
                <a href="/inscription.php" class="btn-primary">Déposer ma candidature</a>
                <a href="#formations" class="inline-flex min-h-12 items-center justify-center rounded-full border border-white/40 px-7 text-sm font-semibold uppercase tracking-wide text-white transition hover:border-white hover:bg-white/10">Explorer les formations</a>
            </div>
            <p class="mt-6 text-sm text-white/70">Candidatures ouvertes pour la rentrée 2026–2027</p>
        </div>
    </section>

    <!-- Cartes sombres en chevauchement -->
    <section class="relative z-10 mx-auto max-w-7xl px-5 lg:px-8" aria-label="L'université en chiffres">
        <div class="grid gap-x-6 gap-y-12 pb-4 pt-14 sm:grid-cols-2 lg:grid-cols-4 lg:pt-0" data-reveal>
            <article class="feature-card lg:-translate-y-14">
                <span class="badge" aria-hidden="true">01</span>
                <p class="font-display text-3xl font-extrabold">12 400</p>
                <h2 class="mt-2 text-sm font-bold uppercase tracking-wide">Étudiantes et étudiants</h2>
                <p class="mt-2 text-sm leading-6 text-white/65">Une communauté qui apprend, cherche et se retrouve au bord du fleuve.</p>
            </article>
            <article class="feature-card lg:-translate-y-14">
                <span class="badge" aria-hidden="true">02</span>
                <p class="font-display text-3xl font-extrabold">38</p>
                <h2 class="mt-2 text-sm font-bold uppercase tracking-wide">Formations</h2>
                <p class="mt-2 text-sm leading-6 text-white/65">Des parcours exigeants, de la licence au master, dans cinq facultés.</p>
            </article>
            <article class="feature-card lg:-translate-y-14">
                <span class="badge" aria-hidden="true">03</span>
                <p class="font-display text-3xl font-extrabold">74</p>
                <h2 class="mt-2 text-sm font-bold uppercase tracking-wide">Laboratoires</h2>
                <p class="mt-2 text-sm leading-6 text-white/65">74 laboratoires où la recherche nourrit l’enseignement au quotidien.</p>
            </article>
            <article class="feature-card lg:-translate-y-14">
                <span class="badge" aria-hidden="true">04</span>
                <p class="font-display text-3xl font-extrabold">42</p>
                <h2 class="mt-2 text-sm font-bold uppercase tracking-wide">Pays partenaires</h2>
                <p class="mt-2 text-sm leading-6 text-white/65">42 pays partenaires pour ouvrir le campus sur le monde.</p>
            </article>
        </div>
    </section>

    <!-- Formations -->
    <section id="formations" class="bg-surface-muted py-16 sm:py-20">
        <div class="mx-auto max-w-7xl px-5 lg:px-8">
            <div class="section-heading" data-reveal>
                <p class="eyebrow">Choisir sa voie</p>
                <h2 class="mt-3 font-display text-3xl font-extrabold uppercase text-ink-950 sm:text-4xl">Des idées aux métiers</h2>
                <span class="rule" aria-hidden="true"></span>
                <p class="mx-auto mt-5 max-w-2xl text-sm leading-6 text-muted">Des parcours exigeants et ouverts, nourris par la recherche et ancrés dans les enjeux de notre époque.</p>
            </div>

            <div class="mt-12 grid gap-6 md:grid-cols-2 xl:grid-cols-4">
                <a href="/inscription.php" class="course-card group" data-reveal>
                    <span>
                        <span class="block text-xs font-bold uppercase tracking-widest text-brand-600">01</span>
                        <span class="mt-3 block font-display text-xl font-bold uppercase text-ink-950 transition group-hover:text-brand-600">Sciences &amp; environnement</span>
                        <span class="mt-3 block text-sm leading-6 text-muted">Étudier le vivant, la terre et les enjeux climatiques.</span>
                    </span>
                    <span class="self-end text-2xl text-brand-500" aria-hidden="true">↗</span>
                </a>
                <a href="/inscription.php" class="course-card group" data-reveal>
                    <span>
                        <span class="block text-xs font-bold uppercase tracking-widest text-brand-600">02</span>
                        <span class="mt-3 block font-display text-xl font-bold uppercase text-ink-950 transition group-hover:text-brand-600">Droit &amp; société</span>
                        <span class="mt-3 block text-sm leading-6 text-muted">Comprendre les règles qui organisent la vie en commun.</span>
                    </span>
                    <span class="self-end text-2xl text-brand-500" aria-hidden="true">↗</span>
                </a>
                <a href="/inscription.php" class="course-card group" data-reveal>
                    <span>
                        <span class="block text-xs font-bold uppercase tracking-widest text-brand-600">03</span>
                        <span class="mt-3 block font-display text-xl font-bold uppercase text-ink-950 transition group-hover:text-brand-600">Économie &amp; innovation</span>
                        <span class="mt-3 block text-sm leading-6 text-muted">Entreprendre et inventer les modèles de demain.</span>
                    </span>
                    <span class="self-end text-2xl text-brand-500" aria-hidden="true">↗</span>
                </a>
                <a href="/inscription.php" class="course-card group" data-reveal>
                    <span>
                        <span class="block text-xs font-bold uppercase tracking-widest text-brand-600">04</span>
                        <span class="mt-3 block font-display text-xl font-bold uppercase text-ink-950 transition group-hover:text-brand-600">Arts, langues &amp; cultures</span>
                        <span class="mt-3 block text-sm leading-6 text-muted">Explorer les langues, les textes et les imaginaires.</span>
                    </span>
                    <span class="self-end text-2xl text-brand-500" aria-hidden="true">↗</span>
                </a>
            </div>
        </div>
    </section>

    <!-- Le campus -->
    <section id="campus" class="bg-surface py-16 sm:py-20">
        <div class="mx-auto grid max-w-7xl items-center gap-12 px-5 lg:grid-cols-2 lg:px-8">
            <div data-reveal>
                <p class="eyebrow">Bienvenue aux Rives</p>
                <h2 class="mt-3 font-display text-3xl font-extrabold uppercase leading-tight text-ink-950 sm:text-4xl">Un campus vivant, à la mesure de vos ambitions</h2>
                <p class="mt-5 leading-7 text-muted">
                    Bibliothèques ouvertes tard, ateliers associatifs, espaces de recherche et berges accessibles à pied : ici, la vie étudiante fait partie du parcours.
                </p>

                <ul class="mt-9 grid gap-7 sm:grid-cols-3">
                    <li>
                        <span class="grid size-12 place-items-center rounded-full bg-brand-500 text-white" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.5C10.5 5.2 8.6 4.5 4.5 4.5v14c4.1 0 6 .7 7.5 2 1.5-1.3 3.4-2 7.5-2v-14c-4.1 0-6 .7-7.5 2Zm0 0v14" /></svg>
                        </span>
                        <p class="mt-3 text-xs font-bold uppercase leading-5 tracking-wide text-ink-950">Bibliothèques ouvertes tard</p>
                    </li>
                    <li>
                        <span class="grid size-12 place-items-center rounded-full bg-brand-500 text-white" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M9.5 3h5M10.5 3v5.2L5.8 17a2.4 2.4 0 0 0 2.1 3.5h8.2a2.4 2.4 0 0 0 2.1-3.5l-4.7-8.8V3M8 14h8" /></svg>
                        </span>
                        <p class="mt-3 text-xs font-bold uppercase leading-5 tracking-wide text-ink-950">Espaces de recherche</p>
                    </li>
                    <li>
                        <span class="grid size-12 place-items-center rounded-full bg-brand-500 text-white" aria-hidden="true">
                            <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.8" stroke="currentColor" class="size-6"><path stroke-linecap="round" stroke-linejoin="round" d="M3 17c3-2.5 6-2.5 9 0s6 2.5 9 0M3 12c3-2.5 6-2.5 9 0s6 2.5 9 0M12 3l1.8 4.5L12 12l-1.8-4.5L12 3Z" /></svg>
                        </span>
                        <p class="mt-3 text-xs font-bold uppercase leading-5 tracking-wide text-ink-950">Berges accessibles à pied</p>
                    </li>
                </ul>

                <a href="/login.php" class="mt-10 inline-flex items-center gap-2 text-sm font-bold uppercase tracking-wide text-brand-600 transition hover:text-brand-500">Accéder au portail étudiant <span aria-hidden="true">→</span></a>
            </div>

            <div class="relative" data-reveal>
                <img
                    class="aspect-4/3 w-full rounded-card object-cover shadow-lift"
                    src="https://images.unsplash.com/photo-1562774053-701939374585?auto=format&fit=crop&w=1400&q=85"
                    alt="Bâtiment universitaire contemporain entouré d’arbres" />
                <div class="absolute bottom-5 left-5 max-w-xs bg-ink-950 p-5 text-white shadow-lift">
                    <p class="font-display text-base font-bold uppercase">Un campus au bord du fleuve</p>
                    <p class="mt-1 text-sm text-white/70">Un lieu de rencontres, d’expériences et de découvertes.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Admissions -->
    <section id="admissions" class="bg-ink-950 py-16 text-white sm:py-20">
        <div class="mx-auto flex max-w-7xl flex-col items-start gap-8 px-5 sm:flex-row sm:items-center sm:justify-between lg:px-8" data-reveal>
            <div>
                <p class="eyebrow !text-brand-400">Rentrée 2026–2027</p>
                <h2 class="mt-3 font-display text-3xl font-extrabold uppercase text-white sm:text-4xl">Votre prochaine étape commence ici</h2>
            </div>
            <a href="/inscription.php" class="btn-primary shrink-0">Commencer mon inscription</a>
        </div>
    </section>
</main>

<?php require dirname(__DIR__) . '/templates/layout/footer.php'; ?>
