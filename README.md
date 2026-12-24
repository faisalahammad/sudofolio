# Sudofolio

[![CI](https://github.com/faisalahammad/sudofolio/actions/workflows/ci.yml/badge.svg)](https://github.com/faisalahammad/sudofolio/actions/workflows/ci.yml)

A WordPress block theme for developers who want to show projects and write about them. Every project and post gets a giant code symbol as its cover, so your site looks finished before you add a single image.

![Sudofolio homepage with large curly braces around the introduction and a grid of project covers](.github/images/home.png)

## Pages

| Blog | Post |
|---|---|
| ![Blog page with a large first post and a list of posts](.github/images/blog.png) | ![Single post with a symbol header and a code block](.github/images/post.png) |
| **Projects** | **Project** |
| ![Projects page with colorful covers](.github/images/projects.png) | ![Single project with role, tools, year and source](.github/images/project.png) |

## On a phone

| Home | Blog | Project |
|---|---|---|
| ![Homepage on a phone](.github/images/phone-home.png) | ![Blog on a phone](.github/images/phone-blog.png) | ![Project on a phone](.github/images/phone-project.png) |

## Style variations

| Night | Paper | Mono |
|---|---|---|
| ![Night style with a dark purple background](.github/images/style-night.png) | ![Paper style with a white background and pastel covers](.github/images/style-paper.png) | ![Mono style with gray covers](.github/images/style-mono.png) |

## Install

You need WordPress 6.7 and PHP 7.4 or newer.

1. Download `sudofolio.zip` from the [latest release](https://github.com/faisalahammad/sudofolio/releases/latest).
2. In WordPress, go to Appearance, Themes, Add New, Upload Theme.
3. Create a category with the slug `projects` and add your projects to it as posts. For a single project, choose the "Project" template.

## Contribute

```sh
npm install
npm start       # local WordPress with sample content
npm test        # all checks
npm run build   # dist/sudofolio.zip
```

You only need Node 22 or newer. Read [CONTRIBUTING.md](CONTRIBUTING.md) first. AI assistants can use [AGENTS.md](AGENTS.md).

## License

GPLv2 or later. The bundled fonts use the SIL Open Font License 1.1. See `readme.txt` for details.
