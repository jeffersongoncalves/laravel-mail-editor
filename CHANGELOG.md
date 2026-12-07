# Changelog

All notable changes to this project will be documented in this file.

## 1.0.2 - 2026-12-07

### Fixed

- Heading block renders the level given as `h2`, `H2` or `2` (was always h1 for string levels).
- Testimonial block reads the `author`/`role` keys from the block defaults (legacy `author_name`/`author_role` still work).
- Button block table attributes no longer render escaped (`&quot;`); `align` stays escaped.
- Link checker extracts the `video-thumb` block's `video_url`.
- Accessibility heading hierarchy check accepts uppercase and integer levels.

Full changelog: https://github.com/jeffersongoncalves/laravel-mail-editor/compare/1.0.1...1.0.2

## 1.0.1 - 2026-10-28

Tests now load the package migrations with jeffersongoncalves/pest-plugin-database-migrations, in the order declared by the service provider, instead of copying the .php.stub files by hand. No runtime changes.

## 1.0.0 - 2026-10-06

First release.

Block-based email templates for Laravel, extracted from [filament-mail-editor](https://github.com/jeffersongoncalves/filament-mail-editor) so the core works without Filament:

- 22 email-safe blocks rendered to table-based, inline-CSS HTML (VML for Outlook, consolidated media queries, dark mode) plus a plain-text version
- Template variables with fallbacks, conditionals and loops
- Review workflow with editing lock, version history, A/B variants, brand kits and themes
- Accessibility, spam score, link and quality checks
- `Mail::template($slug, $variables)` integration, JSON import/export, Artisan commands

```bash
composer require jeffersongoncalves/laravel-mail-editor



```