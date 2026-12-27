# Constellation · XI Novels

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
