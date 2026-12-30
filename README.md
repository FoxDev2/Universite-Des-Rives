# Université des Rives

> Le savoir prend racine. L'avenir s'ouvre.

## Le campus

Fondée en 1974, l'**Université des Rives** est un campus au bord du fleuve, pensé comme un lieu de rencontres, d'expériences et de découvertes.

Bibliothèques ouvertes tard, ateliers associatifs, espaces de recherche et berges accessibles à pied : ici, la vie étudiante fait partie du parcours.

## Nos domaines d'études

- Sciences & environnement
- Droit & société
- Économie & innovation
- Arts, langues & cultures

## Admissions et vie étudiante

Les candidatures pour la rentrée 2026–2027 se déposent en ligne sur le site de l'université. Une fois inscrits, les étudiants accèdent à leur espace étudiant.

Des services accompagnent la vie sur le campus : résidence universitaire, restaurant universitaire, transport et demande de bourse.

---

*Un campus, mille horizons.*

## Stack

- **Frontend:** HTML, Tailwind CSS 4 (compilé avec `@tailwindcss/cli`), JavaScript vanilla
- **Backend:** PHP >= 8.4 natif (sans framework), PDO MySQL
- **Base de données:** MySQL 8.0 (`utf8mb4`)

Le `Dockerfile` multi-étapes compile les assets sous Node.js puis sert l'application avec FrankenPHP/Caddy en production.

## Prérequis

- Node.js >= 20
- PHP >= 8.4 avec l'extension `pdo_mysql`
- MySQL >= 8.0 (instance locale ou distante)
- Git

## Installation

```sh
npm ci
npm run build:css
```

Créer la base de données MySQL, puis importer le schéma fourni dans `database/campus_base_latest.sql`.

## Configuration

Copiez `.env.example` vers `.env` et remplissez vos propres valeurs.

```dotenv
DB_HOST=localhost
DB_PORT=3306
DB_NAME=inscription_campus
DB_USER=<votre_utilisateur>
DB_PASSWORD=<votre_mot_de_passe>
```

## Lancement

Depuis la racine du projet :

```sh
php -S localhost:8000 -t public
```

Puis ouvrir [http://localhost:8000](http://localhost:8000).

Après toute modification des styles (`resources/css/app.css`), relancer `npm run build:css`.

## Structure du projet

```
app/            # Actions, authentification/session, validation
public/         # Point d'entrée web et assets (CSS compilé, JS)
config/         # Configuration (connexion à la base de données)
database/       # Schéma SQL de la base
templates/      # Layouts et fragments de pages
resources/css/  # Source de la feuille de style Tailwind
storage/        # Fichiers téléversés (hors racine web)
```

## Tests

Aucun test automatisé n'est encore présent dans le projet. Vérification manuelle après installation : compilation du CSS (`npm run build:css`), page d'accueil, parcours d'inscription et de connexion avec des données de test.

## Licence

MIT
