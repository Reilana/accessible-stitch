# The Accessible Stitch

A WordPress site for needlework crafters who are blind or have low vision — tactile
techniques, adaptive tools, audio-first tutorials, and a community where no crafter
is left behind. *Crafting accessibility into every stitch.*

Built by [Allison Clark](mailto:allieclarkdev@gmail.com) as part of a 16-week
full-stack learning plan (Phase 1: WordPress), with accessibility engineering as
the throughline: I test everything I build with the screen readers I use every day.

## Site structure

- **Home** — static front page with the site's mission
- **About** — who I am and why I built this
- **Guides** — upcoming step-by-step tutorials for low/no-vision crafting
- Navigation: Home · About · Guides (all four nav landmarks carry accessible names)

## Accessibility work so far

Audited against WCAG 2.2 AA (July 2026):

- **Contrast (1.4.3):** all text passes AA on the dark theme — body text ~15:1
- **Headings (1.3.1):** one H1 per page, no skipped levels
- **Landmarks & skip link (2.4.1):** header/nav/main/footer, "Skip to content" works
- **Keyboard focus (2.4.7):** visible 2px high-contrast outline via `:focus-visible`
- **Links (1.4.1):** underlined and descriptive — no "click here"
- **Fixed:** the header navigation landmark had no accessible name while the three
  footer navs did. Added `"ariaLabel":"Main"` to the `core/navigation` block so
  screen reader users get "Main navigation" instead of an anonymous region.

Next: manual NVDA + JAWS testing pass, and a full case study write-up.

## Tech notes

- WordPress (block theme: Twenty Twenty-Four) running on [LocalWP](https://localwp.com/)
- Page content, menus, and template-part edits for block themes live in the
  **database**, not theme files — this repo versions the theme code; content
  exports can be added under `wp-content/exports/`
- WordPress core, `wp-config.php` (secrets), uploads, and plugins are intentionally
  untracked (see `.gitignore`)
