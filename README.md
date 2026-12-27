<p align="center">
  <a href="README.md">English</a>　·　<a href="README.ru.md">Русский</a>　·　<a href="README.pt-BR.md">Português (Brasil)</a>
</p>

[![XI Novels · XI Platform 1.0.0 · WordPress](docs/media/xi-platform/cover.jpg)](https://github.com/rurumiru/wordpress-novel-themes/releases/tag/xi-platform-v1.0.0)

<p align="center">
  <strong><a href="https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/xi-platform.zip">↓ Download plugin · ZIP</a></strong>　 · 　<a href="https://wp.xi.community/?lang=en">Live demo ↗</a>　 · 　<a href="docs/install.md">Installation</a>　 · 　<a href="https://rurumiru.github.io/wordpress-novel-themes/index.html#gallery">Screenshots</a>　 · 　<a href="https://github.com/rurumiru/wordpress-novel-themes/releases/tag/xi-platform-v1.0.0">Release notes</a>
</p>

# Publish serial fiction with WordPress

XI Platform brings readers, authors and translators together on an XI Novels site. Publish chapters in the studio, follow a series across devices and manage the library from one dashboard.

**One upload.** XI Platform 1.0.0 bundles the XI Community Library theme (`xin-v2` 3.1.0-beta.7) and four modules. WordPress keeps the theme and plugin separately active.

**WordPress 6.4+**　 · 　**PHP 8.0+**　 · 　mbstring　 · 　Tailwind CSS 4　 · 　[GPL-2.0+](LICENSE)

## Installation

1. Back up your site. Upload [**xi-platform.zip**](https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/xi-platform.zip) directly under Plugins → Add Plugin → Upload Plugin and activate XI Platform.
2. Open XI Platform and install the included theme if prompted. An existing xin-v2 folder is preserved.
3. On a new site, go to Site checks → Set up pages and menus. Optionally import the demo library with PHP GD enabled.

> **Already using XI Novels?** With the four older plugins or any subset active, use Modules → Use bundled modules. Check the library before archiving old copies. Skip setup and demo import on an existing catalog.

[Full installation guide →](docs/install.md)　 · 　[Help center](https://wp.xi.community/help/?lang=en)　 · 　[Build from source](tools/constellation/README.md#xi-platform)

## Inside the plugin

| Writing studio | Chapter editor |
| :--- | :--- |
| [![Writing studio](docs/media/xi-platform/studio.jpg)](docs/media/xi-platform/studio.jpg) | [![Chapter editor](docs/media/xi-platform/editor.jpg)](docs/media/xi-platform/editor.jpg) |
| Search your projects, filter drafts and scheduled releases, then open a title to edit its cover, synopsis, glossary or chapters. | Write in TinyMCE or HTML, preview a chapter and load an earlier revision. Focus mode, dark mode and TXT import and export are built in. |

| Reader profile | WordPress dashboard |
| :--- | :--- |
| [![Reader profile](docs/media/xi-platform/reader-profile.jpg)](docs/media/xi-platform/reader-profile.jpg) | [![WordPress dashboard](docs/media/xi-platform/admin.jpg)](docs/media/xi-platform/admin.jpg) |
| Choose an avatar and cover, pin a project and resume the last chapter. Only the owner sees reading history, shelves and streaks. | Turn modules on or off, check page links, find books with missing covers and adjust catalog and reader settings. Administrators can also open /manage/ on the site. |

<details>
<summary><strong>A closer look</strong> · Site dashboard / Focus mode / Mobile views</summary>

Review author applications and open moderation from the same page you use to configure the platform.

[![Site dashboard](docs/media/xi-platform/dashboard.jpg)](docs/media/xi-platform/dashboard.jpg)

| Site settings | Focus mode |
| :--- | :--- |
| [![Site settings](docs/media/xi-platform/settings.jpg)](docs/media/xi-platform/settings.jpg) | [![Focus mode](docs/media/xi-platform/focus.jpg)](docs/media/xi-platform/focus.jpg) |

<p align="center">
  <a href="docs/media/xi-platform/admin-mobile.jpg"><img width="245" src="docs/media/xi-platform/admin-mobile.jpg" alt="WordPress dashboard"></a>
  　<a href="docs/media/xi-platform/editor-mobile.jpg"><img width="245" src="docs/media/xi-platform/editor-mobile.jpg" alt="Chapter editor"></a>
</p>

This gallery uses test profiles. The public demo requires the corresponding account permissions to open the studio or moderation tools.

</details>

## Explore XI Novels

[**15 books · 65 chapters · 13 genres**](https://wp.xi.community/?lang=en)　 · 　[See all screens ↗](https://rurumiru.github.io/wordpress-novel-themes/index.html)

[![XI Novels · 15 books · 65 chapters · 13 genres](docs/media/platform/home-en.jpg)](https://wp.xi.community/?lang=en)

<details>
<summary>Illustrated history of XI Novels</summary>

The first public beta came out on 15 August 2026, XI Novels 3 on 13 October. In between there were 26 tagged releases, and the look was rebuilt four times.

<table>
<tr>
<td width="44%" valign="top">

**0.0.1-beta** · 15 August

The first public beta, still called XI Novels. A dark scheme by default with a pink accent, and Bootstrap 5.3.3 bundled in the theme and re-skinned through HSL tokens. The home page was built from twelve independent blocks: a row of section icons, "Trending now" and a counter strip. The reader opened full-screen, without the site header and footer.

From day one: zero external requests, an author studio outside `/wp-admin`, Russian and English.

</td>
<td width="56%"><img src="docs/media/history/home-0.0.1.jpg" alt="Home, 0.0.1"></td>
</tr>
<tr>
<td valign="top">

**0.0.8 – 0.0.9** · 16 August

Sign-in, sign-up and password recovery moved onto a page of the site. Crimson gave way to white paper and graphite, buttons stopped being bubbles, and the site column narrowed to 1160 px. Moderators got a control panel on the site itself: users, roles, the review queue, titles and settings.

</td>
<td><img src="docs/media/history/home-0.0.9.jpg" alt="Home, 0.0.9"></td>
</tr>
<tr>
<td colspan="2" valign="top">

**0.1 – 0.8** · 18–30 August

Two weeks went into features: EPUB and FB2 export, reading streaks and achievements, co-authors, paid chapters through WooCommerce, discussions as a separate module, and a chapter import plugin for .docx and Google Docs. TinyMCE was replaced by a chapter editor of the theme's own — about 600 lines, no npm, and pasting from Word or Google Docs arrives clean. A translator's glossary, the XI Studio look editor with a live preview, Brazilian Portuguese. Paragraph tools and read-aloud, contributed by HeavenlyCatCodes in a pull request. The reader hub, a ranking page of its own, bulk title management.

0.8.0 added a comics section. The format is a field on the title rather than a second post type, so the catalog, ranking and studio stayed shared. It also added page uploads to S3-compatible storage, and the theme was renamed XIN-Com.

</td>
</tr>
<tr>
<td valign="top">

**0.9.0** · 9 September

The look was rebuilt around the book: warm paper, ink and a single stamp-red accent, serif headings, hairlines instead of shadows. The icon row and the counter strip were switched off by default; glows and gradients went away.

Load test: a sandbox with 400 titles and 14,000 chapters. A 4,000-chapter title opens in half a second on a cold cache.

</td>
<td><img src="docs/media/history/home-0.9.0.jpg" alt="Home, 0.9.0"></td>
</tr>
<tr>
<td valign="top">

**2.0.0** · 12 September

A second theme, XIN-V2, written from scratch for large libraries and without a CSS framework. It brought endless scrolling in the reader, read-aloud, per-paragraph bookmarks and quotes, Web Push for new chapters and scheduled publishing. Two plugins shipped next to it: XIN Turbo (speed) and XIN Setup (site setup). Both themes share the `_xin_*` data model.

</td>
<td><img src="docs/media/history/home-2.0.0.jpg" alt="Home, 2.0.0"></td>
</tr>
<tr>
<td valign="top">

**3.0** · 12–13 October

XI Novels 3, with XIN-V2 as the primary theme. A new logo and two-level navigation, an editorial home page with an illustrated carousel, a cover-first catalog, and title pages with a personal 1–5 rating. The reader went back to one chapter per page. The whole interface is set in Manrope, and discussions show roles.

3.0.1 added an illustrated demo; 3.0.3 rebuilt the ranking page and reviewed the English and Brazilian Portuguese translations, 683 entries each.

</td>
<td><img src="screenshots/xin-v2-3/home-light.jpg" alt="Home, 3.0"></td>
</tr>
</table>

**The reader, then and now**

| 0.0.1 · August | 3.0 · October |
|---|---|
| ![Reader, 0.0.1](docs/media/history/reader-0.0.1.jpg) | ![Reader, 3.0](screenshots/xin-v2-3/reader-desktop.jpg) |

</details>

---

[Changelog](CHANGELOG.md)　 · 　[Release checks](docs/xi-platform-checks.md)　 · 　[Earlier releases](https://github.com/rurumiru/wordpress-novel-themes/releases)　 · 　[GitHub Issues](https://github.com/rurumiru/wordpress-novel-themes/issues)　 · 　[GPL](LICENSE)
