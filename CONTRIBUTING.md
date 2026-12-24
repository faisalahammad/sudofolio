# Contributing to Sudofolio

Bug reports and pull requests are welcome. For a new feature, open an issue first so we can agree on it before you write code.

## Run the theme

You need Node 22 or newer. WordPress runs inside Node, so there is no Docker or database to set up.

```sh
npm install
npm start
```

Open http://127.0.0.1:9400. You are logged in, with sample posts and projects. Edit a file and reload the page to see the change.

## Run the checks

```sh
npx playwright install chromium   # once
npm test
```

This runs the official Theme Check, validates every pattern and template in the editor, and opens the main pages on phone and desktop sizes to look for PHP errors, sideways scrolling and accessibility problems.

To test another version:

```sh
WP_VERSION=6.7 PHP_VERSION=7.4 npm test
```

For coding standards you need PHP and Composer:

```sh
composer install
composer lint
composer fix   # fixes what it can
```

GitHub runs the same checks on every pull request.

## Build the zip

```sh
npm run build
```

This checks that the version numbers match, then writes `dist/sudofolio.zip`. The zip holds only the files that ship with the theme, so you can upload it to a site or to WordPress.org.

## Use an AI assistant

`AGENTS.md` describes the project for coding assistants. Claude Code reads it through `CLAUDE.md`. Read and test what an assistant writes before you open a pull request, because you are responsible for it.

## Rules that keep the theme in the WordPress.org directory

- Use core blocks only. No custom blocks, shortcodes or post types.
- Load nothing from other servers.
- Everything must be compatible with the GPL, and new fonts or images need a line in `readme.txt`.
- Put visible text in `patterns/*.php` so it can be translated.
- Prefix functions, block styles and patterns with `sudofolio`.
- Do not add packages that ship with the theme. npm and Composer are only for development.

## Release a version

For maintainers:

1. Change the version in `style.css` and the stable tag in `readme.txt`, and add a changelog entry.
2. Merge to `main` and wait for the checks to pass.
3. Tag it: `git tag v1.2.3 && git push origin v1.2.3`.

GitHub tests the tag, builds `sudofolio.zip` and publishes the release. Upload that zip at https://wordpress.org/themes/upload/.
