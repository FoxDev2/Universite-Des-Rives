# Universite-Des-Rives

## Structure

- `public/` contains the web entry points and public assets. Configure the web server document root to this directory.
- `app/` contains application actions and validation.
- `config/` contains application configuration.
- `database/` contains database exports and schema files.
- `templates/` contains shared page layouts and fragments.
- `resources/css/` contains the source stylesheet.

## Run locally

Build the stylesheet with `npm run build:css`, then start the PHP development server from the project root:

```sh
php -S localhost:8000 -t public
```