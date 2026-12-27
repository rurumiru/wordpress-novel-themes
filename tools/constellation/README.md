# Constellation · XI Novels

## XI Platform

To install the release, use the [plugin ZIP](https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/xi-platform.zip) and the [installation guide](../../docs/install.md). The source folder alone omits the packaged modules and theme.

To build the plugin, start at the repository root with PHP 8.0+, the ZIP extension, Node.js 22 and npm. The compiled CSS is checked in. If the styles are unchanged, the PHP build command alone is enough.

```sh
cd tools/constellation
npm ci
npm run platform
cd ../..
node --check plugins/xi-platform/assets/platform.js
php tools/build-platform.php
```

`platform.css` imports the shared dashboard and profile styles in `platform-base.css` before editor and responsive rules in `platform-edit.css`. Commit the generated `plugins/xi-platform/assets/platform.css` with its sources.

The packager lints PHP files and writes `dist/xi-platform.zip`. It includes the plugin, the four modules, `themes/xin-v2` under `bundle/`, the license and the Russian operator guide. The only root directory in the archive is `xi-platform/`. Test a fresh install and migration on an isolated site before shipping. [Release checks](../../docs/xi-platform-checks.md)

## Theme

The WordPress theme ships with a local, compiled stylesheet. Installing a theme ZIP requires no Node.js tooling. To change the design, run these commands from the repository root with Node.js 22 and npm.

```sh
cd tools/constellation
npm ci
npm run build
```

Edit the component files here, then commit the generated `themes/xin-v2/assets/css/constellation.css` alongside your changes. The Tailwind CSS 4 CLI is pinned in the lockfile. The build references utilities for `@apply` and skips Preflight so WordPress and plugin elements keep their own defaults.

| Source | Scope |
| --- | --- |
| `theme.css` | Shared palette, navigation, homepage, catalog, covers and title pages |
| `library.css` | Banners, chapter feed and ranking tabs |
| `horizon.css` | Illustrated footer, language and theme controls |
| `pages.css` | Authentication, empty states, rankings and reader hub |
| `guide.css` | Help, community guidelines, contacts and support |

## Site configuration

XIN Setup assigns the information page template to `help`, `contacts` and `rules`. To do this manually, use those page slugs and assign the **Информационная страница** template. Leave the body empty for the built-in guide or publish your own content in the editor. The original Russian setup prompt on the rules page also uses the built-in guide. The default contact page links to this theme's public issue tracker. Replace its content to provide your own support channel.

Configure footer menus in WordPress. The author banner uses the studio page and the help guide links to `#publish`. If you replace the guide, add that anchor to your author instructions. Configure a support URL only if you offer one. Without it the default support page gives readers nonfinancial ways to help.

After rebuilding, clear any page cache and test small and large screens in RU, EN and PT-BR. Check keyboard navigation, reduced motion, theme switching and the help filter. Search runs in the browser. The answers also work with JavaScript disabled.
