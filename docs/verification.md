# Release verification — 2026-11-29

- WordPress 7.1.5; PHP 8.5.3; isolated SQLite test installation.
- Installed exact release ZIP with WP-CLI, activated it, and ran WordPress Plugin Check: no errors or warnings reported. See [check output](plugin-check.txt).
- PHP syntax and JavaScript syntax passed.
- Isolated headless Google Chrome 158.0.8127.37: default and invalid inputs, two independent shortcode instances, default-off and explicit opt-in attribution, exact downloaded output, Enter-key submission, and reset-on-reload passed.
- Desktop light mode (1200px viewport) and mobile dark mode (390px viewport) screenshots inspected: readable labels/results and no horizontal overflow. [Browser evidence](browser-results.json).
- No external HTTP requests were made by these widgets. Download uses a local Blob URL, not an upload.
- No persistent data or options are created. Uninstall handler contains only the WordPress execution guard; no shared data is deleted.
- Browser fallback used because managed OpenClaw browser tool was unavailable in the worker. **Not** reported as managed-browser or cross-browser testing.
- GitHub release is separate from WordPress.org directory review. No directory submission/approval claimed here.

Release ZIP SHA256: `a3c2feafddc524b2975fb82d1154dade16a7bf64cbc7509b542d96905a337aac`.

Markdown output preserves supplied goals and marks unprovided sections “To be decided.” HTML-like project names are displayed as text and escaped in the Markdown export.

Uninstall/deactivation and reinstall of the same ZIP succeeded; Plugin Check was rerun after reinstall and again reported no errors.

Version 1.0.1: rebuilt and reinstalled exact ZIP after changing output to readonly textarea values. Emoji/flag/HTML-like visitor text tested; no WordPress emoji image fetches or other external requests. All functional/browser checks repeated successfully. Result height adapts to viewport changes.

## Recorded demonstration

`docs/demo.mp4` is a 6.79-second recording of the installed v1.0.1 plugin on the isolated WordPress QA page. Playwright recorded actual input/calculate actions and light/dark preference changes. QA header/navigation were hidden for presentation and surrounding page margins cropped; plugin code and result values were not altered. Final H.264/yuv420p MP4 decoded successfully, and encoded frames at2s and5s were visually inspected. No runtime or ZIP changes accompanied this documentation update.
