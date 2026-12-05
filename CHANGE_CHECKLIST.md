# Checkmate Daily — Change and Release Checklist

Use this alongside [DEVELOPER_HANDOVER.md](DEVELOPER_HANDOVER.md). The aim is to make updates safely without breaking editorial workflows, mobile layouts, SEO URLs or existing content.

## Before editing

- [ ] Confirm the requested change, affected pages and expected outcome.
- [ ] Run `git status --short` and `git diff`; preserve any pending user changes.
- [ ] Work on a separate branch or agreed working copy. Establish a staging WordPress instance with representative content and plugins.
- [ ] Confirm whether the change is a dashboard content/configuration change or a theme code change.
- [ ] For routing, publishing, database, plugin or hosting changes, obtain the owner's approval and confirm backups and rollback arrangements.

## During implementation

- [ ] Locate the responsible template/helper using the file map in the handover guide.
- [ ] Reuse shared `cd_` functions and CSS tokens; use WordPress APIs and escape output appropriately.
- [ ] Avoid introducing hardcoded production URLs or credentials. Keep changes narrow.
- [ ] If changing frontend assets, update `CD_VERSION` where appropriate for cache busting.
- [ ] Document any new configuration, page/template assignment or dependency.

## Local automated checks

From the theme root, run these commands with PHP and Node.js installed:

```powershell
Get-ChildItem -Recurse -Filter *.php | ForEach-Object { php -l $_.FullName; if ($LASTEXITCODE -ne 0) { throw "PHP syntax check failed" } }
php tests/seo-registry.test.php
node --test tests/seo-editor-guard.test.cjs
git diff --check
```

The tests are targeted regression tests rather than full WordPress integration tests. During preparation of this guide, the nine Node test cases passed. PHP was not installed on the workstation's PATH, so a PHP run remains to be completed in a suitable environment.

## Staging smoke tests

- [ ] Homepage: ticker, featured stories, category sections, images and load-more behavior.
- [ ] Header/footer: logo, menus, mobile menu, search, theme toggle, footer links, contact and both legal pages.
- [ ] Articles: featured image, text, links, related content, article sharing and readable layout.
- [ ] Archives: category, state, country, pagination, filters, empty states and new terms.
- [ ] Media: video archive, player, Shorts separation, live broadcasts and daily puzzle with and without external API availability.
- [ ] Editor: create/update a post, assign new/existing location terms, set/remove featured image, edit Yoast fields, save and reopen; verify persisted values. If available, repeat with the production post-duplication workflow.
- [ ] Contact: validation, success/error messages and delivery to the intended staging recipient.
- [ ] SEO: titles, descriptions, canonical URLs, schema, relevant Open Graph images, internal links and HTTP status codes. Verify no duplicate Yoast/theme metadata.
- [ ] Mobile, tablet and desktop: navigation, readable content, no horizontal overflow. Check light/dark mode and keyboard navigation.
- [ ] Check PHP error logs and browser console; verify normal visitor and logged-in editor behavior.

## Release and rollback

1. Review the full diff and describe the change, test results and remaining limitations. Do not include unrelated files, private configuration or backups in commits.
2. Back up the deployed theme and, if the release changes persistent data, capture the relevant database/media backup. Record the previous known-good revision.
3. Commit and submit for review using the repository's agreed workflow. Confirm the actual hosting deployment mechanism with the owner; it is not defined in this repository. Deploy only after approval.
4. Purge relevant site/CDN caches if configured. Save permalinks only if rewrite rules changed. Recheck the affected URLs on production and monitor logs.
5. If a release breaks the site, restore the last known-good theme release using the hosting workflow. Restore database data only where necessary and with approval, since this can overwrite new editorial content.

## Handoff note template

```text
Change:
Reason:
Files changed:
WordPress settings/content changes:
Tests performed and results:
Known limitations:
Deployment status:
Rollback revision or instructions:
```
