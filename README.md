# The Accessible Stitch

A WordPress site for needlework crafters who are blind or have low vision — tactile
techniques, adaptive tools, audio-first tutorials, and a community where no crafter
is left behind. *Crafting accessibility into every stitch.*

Built by [Allison Clark](mailto:allieclarkdev@gmail.com) as part of a 16-week
full-stack learning plan (Phase 1: WordPress), with accessibility engineering as
the throughline: I test everything I build with the screen readers I use every day.

## Site structure

- **Home:** static front page with the site's mission
- **About:** who I am and why I built this
- **Guides:** step-by-step guides for blind and low-vision crafters

## Accessibility testing

Audited against WCAG 2.2 AA in July 2026:

- Manual testing with JAWS and NVDA passed on all six pages
- pa11y reported zero issues, and Lighthouse scored accessibility 100
- Fixed one defect found by ear: the header navigation landmark had no accessible name

Read the [case study (PDF)](case-study/Accessible_Stitch_Case_Study.pdf) or the [changelog](CHANGELOG.md).

## Tech notes

- WordPress with a child theme of Twenty Twenty-Four, in `wp-content/themes/the-accessible-stitch`, running on [LocalWP](https://localwp.com/)
- The `nimblepress` theme folder is a third-party theme by Codebard, not my work
- Page content and menus live in the database, not in this repo
- WordPress core, `wp-config.php`, uploads and plugins are not tracked
