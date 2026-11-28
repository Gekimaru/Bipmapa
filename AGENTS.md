# AGENTS.md

Operational notes for AI agents working in this repository. Human-facing docs live in `README.md`.

## Project
Bipmapa: a map of Polish public contracting authorities built from BZP (e-Zamówienia) notices.
Plain PHP 8.3 (no framework), hand-written MVC, PostgreSQL 17, Nginx, Docker Compose. University project
(WDPAI, PK) - the author must understand and defend every line, so prefer simple, explicit code.
Follow current practice, not legacy habits: if new projects no longer do something (e.g. header/footer partials
that split tags across files, views relying on implicit outer variables), use today's equivalent. Don't force
trendy patterns where a simple one is enough.

## Architecture
```
public/index.php        front controller: autoload, route table, central error handling
src/Routing.php         method + regex routes, {id} params; throws HttpException (404/405/400)
src/Http/               HttpException + BadRequest/NotFound/MethodNotAllowed exceptions
src/controllers/        App\Controller\*  - extend AppController (render()); one class per area
src/data/SampleData.php TEMPORARY in-memory data; replaced by repositories (labs 7-8)
src/models/             (planned) entities + enums           -> App\Model\
src/repositories/       (planned) ALL SQL, PDO prepared only -> App\Repository\
src/View/Html.php       output escaping helper (views get it as $e)
public/views/layout.html.php  the only file with <!DOCTYPE>, <html>, <head>, <body>; prints $content
public/views/*.html.php views (page body only); public/views/components/ = standalone components (head, nav, footer)
src/View/Component.php  renders a component in isolation (views/layout get it as $component)
public/styles/           tokens.css (theme variables) -> base.css -> layout.css -> components/*.css (one file per component),
                        linked in that order by components/head.html.php ($stylesheets)
public/js/theme.js      light/dark/system switch; the inline script in head sets data-theme before CSS (no FOUC)
docker/                 nginx, php (entrypoint runs composer install), db (init.sql)
```
Request flow: `GET /notices/1` -> nginx (`try_files` -> `index.php`) -> `Routing::dispatch` (regex, `id` validated
as positive int, else 400) -> `NoticeController::show(1)` -> (later `NoticeRepository` -> PostgreSQL) ->
`AppController::render('notice', [...])` -> view rendered into `$content` -> `layout.html.php` -> escaped HTML. Any `HttpException` is caught in `index.php` and
rendered by `ErrorController` with the right status (404 uses `not-found`, others `error`).

## Commands (Docker runs on carbon, not on Windows)
```
cp .env.example .env
docker compose up -d --build            # app http://<host>:8080, pgAdmin :5050, Mailpit :8025, Postgres :5433
docker compose --profile ai up -d       # also start Ollama (needs NVIDIA GPU)
docker compose exec php php -l <file>   # lint
docker compose exec php composer dump-autoload
docker compose exec db psql -U docker -d db
docker compose logs php | grep -iE 'warning|notice|fatal'   # must be empty
```
`vendor/` is gitignored; the php container runs `composer install` on start if it is missing.

## Conventions
- Every PHP file: `declare(strict_types=1);`, typed properties/params/returns, namespaces per PSR-4 (composer.json).
- Backend must stay object-oriented (rubric hard gate): no procedural business logic, no SQL outside repositories.
- Adding a page: route in `public/index.php` -> method on a controller -> view in `public/views/` containing only
  the page body (usually one `<main id="content">`). `render()` wraps it in `layout.html.php`; views never include
  the layout, nav or footer themselves. Pass at least two values to the view; every view output goes through `$e()`.
- Views and components are self-contained: every element a file opens it also closes, and it never closes an
  element opened elsewhere. No dangling `<html>`, `<body>`, `<main>`, `<div>`... split across files. Only
  `layout.html.php` owns the document skeleton (`<!DOCTYPE>`, `<html>`, `<head>`, `<body>`).
- Components (`public/views/components/`) are standalone, not partials: render them only with
  `<?= $component('name', ['prop' => $value]) ?>` (`App\View\Component`), never `require`/`include` them.
  A component sees only the props passed in (plus `$e`), never the caller's variables, and documents its props
  in a comment at the top of the file.
- Route params named `id` / `*Id` are validated as positive ints in `Routing` (400 otherwise).
- HTML: semantic, real elements only (`details/summary`, `fieldset/legend`, `label` per input), `lang="pl"`.
- CSS: colours only via tokens (`var(--color-...)`), never hex in components; dark values live only in
  `html[data-theme="dark"]` in tokens.css. Variants change component variables (`--btn-bg`, `--badge-fg`) instead of
  repeating rules. Native CSS nesting, no build step. New component = new file in `public/styles/components/` +
  an entry in `$stylesheets`. Check contrast with `python ../../reviews/contrast-check.py` after changing tokens.
- LF line endings (`.gitattributes`). Commits: Conventional Commits (`feat:`, `fix:`, `docs:`, `chore:`), small.

## Rules for AI agents
- Do not commit or push unless the user explicitly asks. Never rewrite history.
- Never print or commit secrets; they live in `.env` (gitignored), with `.env.example` as the template.
- Use PDO prepared statements only; escape output with `$e()` / `htmlspecialchars`; no raw `$_GET`/`$_POST` in views.
- Do not add frameworks or Composer packages without asking. Keep diffs small and explain what changed.
- Verify before saying done: `php -l`, curl the affected routes (status + content), check `docker compose logs php`.
- Other containers on the host are not ours; only touch this project's compose stack.
