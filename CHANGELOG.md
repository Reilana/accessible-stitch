# The Accessible Stitch — Changelog

A running record of what was done to this site and why. Newest entries at the top.
Kept for the allie.me case study and as a working memory that survives any one
tool. Updated at the end of each work session.

## 2026-07-13 - Child theme created and activated; meta descriptions added

- Created a child theme of Twenty Twenty-Four named The Accessible Stitch
  (wp-content/themes/the-accessible-stitch) and activated it. This closes
  the child-theme item from the Phase 1 plan with a block-theme-appropriate
  approach: the child carries the site's customized header and footer as
  template part files (parts/header.html with the "Main" nav label and the
  pinned menu, parts/footer.html with the minimal footer), which means
  those customizations now live in version control instead of only in the
  database.
- functions.php adds a meta description to the head: a hand-written one for
  the front page, and one generated from the excerpt for other pages.
- Verified after the switch: H1s, nav links and the "Main" label, minimal
  footer, page titles, and content all intact on every page checked.
  Lighthouse after the change: SEO 100 (meta-description audit passes) and
  accessibility still 100.

## 2026-07-13 - Slip knot guide passes; manual audit complete

- The slip knot guide passed, including the listen that mattered most:
  the seven-step tactile method reads as a proper ordered list, so a
  crafter mid-project always knows which step they are on.
- That completes the manual screen reader audit: all six pages passed in
  JAWS and NVDA, tested by a daily screen reader user. One content fix
  came out of the pass (the homepage H1) and two tester-environment
  findings were diagnosed and documented along the way (the keyboard's
  broken Insert key, and a transient empty-buffer state).
- Full audit record for the case study: manual code-level audit, WAVE,
  Lighthouse, pa11y (both runners), and a two-screen-reader manual pass,
  with every false alarm root-caused and every real finding fixed and
  committed. Phase 1 testing is done. What remains for Phase 1 is the
  write-up for allie.me, verifying the named resources in the beginner
  guide, the child theme decision (a meta description could ride along
  with it), and a content export into the repo.

## 2026-07-13 - Shopping guide and beginner resources guide pass

- The shopping guide passed the manual screen reader pass. That page was
  the fullest test on the site: seven H2 sections forming a clean audible
  outline under the H1, six lists announcing their item counts, and all
  three images reading their alt text in the content flow. No findings
  reported.
- The beginner resources guide passed as well.
- Scoreboard: five of six pages complete (Home, About, Guides hub,
  shopping guide, beginner resources). Only the slip knot guide remains,
  with one specific listen: whether the seven-step ordered list announces
  step numbers so a crafter always knows where they are in the sequence.

## 2026-07-13 - Guides hub passes in both JAWS and NVDA

- The Guides hub passed the manual pass in both screen readers. The
  "Guides" H1, flagged earlier as borderline, held up by ear and stays.
  The "Available guides" H2 and the linked list of three guides with
  descriptive link text are doing their job.
- Manual pass scoreboard: Home, About, and the Guides hub complete. Next
  is the shopping guide (seven H2 sections, six lists, three images with
  alt text), then the beginner resources guide, then the slip knot guide
  (listening for whether the ordered list announces step numbers).

## 2026-07-13 - About page passes in both JAWS and NVDA

- JAWS on About: numpad 0 + T spoke the correct page title ("About - The
  Accessible Stitch"), H found the single heading (the H1), and R walked
  the region landmarks. The "About" H1 was left as is: unlike "Home," it
  is a strong convention and held up by ear.
- Switched to NVDA and ran the same pass: About passed there too. Two
  screen readers agreeing is the result that counts.
- Earlier in the session the links list briefly reported "no links" on
  every page including the known-good homepage. It resolved after
  re-establishing focus in the page. Because the failure was identical
  across all pages including one that had just passed, it was diagnosed
  as tester-environment state (virtual cursor or focus), not a site
  defect. Same reasoning pattern as the WAVE and Lighthouse false alarms.

## 2026-07-13 - JAWS links list works, plus a keyboard finding

- The earlier links-list failure was my keyboard, not the site or JAWS.
  Worked it out by elimination: quick keys (D, H, T) worked but chorded
  commands did nothing, and Insert+T answered as plain T ("no tables"),
  which proved the nav-cluster Insert key never reaches JAWS on this
  keyboard. With Num Lock off, numpad 0 works as the JAWS key: numpad 0
  plus T spoke the window title, and numpad 0 plus F7 opened the links
  list. Resolution: use numpad 0 as the JAWS key on this machine. The
  Fn row is also unreliable here (Fn+F7 launches the Snipping Tool), so
  Command Search (Insert+Space, then J) is the fallback for anything
  bound to a function key.
- Links list on the homepage: dialog opened with all links present,
  including Skip to content, and each one was reachable one by one with
  the arrow keys. Link names make sense read out of context. No unlabeled
  or mystery links. Homepage links-list check passes.

## 2026-07-13 - JAWS manual pass: homepage

- Walked the homepage with JAWS using D (next different element). Heard, in
  order: the H1, the three paragraphs, the two in-content links (guides,
  About page), then the footer ending at the WordPress credit link. That
  matches the served content exactly.
- Just as important, what did not come up: no unlabeled elements, no stray
  graphics, no leftover demo links, and none of the hidden translator
  widget content, confirming display:none content stays out of the JAWS
  buffer.
- Still open on this page: a links list check (Insert+F7 did not open the
  list on this machine; need to retry with the laptop layout key or
  Insert+F3) and a regions pass (expecting banner, nav "Main", main,
  contentinfo).

## 2026-07-13 — Manual NVDA pass finds what the tools missed

- First finding from the manual screen reader pass: pressing H on the
  homepage announced "Home, heading level 1." Structurally valid, and every
  automated tool passed it, but "Home" tells a screen reader user nothing
  about where they landed. All automated tools passed the heading; my ears
  failed it. That sentence is the case study.
- Checked the related surfaces before fixing: the document title was already
  fine (WordPress uses site name plus tagline for the static front page, so
  the tab and NVDA page-load announcement were never affected), and the nav
  menu stores its own labels, so renaming the page could not break it.
- Fix: renamed the Home page title to "Crochet and Needlework for Blind and
  Low Vision Crafters." The H1 now introduces the site; the nav still says
  Home; the slug and document title are unchanged. Verified live.
- Still to listen for on the rest of the pass: About (H1 "About" is a strong
  convention, probably fine) and the Guides hub (H1 "Guides" is borderline;
  could become "Crochet Guides" or similar if it sounds thin by ear).

## 2026-07-13 — pa11y: clean sweep

- Ran pa11y 9.0.1 (WCAG 2 AA) against all six pages: Home, About, Guides
  hub, and the three guides. Zero issues on every page with the default
  HTML_CodeSniffer runner, and zero issues again with the axe runner.
  Twelve scans, twelve clean results.
- Scans used a Chrome launch config that disables forced colors, applying
  the lesson from the Lighthouse run, so these results reflect what
  visitors actually receive.
- Automated tooling status across the board: pa11y clean (both runners),
  Lighthouse accessibility 100 in a neutral environment, WAVE clean once
  extension noise is excluded, plus the earlier hand-rolled audit. What
  remains is the part tools cannot do: the manual NVDA and JAWS pass.

## 2026-07-13 — Lighthouse, and the forced-colors discovery

- The PageSpeed Insights link could not have worked: pagespeed.web.dev runs
  from Google servers, which cannot reach a .local site. Local-only sites
  need local Lighthouse (DevTools, or the CLI).
- Ran Lighthouse CLI locally (mobile): Performance 83, Accessibility 95,
  Best Practices 79, SEO 92. The one accessibility failure (color contrast,
  reported as #111111 text on #000000 background) contradicted Lighthouse's
  own screenshot, which led to the real discovery of the day:
- The site as served is Twenty Twenty-Four's LIGHT scheme: #111111 text on
  #f9f9f9 background, contrast about 17.6:1. It has looked dark in every
  screenshot this whole project because Windows High Contrast (forced
  colors) repaints it at the OS level, black background and yellow links.
  Forced colors even leaked into the headless Lighthouse run and confused
  the contrast checker, which measured the author text color against the
  forced background. Re-running with ForcedColors disabled:
  Accessibility 100, contrast passes.
- Case study gold: three environments gave three different answers for the
  same page. My browser (forced colors active), headless with OS leak-through
  (false contrast failure), and a neutral run (clean pass). Automated tools
  measure an environment, not just a site.
- Legitimately actionable from the report: no meta description (SEO). The
  HTTPS warnings and the performance numbers are local-hosting artifacts
  that only matter once the site has a real host.

## 2026-07-13 — First WAVE scan, and a lesson about test environments

- Ran WAVE on the homepage. It reported 13 errors, 49 alerts, and an AIM
  score of 5.8, which looked alarming. Investigation showed every error
  (8 missing alts, 5 missing form labels, 44 broken same-page links, dozens
  of tabindex entries) came from a single hidden container: a Microsoft
  Translator widget that a browser extension injects into every page I
  visit. It is not in the HTML the server sends. Visitors never get it.
- Verified the served HTML directly: zero missing alts, zero unlabeled
  fields, zero broken same-page links, no layout tables. WAVE also found
  0 contrast errors and confirmed the structure (one H1, single labeled
  nav, header/main/footer, working skip link, language set).
- Lesson for the case study: automated tools scan the rendered DOM, so
  browser extensions contaminate results. Re-run scans in a private window
  or with extensions disabled. One item to check on the clean re-run: a
  single Redundant Link alert (adjacent links to the same URL).

## 2026-07-12 — Footer navigation removed

- Replaced the theme's demo footer (three nav columns full of dead
  placeholder links: Team, History, Careers, Terms and Conditions, Contact
  Us, Facebook, Instagram, Twitter/X) with a minimal footer: site logo,
  site title, tagline, and the Designed with WordPress credit.
- Side effect worth remembering: the footer no longer links to the Privacy
  Policy page (still an unpublished draft anyway). If that page ever gets
  published, it needs a link from somewhere.
- Landmark count per page drops from four navs to one, which will read
  cleaner in the screen reader pass.

## 2026-07-12 — About page trimmed

- Removed the career-goal mentions from the About page (accessibility
  engineer path, freeCodeCamp, CPACC), and then also the line inviting bug
  reports about screen reader problems. The page now sticks to who I am as
  a crafter and what the site is for.

## 2026-07-12 — Second voice pass, based on my real writing

- Found a better voice reference: my own answers in Documents/Manual Audit
  Take Home Interview Questions.docx, written entirely in my own words.
- Rewrote all six pages again to match how I actually write: plain statements
  followed by concrete examples, connectors like However and Also, reasoning
  explained step by step, conversational rather than polished. Removed the
  essay-style fragments and aphorisms the first rewrite had introduced.
- All pages verified live afterward, images and alt text intact.

## 2026-07-12 — Full voice rewrite

- Rewrote every page (Home, About, Guides hub, all three guides) in Allison's
  own voice, using her 16-week plan document as the style reference: plain
  declarative sentences, first person, concrete specifics, no exclamation
  points, no pep-talk closings, no "whether you're X or Y" constructions,
  no em-dash chains. Zero exclamation marks remain site-wide.
- Home page rewritten from marketing-speak ("dedicated community and resource
  hub designed to bridge the gap") to plain statements of what the site is
  and who it's for, with links to Guides and About.
- Guide section headings simplified (Yarn, Hooks, Small tools, Magnifiers,
  Lighting, Contrast, Where to shop).
- Photo alt text simplified to purely descriptive phrasing, updated both in
  the page markup and the media library so they stay in sync.

## 2026-07-12 — Two more guides; Guides page becomes a real hub

- Published "Beginner Crochet Resources: Learning by Ear and by Hand"
  (/guides/beginner-crochet-resources-learning-by-ear-and-by-hand/): how to
  vet video tutorials by their narration, audio/podcast options, NLS BARD,
  written patterns vs charts, Ravelry, NFB Krafters Division, hand-under-hand
  learning. NOTE: specific resource mentions (NLS/BARD, Ravelry, NFB Krafters
  Division) should be verified and expanded with personal favorites before
  the site goes public.
- Published "How to Make a Slip Knot by Feel"
  (/guides/how-to-make-a-slip-knot-by-feel/): a 7-step fully tactile method
  with an ordered list, feel-based troubleshooting (wrong-strand test), and
  alternative learning routes. First true how-to on the site.
- Reworked the Guides page into a hub: intro, "Available guides" H2 with a
  linked list of all three guides (descriptive link text plus a one-line
  summary each), and a closing paragraph keeping the About link.
- Both guides created as child pages of Guides via the REST API with clean
  block markup (much more reliable than driving the editor UI).

## 2026-07-12 — Photos added to the shopping guide

- Added three openly-licensed photos (CC0/public domain, sourced from Wikimedia
  Commons, no attribution required) to the crochet supplies guide, each with
  descriptive alt text written after actually viewing the image:
  - Hands crocheting a colorful granny-square blanket (intro)
  - Bright orange yarn ball on pale striped fabric (Yarn section — it
    demonstrates the exact contrast advice the section gives)
  - Hand holding a magnifying glass in use (Magnifiers section)
- Uploaded via the REST API with alt_text set at upload time, inserted as
  image blocks at the relevant sections. Verified alt attributes on the live
  page. Note: media files live in wp-content/uploads, which is intentionally
  not in Git; the media library and database carry them.

## 2026-07-12 — First real guide published

- Published "Shopping for Crochet Supplies with Low or No Vision" as a child
  page of Guides (URL: /guides/shopping-for-crochet-supplies-with-low-or-no-vision/).
  Covers yarn selection (weight, texture, color), tactile hook identification,
  small tools (locking stitch markers, talking tape measures, clicker counters),
  hands-free magnifiers (with the low-power/big-lens advice), daylight task
  lighting and positioning, contrast tricks (lap cloth first), and where to shop.
- Structure kept screen-reader friendly: one H1, seven H2 sections, semantic
  lists, ~800 words, no images yet (add later with alt text).
- Updated the Guides page intro to announce and link the new guide with
  descriptive link text.

## 2026-07-12 — Version control and project policies

- Initialized a local Git repository at the site root (branch: main).
  Tracks wp-content themes, README.md, and this changelog. WordPress core,
  wp-config.php (secrets), uploads, plugins, and logs are excluded.
- Policy set: hidden dot files and folders never leave this PC. Blanket `.*`
  exclusion in .gitignore (only .gitignore itself is tracked, since the rules
  have to travel with the repo). Untracked .htaccess accordingly.
- Policy set: nothing gets pushed or uploaded off this machine without an
  explicit go-ahead. The repo is local-only for now; no GitHub remote yet.
- Read the 16-week plan (Downloads/16-week-full-stack-plan.docx) and mapped
  Phase 1 status against it. Remaining for Phase 1: manual NVDA + JAWS pass,
  case-study write-up, media with alt text, child-theme decision (note:
  Twenty Twenty-Four is a block theme, so "child theme" needs a conscious
  choice), content export into the repo.

## 2026-07-11 — Accessibility audit and fix

- Audited Home, About, and Guides against WCAG 2.2 AA (code-level checks:
  contrast math on every visible text element, heading structure, landmarks,
  alt text, focus visibility via real keyboard testing, link quality).
- Results: contrast passes AA everywhere (~15:1 body text); one H1 per page
  with no skipped levels; header/nav/main/footer landmarks plus a working
  "Skip to content" link; visible 2px focus outline; underlined descriptive
  links; mobile menu button labeled "Open menu"; zoom not disabled.
- Found and fixed: the header navigation landmark had no accessible name
  while the three footer navs were labeled (About, Privacy, Social Media).
  Added "ariaLabel":"Main" to the core/navigation block in the header
  template part (via the site editor's code editor mode). All four nav
  landmarks now announce with names. Renamed the navigation menu to "Main"
  along the way (note: WordPress does NOT use the menu title as aria-label;
  the block attribute is the mechanism).
- Known scanner false positive: when logged in, hidden srcless admin-bar
  images get flagged for missing alt. Scan logged out to avoid the noise.

## 2026-07-11 — Content, front page, navigation, cleanup

- Created and published three pages: Home (welcome and mission), About
  (personal story: accessibility engineering path, daily AT user, why this
  site), and Guides (short intro; first real guides to come; "About page"
  is a descriptive link).
- Set Settings → Reading to a static front page: Home. Deleted an empty
  user-created "Front Page" template that was overriding the homepage with
  a blank page.
- Navigation: the header menu was an auto Page List block showing every
  page. Converted it to an editable menu, removed "Sample Page" and the old
  "The Accessible Stitch" demo page from it, and reordered to
  Home · About · Guides.
- Trashed two leftover pages: "Sample Page" (WordPress demo) and "The
  Accessible Stitch" (old demo front page; recoverable from Trash ~30 days).
- Current pages: Home (front), About, Guides, Privacy Policy (draft).
  Active theme: Twenty Twenty-Four (block theme). Content, menus, and
  template edits live in the database, not theme files.
