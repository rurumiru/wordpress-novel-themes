# XI Novels　 /　 3.1 Beta 7

[English](README.md)　·　[Русский](README.ru.md)　·　[Português (Brasil)](README.pt-BR.md)

**A home for serial fiction** — A WordPress library where readers follow new chapters and teams publish from the same site.

[📚 Live demo](https://wp.xi.community/?lang=en)　·　[🌐 Project site](https://rurumiru.github.io/wordpress-novel-themes/index.html)　·　[Download kit](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xi-platform-3.1.0-beta.7.zip)　·　[Theme only](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xin-v2-3.1.0-beta.7.zip)　·　[Release ↗](https://github.com/rurumiru/wordpress-novel-themes/releases/tag/v3.1.0-beta.7)

[![XI Novels](docs/media/platform/home-en.jpg)](https://wp.xi.community/?lang=en)

**Constellation　·　3.1 Beta 7**　Tailwind CSS 4 powers a new homepage, chapter feed, rankings, sign-in and illustrated footer. Search the help center by question or answer.

[Help center](https://wp.xi.community/help/?lang=en)　·　[Sign in](https://wp.xi.community/account/?lang=en)　·　[Theme development](tools/constellation/README.md)

<details><summary>Explore the redesign</summary>

![Illustrated footer](docs/media/platform/footer.jpg)

| Sign in | Help center |
| --- | --- |
| ![Sign in](docs/media/platform/signin.jpg) | ![Help center](docs/media/platform/guide-en.jpg) |

</details>

**WordPress 6.4+　 /　 PHP 8.0+　 /　 mbstring　 /　 GPL-2.0+　 /　 RU · EN · PT-BR**

## Platform

### 01　Discover

From the illustrated carousel to the newest chapter. Follow a series from the home page, compare reader rankings by genre or browse the release feed.

### 02　Build a shortlist

Choose covers or a list. Require any or all selected genres, exclude others and combine tags, status, author or translator, country, year range, minimum rating and chapter count. Sort by date in either direction, latest chapter, views, rating, length or title.

<details><summary>Screenshot</summary>

![Build a shortlist](docs/media/platform/live-en.jpg)

</details>

### 03　Inside a book

Read the synopsis, check credits and see the last three published chapters. Rate from 1 to 5, save a favorite or pick a shelf. Open the full chapter index to search by title.

<details><summary>Screenshot</summary>

![Inside a book](docs/media/platform/more5.jpg)

</details>

### 04　Read at your pace

One chapter per page. Adjust type, spacing and colors, then resume from your library. XI Shelves keeps reading status separate from your last chapter and favorites.

<details><summary>Screenshot</summary>

![Read at your pace](docs/media/platform/reader-desktop.jpg)

</details>

### 05　Discuss a chapter

Reply in context, identify team members by role and send a comment with Ctrl or Cmd + Enter. Deleting a comment requires confirmation.

<details><summary>Screenshot</summary>

![Discuss a chapter](docs/media/platform/comments-desktop.jpg)

</details>

### 06　Meet the team

A public portfolio groups published projects and translations. Sort works by update, publication date or title. Drafts and reading history stay private.

<details><summary>Screenshot</summary>

![Meet the team](docs/media/platform/fan1360.jpg)

</details>

### 07　Make it yours

Choose a banner, avatar, pen name and featured project. Add a short introduction, biography, website and support link. Preview the profile before sharing it.

<details><summary>Screenshot</summary>

![Make it yours](docs/media/platform/custom1360.jpg)

</details>

### 08　Publish from the studio

Create a project, upload a cover and write a short blurb for discovery. Edit the full description and chapters visually or in HTML. Preview, save a draft, schedule publication and manage collaborators. XI Editorial flags missing material.

<details><summary>Screenshot</summary>

![Publish from the studio](docs/media/platform/desk51360.jpg)

</details>

| Platform | Studio | Reader | PT-BR |
|---|---|---|---|
|![home-mobile](docs/media/platform/home-mobile.jpg)|![desk5390](docs/media/platform/desk5390.jpg)|![reader-mobile](docs/media/platform/reader-mobile.jpg)|![ranking-mobile-pt](docs/media/platform/ranking-mobile-pt.jpg)|

## Installation

1. Back up the database and uploads. Test on a staging copy with WordPress 6.4+ and PHP 8.0+.
2. Extract the platform kit once. In Appearance → Themes → Add New → Upload Theme, install the inner xin-v2 ZIP and activate XI Community Library.
3. Upload plugins separately. On a fresh site activate XIN Setup for pages and permalinks. Add XI Shelves for reading lists and XI Editorial for checks under Tools.
4. Optional demo with PHP GD enabled. Activate XI Demo Content and run the importer under Tools. Open the catalog, read a chapter and check the studio with an editor account.

- [xin-v2-3.1.0-beta.7.zip](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xin-v2-3.1.0-beta.7.zip)
- [xin-setup-3.0.1.zip](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xin-setup-3.0.1.zip)
- [xi-shelves-1.0.0.zip](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xi-shelves-1.0.0.zip)
- [xi-editorial-1.0.0.zip](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xi-editorial-1.0.0.zip)
- [xi-demo-content-3.1.0.zip](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xi-demo-content-3.1.0.zip)

## Our journey

- **0.0.1**　Full-screen reader and front-end studio
- **0.0.8–9**　Accounts and moderation moved to the site
- **0.1–0.8**　EPUB, FB2, co-authors, glossary, imports, PT-BR and comics
- **0.9**　Paper-inspired typography and a simpler home page
- **2.0**　XIN-V2 joins XIN-Com with shared data, Setup and Turbo
- **3.0–3.0.4**　XIN-V2 becomes the main theme. Carousel, rankings, demo covers and member profiles
- **3.1 β7**　Advanced catalog, book details, studio, portfolios, XI Shelves and XI Editorial

## FAQ

<details><summary>Which ZIP goes into WordPress?</summary>

Only xin-v2 goes into Themes. The platform kit contains five ZIP files and a guide. Install each plugin separately.

</details>

<details><summary>Can I upgrade from XIN-Com?</summary>

Both themes use _xin_* metadata. Back up first, switch on staging and check menus, chapter links and custom templates. Skip the demo on a live site.

</details>

<details><summary>Why does a chapter return 404?</summary>

Save Settings → Permalinks again. Check XIN Setup and server rewrite rules. Confirm that the chapter is published and linked to its book.

</details>

<details><summary>How do I switch demo languages?</summary>

Select RU, EN or PT-BR. XI Demo Content 3.1 includes 15 books, 65 chapters and five blog posts. English and Brazilian Portuguese use shorter literary adaptations. Keep the plugin active. Original submissions and reader comments stay in their own language. Vary the page cache by xv_lang.

</details>

<details><summary>Where is the visual editor?</summary>

Open the full description or chapter in Studio. Enable visual editing in your WordPress account. The short blurb is plain text.

</details>

<details><summary>What if I disable XI Shelves?</summary>

The shelf controls disappear. The assignments stay in user metadata. Reactivate to restore the controls.

</details>

<details><summary>How do I report a bug?</summary>

Open a GitHub issue with WordPress and PHP versions, language, screen width and reproduction steps. Remove account data from screenshots.

</details>

[Changelog](CHANGELOG.md) · [GitHub Issues](https://github.com/rurumiru/wordpress-novel-themes/issues) · [GPL](LICENSE)

<details><summary>Illustrated archive</summary>

### The road: from the first beta to version 3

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

### Front end

- **No build step.** No npm, no bundler, no CSS framework. Styles are built on the theme's own token system. Scripts are plain JavaScript split into modules (interface, reader, discussions, glossary, notifications) and loaded at the end of the page.
- **Not a single request to another domain.** Fonts ship with the theme — Manrope for the interface plus three more families, Cyrillic and Latin only. Icons are inline SVG.
- **Reader.** One chapter per page with a fixed bar: previous and next chapter, contents, history, comments. Text size, column width, paper and theme are remembered.
- **Discussions of its own.** `comment_form()` and `wp_list_comments()` are not used, because they bring foreign markup and a page reload. Replies, reactions and role badges — reader, editor, author.
- **Light and dark schemes** and an RU / EN / PT switch. The language choice lives in a cookie, so links are shared as usual.
- **Phones.** A menu drawer and bottom navigation; the layout is checked at 320, 390 and 768 px. The carousel works with arrows, dots, the keyboard and plain scrolling, and respects `prefers-reduced-motion`. <kbd>/</kbd> opens search.
- **Web Push** for new chapters through a service worker.

### Back end

- **Data model.** Post types `novel` and `chapter`, taxonomies for genres, tags and statuses, and `_xin_*` meta. The meta is shared by XIN-V2 and XIN-Com, so you can switch themes without migrating data.
- **Chapter order** is an index stored in the title's meta and rebuilt automatically when a chapter appears, changes number or status, or is deleted. The contents of a 4,000-chapter title cost six queries, the same as a title with four.
- **Views** accumulate in the object cache and reach the database as one `UPDATE` per batch. The increment happens in the database itself, so two visitors in the same second count as two.
- **Card lists** warm meta, terms and covers in one pass: a 24-card catalog page takes 9 queries instead of 91.
- **Chapter access** is decided in one place and understands both locks, early access until a date and a WooCommerce purchase. The chapter page, the contents, the feed and the export all answer the same way.
- **EPUB and FB2** are built on the fly and streamed. No ready-made files are stored, so none go stale after a chapter edit. A book contains only what that reader can already open.
- **Ratings.** A repeat vote replaces the previous one, and imported totals are preserved. Out-of-range, fractional and anonymous votes are rejected.

| Plugin | What it does |
|---|---|
| **XIN Setup 3** | After theme activation or an import, creates pages and menus, enables pretty permalinks, checks routes and recounts counters in batches of 100 titles. Running it again creates no duplicates. |
| **XIN Turbo** | A full-page cache for guests: a title page is served in 0.015 s instead of 0.41 s, and a repeat visit with an ETag gets a 304 with zero bytes. Signed-in users never get cached pages. |
| **XIN-V2 Kit** | Keeps the post types and meta outside the theme, watches the counters and repairs mismatches. |
| **XI Novel Import** | Chapter import from .docx, .txt, .md, .html, ZIP and Google Docs links, with a scheduled release queue. |
| **XI From Fictioneer** | Moves a site from the Fictioneer theme in batches, with a log and rollback. |
| **XI Novel Manager** | Bulk title editing: statuses, genres, owners, covers, CSV. |

### Why everything happens outside the admin

WordPress expects the work to be done in `/wp-admin`. On a reading site that is awkward for almost everyone who works there, so readers, authors and moderators each have their own screen on the site itself. Permissions, data and checks stay with WordPress.

- **Readers.** `wp-login.php` looks like someone else's page, and it appears exactly where a person first trusts the site with an email and a password. So sign-in, sign-up and password recovery live on an ordinary page in the site's own design. The username and password are checked by core (`wp_signon()`, `register_new_user()`); the theme has no cryptography of its own. After eight failed attempts from one address the form closes for 15 minutes. The WordPress toolbar is hidden on front-end pages.
- **Authors and translators.** Someone publishing chapters needs a writing tool, not a CMS. The studio on the site covers titles, chapters, drafts, scheduling, early access, the project team, the glossary and the profile. There is no special role: the standard WordPress Author role is used. Co-authors edit the titles whose team they are on.
- **Moderators.** A moderator needs three things: the comment queue, roles and author applications. There is no reason to send them through the admin tables for that, where they would also see everything else they don't need to see. The panel on the site offers exactly those three. An administrator cannot be promoted or demoted from it, and nobody can change their own role.
- **What stays with WordPress.** Every action on the site passes a nonce check and `current_user_can()`. The data are ordinary posts, meta and the comments table. That is why moderation, anti-spam, importers and backups keep working, and why `/wp-admin` remains available to the administrator for everything else.

</details>
