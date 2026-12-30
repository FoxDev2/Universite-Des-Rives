<div class="bg-ink-950 text-xs text-white/70">
  <div class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-5 py-2 lg:px-8">
    <p class="uppercase tracking-wide">Candidatures ouvertes — Rentrée 2026–2027</p>
    <p class="hidden items-center gap-5 sm:flex">
      <a href="/login.php" class="transition hover:text-white">Espace étudiant</a>
      <a href="/inscription.php" class="font-semibold uppercase tracking-wide text-brand-400 transition hover:text-brand-300">S’inscrire</a>
    </p>
  </div>
</div>

<header class="sticky top-0 z-40 border-b border-line bg-surface shadow-sm">
  <nav class="mx-auto flex max-w-7xl items-center justify-between gap-5 px-5 py-4 lg:px-8" aria-label="Navigation principale">
    <a href="/" class="flex items-center gap-3" aria-label="Université des Rives, accueil">
      <span class="grid size-11 place-items-center rounded-card bg-brand-500 text-lg font-extrabold text-white">R</span>
      <span class="leading-tight">
        <span class="block font-display text-lg font-bold text-ink-950">Université</span>
        <span class="block text-xs font-semibold uppercase tracking-widest text-brand-600">des Rives</span>
      </span>
    </a>

    <div class="hidden items-center gap-8 text-[13px] font-semibold uppercase tracking-wide text-ink-800 md:flex">
      <a class="transition hover:text-brand-600" href="#">Administration</a>
      <a class="transition hover:text-brand-600" href="/login.php">Étudiants</a>
      <a class="transition hover:text-brand-600" href="#contacts">Contacts</a>
    </div>

    <div class="flex items-center gap-2 sm:gap-3">
      <a href="/login.php" class="hidden px-2 py-2 text-sm font-semibold text-ink-950 transition hover:text-brand-600 sm:block">Connexion</a>
      <a href="/inscription.php" class="btn-primary hidden !min-h-10 px-5 sm:inline-flex">S’inscrire</a>
      <button type="button" class="grid size-11 place-items-center rounded-card border border-line text-ink-950 md:hidden" data-mobile-menu-button aria-expanded="false" aria-controls="mobile-menu" aria-label="Ouvrir le menu">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" class="size-6" aria-hidden="true"><path stroke-linecap="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" /></svg>
      </button>
    </div>
  </nav>

  <div id="mobile-menu" class="hidden border-t border-line bg-surface md:hidden" data-mobile-menu>
    <div class="space-y-1 px-5 py-4 text-sm font-semibold uppercase tracking-wide text-ink-800">
      <a class="block rounded-card px-3 py-3 transition hover:bg-brand-50 hover:text-brand-600" href="#">Administration</a>
      <a class="block rounded-card px-3 py-3 transition hover:bg-brand-50 hover:text-brand-600" href="/login.php">Étudiants</a>
      <a class="block rounded-card px-3 py-3 transition hover:bg-brand-50 hover:text-brand-600" href="#contacts">Contacts</a>
      <a class="block rounded-card px-3 py-3 transition hover:bg-brand-50 hover:text-brand-600" href="/login.php">Connexion</a>
      <a class="btn-primary mt-3 w-full" href="/inscription.php">S’inscrire</a>
    </div>
  </div>
</header>
