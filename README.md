# Deffe Project Brief

Create a downloadable Markdown project brief from your own goals, scope and acceptance criteria. No AI calls or uploads.

Related project: [Deffe — build and develop your website project](https://deffe.com/). This is a standalone utility, not a private backend client.

## Install

Download the ZIP from [Releases](https://github.com/oden-wq/deffe-project-brief-wordpress/releases/latest). In WordPress use **Plugins → Add New → Upload Plugin**, upload the ZIP and activate it. Add a Shortcode block containing:

```text
[deffe_project_brief]
```

Optional attribution, off by default:

```text
[deffe_project_brief show_link="yes"]
```

This template uses only what you enter. It does not call AI or invent requirements. Download and review the brief before sharing it; nothing is stored by the plugin.

## Privacy and limits

- No outgoing API calls, third-party scripts, cookies, browser storage or database writes.
- Inputs and results exist only in the current browser page. Reloading resets them. Downloaded files stay on the visitor's device until shared.
- Ordinary WordPress/site logs and other plugins are outside this plugin's control.
- Multiple shortcode instances are independent. JavaScript required; keyboard and narrow layouts supported.
- WordPress 6.5+ and PHP 7.4+. Current release verification is recorded in [docs/verification.md](docs/verification.md).
- A GitHub release does **not** mean the plugin has been accepted into the WordPress.org directory.

## Preview

[Watch the short recorded WordPress demonstration (MP4)](https://github.com/oden-wq/deffe-project-brief-wordpress/releases/download/v1.0.1/demo.mp4). It shows real input changes, calculation and light/dark mode.

![Desktop calculator](docs/desktop-light.png)

![Mobile calculator in dark mode](docs/mobile-dark.png)

## Build

Run `python3 scripts/build.py`. The ZIP contains only the PHP entrypoint, uninstall guard, readme, license and local assets with readable file permissions. Development files and screenshots are excluded.

MIT licensed. No existing private service code is included.
