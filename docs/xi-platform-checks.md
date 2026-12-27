# XI Platform 1.0.0 · Release checks

[English](install.md) · [Русский](install.ru.md) · [Português (Brasil)](install.pt-BR.md) · [Build](../tools/constellation/README.md#xi-platform)

The plugin version is **1.0.0**. Its bundled theme is **XI Community Library 3.1.0-beta.7**. The versions are independent.

## Package

- The ZIP has a single `xi-platform/` root with 186 files, including 94 PHP files. PHP syntax and ZIP integrity were checked. The package includes compiled CSS, the four modules, theme files, a license and an operator guide.
- To compare a download against the release checksum, place `xi-platform.zip` and `SHA256SUMS.txt` together. On Linux run `sha256sum -c SHA256SUMS.txt`. In PowerShell, compare `(Get-FileHash .\xi-platform.zip -Algorithm SHA256).Hash` with the first column in the checksum file.
- The [release page](https://github.com/rurumiru/wordpress-novel-themes/releases/tag/xi-platform-v1.0.0) distinguishes the installable ZIP from GitHub source snapshots.

## Results

| Environment | Procedure | Observed result |
| --- | --- | --- |
| Local WordPress 7.0.4, PHP 8.3, SQLite | Activate the extracted plugin, use the bundled theme and invoke setup from the plugin handlers | Dashboard available, studio and administration routes created |
| Clean local database | Import the demo and inspect the chapter relationships and timestamps | 15 published novels, 65 published chapters and 13 populated genres. No orphaned chapters or future dates |
| Local module controls | Turn editorial checks off and back on. Load four standalone copies, then invoke the migration | Four module cards, one active XI plugin, catalog counts unchanged |
| Live demo, temporary author | Create a book and two chapter drafts, edit a glossary, import and download TXT, recover a browser copy and load an earlier revision | Saved text and revision available after reopening the draft |
| Live demo, temporary reader | Update the avatar and profile, navigate shelves, reopen the reading history in a fresh session and submit account settings | Progress persisted. Mismatched passwords were rejected and the unchanged account form saved |
| Live demo, dashboard | Check both management surfaces, save module selections, render editorial review under administrator permissions | The four modules load from XI Platform. The editorial list covers all 15 published titles |
| Chrome | Check responsive navigation and editor widths at 320, 390, 768, 1024 and 1440 pixels. Switch editor colors and exit focus mode | No horizontal overflow in the tested controls. The text survived the theme switch |

Screenshots use temporary test accounts and drafts. They were removed from the demo after verification. The deployed plugin files were compared against the packaged files.

## Coverage limits

No payment was processed. No test chapter was released publicly. Scheduled publication at the actual due time, outgoing email delivery, a real password change, multisite installation and every supported PHP/WordPress combination were outside this test run.
