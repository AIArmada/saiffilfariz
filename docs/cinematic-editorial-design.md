# Cinematic editorial design

The selected foundation is PR #1. Preserve the approved original navy/gold palette, hero landscape and authentic portrait. The hero scrim sits behind the portrait, and artwork is displayed without a saturation filter or reduced opacity.

## Design decisions

- Identity: original SF monogram and a coordinated set of five SVG discipline plates. The plates are conceptual graphics, not photographic evidence. Their geometric motifs carry through the ideas index and typographic article covers.
- Home: real portrait, five dated chapters, disciplines, documentary business proof, music and software, collaboration, personal context, recognition and writing. The recognition letter appears once, not again as a duplicated testimonial.
- Story: the real 1989 archive photograph anchors the opening. The chronology shares its factual dates with the home journey. Later photographs and software screenshots are explicitly marked as later examples.
- Work: real project screenshots, a browser-frame exhibition layout, existing Nusavue interactive case study. Filters and project navigation remain.
- Speaking and collaboration: unframed authentic portraits with separate stage and architectural line art.
- Ideas: editorial illustration, discipline graphics and dated article covers. No fabricated portrait or unverified claim.
- Navigation, footer and enquiry forms use consistent marks, keyboard focus and form feedback.
- Motion is progressive enhancement; content and links work without JS. Respect reduced motion and avoid scroll hijacking.

## Verification

CI runs Laravel tests, a production build, 19 route instances at four Chromium viewport widths, representative Firefox/WebKit checks, motion and project interactions, no-JavaScript fallbacks, axe WCAG checks at desktop/mobile widths and Lighthouse lab reports for six main pages. Keep screenshots and JSON reports as artifacts. Local lab results are not production real-user Core Web Vitals or a complete accessibility certification. No production deployment is performed by this PR.

## Visual universe refresh

The homepage retains its original portrait and cinematic artwork; the mobile header clearance from PR #7 is preserved. Story uses an archival warm-toned composition; creations uses a technical studio with a real project preview; speaking and workshops use a stage-light composition; contact uses architectural arches; build, consulting and programmes have differentiated systems, strategy and learning environments. All are original lightweight vector artwork, not fabricated documentary photography. Five pillar illustrations have distinct blue, bronze, violet, emerald and amber palettes and motifs, reused in editorial article covers. The series page includes an authentic archive poster. Individual talk and project detail photography remains documentary; article layouts remain light and readable. Mobile gets larger speaking portraits and natural document flow. No new raster assets or dependencies are required. CI tests loaded artwork and real previews and preserves the existing mobile/accessibility suite.

Rendered review of the first green visual refresh found a dark reserved-header band, an unnecessarily tall Creations hero, a hidden software background and mobile LCP regressions. The revision transfers header clearance into each page's own surface, puts Creations copy and actions before its archived preview on phones and beside it on desktop, removes the opaque build pseudo-layer, preloads each route's lightweight SVG background, and sizes transparent portraits for their actual contained width. Browser regression checks verify full-bleed surfaces, preload discovery and action ordering. Production performance remains unmeasured; compare mobile Lighthouse lab results after the next run.
