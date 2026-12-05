# Mobile-first quality standard

Mobile is the primary experience; desktop is the expanded composition. Keep the approved palette and genuine photography. Prefer a compact visible navigation, touch-friendly controls, readable single-column layouts and direct access to enquiries. Do not disable pinch zoom or hide content to fit a viewport.

CI runs touch-enabled Chromium and WebKit phone checks before the existing desktop visual suite. The gate covers 320×568 through 430×932 plus landscape, primary actions in the first portrait-phone viewport, visible navigation, 44–48px control targets, 16px form fields, scroll restoration, keyboard focus containment, successful and invalid enquiry submission, and no-JavaScript navigation. The existing cross-browser, accessibility and Lighthouse checks remain. Lighthouse is a lab measurement; production field performance needs separately collected real-user data.

The header uses safe-area insets, no heavy mobile blur, and a visible Contact shortcut. Mobile hero text stays separate from the real portrait; the original background remains visible. Images and typography retain the original identity. Form submission still uses Livewire; email remains available without JavaScript.
