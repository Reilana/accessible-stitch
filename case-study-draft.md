# Case study draft — The Accessible Stitch

Skeleton for the allie.me write-up, built from CHANGELOG.md. Sections marked
[LIKE THIS] need your words or a decision. Everything else is a working draft
in your voice that you can keep, cut, or rewrite.

---

## Title options

- Auditing My Own Website: What the Tools Caught and What My Ears Caught
- Five Audits, One Real Bug: Testing The Accessible Stitch
- [YOUR TITLE]

## Opening

I built The Accessible Stitch, a WordPress site about crochet and needlework
for people who are blind or have low vision. Then I audited it the way I
would audit a client site: automated tools first, then a manual pass with
JAWS and NVDA. I use both screen readers every day, so the manual pass was
done by an actual daily user, which is the part most audits are missing.

The short version: the automated tools passed everything. The one defect
that mattered was caught by ear.

[ONE OR TWO SENTENCES ON WHY YOU BUILT THIS SITE IN PARTICULAR.]

## The site

A small WordPress site built on the Twenty Twenty-Four block theme, running
on LocalWP: a home page, an About page, and a Guides section with three
guides written for blind and low-vision crafters. Everything is structured
to work with a screen reader. Real headings, real lists, descriptive link
text, and no information that only lives inside a picture.

[OPTIONAL: A SENTENCE ON THE CONTENT ITSELF, LIKE THE SLIP KNOT GUIDE BEING
A FULLY TACTILE METHOD.]

## The automated audit

I ran the site through four kinds of automated checking:

- A code-level audit: contrast math on every visible text element, heading
  structure, landmarks, alt text, focus visibility, link quality
- WAVE
- Lighthouse (run locally, since PageSpeed Insights cannot reach a .local
  site that only exists on my machine)
- pa11y 9, against WCAG 2 AA, with both the HTML_CodeSniffer runner and the
  axe runner, on all six pages

Final results: pa11y reported zero issues in all twelve scans. Lighthouse
scored accessibility 100. WAVE came back clean. However, none of those
results came out clean on the first try, and the reasons why are the most
useful part of this write-up.

## Three false alarms, and what they taught me

**WAVE reported 13 errors that were not on my site.** Missing alt text,
missing form labels, 44 broken same-page links. Every one traced back to a
hidden Microsoft Translator widget that a browser extension injects into
every page I visit. It is not in the HTML my server sends. Visitors never
get it. WAVE scans the rendered DOM, so it audited my browser along with my
site. The fix for future scans is a private window or disabling extensions.

**Lighthouse reported a contrast failure that contradicted its own
screenshot.** It said my text was #111111 on a #000000 background, a ratio
of 1.11 to 1. The site actually serves dark text on a near-white background
at about 17.6 to 1. The cause was my own setup: I run Windows High Contrast,
and forced colors leaked into the headless Chrome that Lighthouse launched,
confusing the contrast checker. Re-running with forced colors disabled gave
a clean 100. Until that day I did not know my site served a light theme,
because my OS repaints every page dark for me.

**PageSpeed Insights returned nothing useful,** because it runs on Google's
servers and my site only resolves on my own machine. Local sites need local
Lighthouse.

The lesson from all three: automated tools measure an environment, not just
a site. The auditor's browser, OS settings, and network position are part of
the test whether you plan for them or not. [OPTIONAL: A SENTENCE ON HOW THIS
CONNECTS TO YOUR AT SETUP BEING PART OF YOUR TESTING STRENGTH.]

## The manual pass, and the one real bug

With the tools reporting clean, I did the manual pass: JAWS and NVDA, all
six pages, heading navigation, element walks, links lists, and landmarks.

The first thing I heard on the homepage was the bug. Pressing H announced
"Home, heading level 1." Structurally valid. Every tool passed it. However,
"Home" tells you nothing when you land on a page. It names the page's slot
in the menu, not what the site is. My nav link should say Home; my H1 should
say what this place is.

Before changing anything, we checked what the rename would touch. The
document title was already fine, since WordPress uses the site name and
tagline for a static front page. The nav menu stores its own labels, so
renaming the page could not break it. The fix was a one-field change: the
page title became "Crochet and Needlework for Blind and Low Vision
Crafters." The H1 now introduces the site, and the nav still says Home.

All automated tools passed that heading. My ears failed it. That sentence
is the reason manual testing by real assistive technology users belongs in
every audit.

## The keyboard detour

Worth including because this is what real AT testing looks like. Partway
through the JAWS pass, chorded commands stopped working while quick keys
kept working. Insert plus T answered as plain T, which proved the Insert
key on my keyboard never reaches JAWS at all. With Num Lock off, numpad 0
worked as the JAWS key, and everything came back. I also hit a transient
state where the links list reported no links on every page including one
that had just passed, which resolved after re-establishing focus. Because
the failure was identical across all pages, I treated it as tester
environment, not a site defect, the same reasoning as the false alarms
above.

[REWRITE THIS SECTION IN YOUR OWN WORDS. IT IS YOUR STORY, AND IT READS
BEST TOLD BY THE PERSON WHOSE HANDS WERE ON THE KEYBOARD.]

## Results

| Check | Result |
|---|---|
| pa11y, WCAG 2 AA, both runners, six pages | 0 issues in 12 scans |
| Lighthouse accessibility (neutral environment) | 100 |
| WAVE (extension noise excluded) | Clean |
| Manual JAWS pass, six pages | Passed |
| Manual NVDA pass, six pages | Passed |
| Real defects found | 1, by ear, fixed same day |

## What I learned

- [YOUR TOP TAKEAWAY.]
- A clean automated scan means "nothing a machine can detect," not
  "accessible." Automated checkers catch a third to half of WCAG failures
  at best, and the defect that mattered here was in the other half.
- Control the test environment. Extensions, OS accessibility settings, and
  where the scanner runs from all changed my results before the site did.
- Every fix should leave a trail. The whole project lives in a changelog
  and a Git history, which is where most of this write-up came from.

## What's next

[YOUR PLANS: more guides, publishing the site, the next phase of your
learning plan. Keep it short and concrete.]
