# Replace CodeKit with Vite Build for Firewell Theme

## Context
The Firewell theme currently uses CodeKit 2 for SCSS compilation. CodeKit is a macOS-only GUI app that isn't portable or scriptable. We need a modern, npm-based build tool that any developer can use. The theme has simple needs: SCSS → CSS compilation and JS minification. Vite is the best fit — simpler config than Webpack, built-in SCSS/PostCSS support, and fast watch mode.

## Strategy
- **Vite** with `vite build --watch` for dev (not the Vite dev server, since this is a PHP theme)
- **SCSS → single CSS file** via Vite's built-in Sass support
- **JS files stay individual** (not bundled) — they're conditionally enqueued in PHP
- **Autoprefixer** via PostCSS replaces manual vendor prefix mixins
- **Minimal PHP changes** — just update two path constants

## Files to Create

### 1. `package.json` (theme root)
- Scripts: `dev` (vite build --watch), `build` (vite build)
- Dev deps: `vite`, `sass-embedded`, `autoprefixer`, `postcss`, `glob`, `terser`

### 2. `vite.config.js` (theme root)
- SCSS entry: `assets/styles/style.scss` (via a tiny JS wrapper)
- JS entries: all `assets/scripts/*.js` files (auto-discovered via glob)
- Output to `dist/` with original filenames (no hashing — WP handles cache busting)
- Copy `admin.css` and `login.css` to dist as-is
- Sourcemaps in dev mode

### 3. `postcss.config.js` (theme root)
- Autoprefixer plugin only

### 4. `.browserslistrc` (theme root)
- `> 1%`, `last 2 versions`, `not dead`

### 5. `assets/styles/style-entry.js` (1 line)
- `import './style.scss';` — Vite requires a JS entry to process CSS

## Files to Modify

### 6. `functions.php` (lines 78-80)
Change:
```php
define( 'CHILD_THEME_CSS', CHILD_URL . '/assets/styles' );
define( 'CHILD_THEME_JS', CHILD_URL . '/assets/scripts' );
```
To:
```php
define( 'CHILD_THEME_CSS', CHILD_URL . '/dist/styles' );
define( 'CHILD_THEME_JS', CHILD_URL . '/dist/scripts' );
```
Also update admin.css and login.css enqueues (lines 112, 119) to use `CHILD_URL . '/assets/styles'` directly since those aren't compiled.

### 7. `lib/functions/scripts.php` (line 7)
Change version from `'1.0'` to `filemtime( CHILD_DIR . '/dist/styles/style.css' )` for proper cache busting.

### 8. `.gitignore` (project root)
Add `node_modules/` and `dist/` under the theme's gitignore entries. Built files won't be in the repo — run `npm run build` before deployment.

## Cleanup (optional, can be done later)
- Delete `config.codekit` and `.codekit-cache/`
- Delete `assets/scripts/min/` (Vite handles minification)
- Delete `assets/styles/.sass-cache/`

## Verification
1. Run `npm install` in theme directory
2. Run `npm run build` — verify `dist/styles/style.css` and all JS files appear in `dist/scripts/`
3. Load the site in browser — verify styles render correctly
4. Check browser devtools Network tab — confirm CSS and JS load from `/dist/` paths
5. Run `npm run dev` — edit an SCSS file and verify it rebuilds
