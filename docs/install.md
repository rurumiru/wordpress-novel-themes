# XI Platform 1.0.0 · Installation

[English](install.md) · [Русский](install.ru.md) · [Português (Brasil)](install.pt-BR.md)

[**↓ xi-platform.zip**](https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/xi-platform.zip)　·　[Release notes](https://github.com/rurumiru/wordpress-novel-themes/releases/tag/xi-platform-v1.0.0)　·　[SHA-256](https://github.com/rurumiru/wordpress-novel-themes/releases/download/xi-platform-v1.0.0/SHA256SUMS.txt)　·　[Live demo](https://wp.xi.community/?lang=en)

**One upload.** XI Platform 1.0.0 bundles the XI Community Library theme (`xin-v2` 3.1.0-beta.7) and four modules. WordPress keeps the theme and plugin separately active.

> Choose the xi-platform.zip release asset. GitHub’s automatically generated Source code archives contain the repository and cannot be installed as a plugin.

## Before installing

Use WordPress 6.4+ with PHP 8.0+ and mbstring. Enable PHP GD for demo artwork and ZIP for EPUB exports. Allow uploads larger than 6 MB. The packaged CSS and fonts work without a Node.js server.

Save a copy of the database, uploads, plugins and active theme. Try the upgrade on staging first. Use an administrator account on a single WordPress site. The bundled installer requires permission to install and switch themes and write to the themes directory.

## Start with a new site

1. Back up your site. Upload xi-platform.zip directly under Plugins → Add Plugin → Upload Plugin and activate XI Platform.
2. Open XI Platform and install the included theme if prompted. An existing xin-v2 folder is preserved. Choose **Install and activate theme**. The theme will appear under Appearance → Themes as **XI Community Library**.
3. On a new site, go to Site checks → Set up pages and menus. Optionally import the demo library with PHP GD enabled. Setup changes the homepage, navigation, permalinks and discussion settings. Under **Site checks** verify the links to the sign-in page, library, rankings, studio and dashboard.
4. Use **Import demo library** once on an empty test site for 15 novels and 65 chapters. The option appears while the demo module is enabled and no marked demo titles exist. Keep that module enabled for localized demo stories.

[![WordPress dashboard](media/xi-platform/admin.jpg)](media/xi-platform/admin.jpg)

## Upgrade an existing library

Compare the installed theme with the bundled version. XI Platform leaves an existing `xin-v2` directory untouched. If your theme is older, review customizations and update the [theme ZIP](https://github.com/rurumiru/wordpress-novel-themes/releases/download/v3.1.0-beta.7/xin-v2-3.1.0-beta.7.zip) separately in Appearance → Themes before continuing.

1. Back up your site. Upload xi-platform.zip directly under Plugins → Add Plugin → Upload Plugin and activate XI Platform.
2. With the four older plugins or any subset active, use Modules → Use bundled modules. Check the library before archiving old copies. Skip setup and demo import on an existing catalog.
3. The migration turns off standalone copies and loads their bundled equivalents. Only active copies appear in the confirmation. Compare title and chapter counts, open a saved chapter and check shelves before moving old folders outside the public directory. Keep only the bundled modules active.

| Inside the plugin | Earlier releases |
| --- | --- |
| XI Shelves | `xi-shelves` |
| XI Editorial | `xi-editorial` |
| XI Demo Content | `xi-demo-content` |
| XIN Setup | `xin-setup` |

To roll back, deactivate XI Platform first, then restore the previous plugin folders and active set. Revert the theme separately if needed. If you ran setup or imported content, restore the corresponding backup to undo those changes.

## Check your first chapter

As an author, open `/cabinet/`, create a draft title, add a chapter and save it. Reopen the chapter, change one paragraph and look for the previous text in **Text history**. This depends on WordPress revisions. The browser copy is temporary and tied to the same tab. Save a draft for use on another device.

As a reader, open a published chapter, add the book to a shelf and return to `/library/`. Check the profile under `/cabinet/?view=profile`. Administrators can use `/manage/` or **XI Platform** in wp-admin.

| Chapter editor | Reader profile |
| --- | --- |
| [![Chapter editor](media/xi-platform/editor.jpg)](media/xi-platform/editor.jpg) | [![Reader profile](media/xi-platform/reader-profile.jpg)](media/xi-platform/reader-profile.jpg) |

## Troubleshooting

**404 on a chapter** · Confirm its status and parent novel, then refresh Settings → Permalinks. On Apache, check rewrite support and .htaccess. With Nginx verify the fallback inside the site’s location block.

```nginx
try_files $uri $uri/ /index.php?$args;
```

**Wrong language or stale content** · Clear the page cache. Exclude authenticated traffic and account pages. Vary guest responses by `xv_lang` and preserve `?lang=ru|en|pt`. User submissions keep their original language.

**Scheduled or paid releases** · Check the site time zone and WP-Cron. A chapter price and currency label alone do not process payments. Configure your payment integration separately.

---

[← XI Platform](../README.md)　·　[Release checks](xi-platform-checks.md)　·　[Build from source](../tools/constellation/README.md#xi-platform)　·　[GitHub Issues](https://github.com/rurumiru/wordpress-novel-themes/issues)
