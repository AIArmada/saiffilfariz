"""Mobile-first quality gate. Uses touch-enabled browser contexts, not just resized desktop windows."""
import json

from playwright.sync_api import expect, sync_playwright
from browser_visual import BASE, OUTPUT, ROUTES

PHONES = ((320, 568), (375, 667), (390, 844), (430, 932), (844, 390))
PRIMARY = ("home", "story", "creations", "speaking", "ideas", "work")
TARGETS = ".site-header--v3 .burger, .site-header--v3 .header-cta, .hero__actions .btn, .creation-filters button, .filters a.chip, .project-experience__controls button, .form-rows input, .form-rows select, .form-rows textarea, .enquiry-actions button, .v3-journey__index a"


def visit(page, label, width, height):
    response = page.goto(BASE + ROUTES[label], wait_until="load")
    assert response and response.ok
    page.evaluate("document.fonts.ready")
    assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"), f"{label}/{width}: horizontal overflow"
    assert page.locator("main h1").is_visible()
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
    assert page.evaluate("!document.body.hasAttribute('data-header-revealed')")
    assert page.evaluate("innerWidth") == width
    surface = page.locator("main > .v3-page > section:first-child, main > .reading-page, main > .creation-story > section:first-child")
    assert surface.count() == 1, f"{label}: missing initial page surface"
    assert abs(surface.bounding_box()["y"]) <= 1, f"{label}: gap above initial page surface"
    bad = page.locator(TARGETS).evaluate_all("""els => els.filter(e => e.getClientRects().length && getComputedStyle(e).visibility === 'visible').map(e => ({name: e.textContent.trim().slice(0,50) || e.getAttribute('wire:model'), h: e.getBoundingClientRect().height, w: e.getBoundingClientRect().width})).filter(e => e.h < 43.5 || e.w < 23.5)""")
    assert not bad, f"{label}/{width}: undersized touch controls {bad}"
    assert page.locator(".site-header--v3 .header-cta").is_visible()
    assert page.locator(".site-header--v3 .burger").is_visible()
    assert page.locator(".burger__label").is_visible()
    if width <= 430:
        small_inputs = page.locator(".form-rows input, .form-rows select, .form-rows textarea").evaluate_all("els => els.filter(e => parseFloat(getComputedStyle(e).fontSize) < 16).length")
        assert small_inputs == 0, f"{label}/{width}: inputs trigger iOS zoom"
    if label == "creations":
        assert page.locator(".v3-work-hero-proof img").evaluate("(img) => img.complete && img.naturalWidth > 0")
        action = page.locator(".creations-opening__note .btn").bounding_box()
        proof = page.locator(".v3-work-hero-proof").bounding_box()
        assert action and proof
        if width <= 720:
            assert action["y"] + action["height"] <= proof["y"] + 1, "project preview displaces primary action on mobile"
        else:
            assert proof["x"] >= action["x"] + action["width"] - 1, "landscape project preview overlaps primary action"
    if label.startswith("pillar-"):
        assert page.locator(".phero .v3-discipline-media img").evaluate("(img) => img.complete && img.naturalWidth > 0")
    if label == "home":
        primary = page.locator(".hero__primary").bounding_box()
        secondary = page.locator(".hero__secondary").bounding_box()
        copy = page.locator(".hero__copy").bounding_box()
        photo = page.locator(".v3-home-portrait").bounding_box()
        header = page.locator(".site-header--v3").bounding_box()
        assert copy and photo and header and primary and secondary
        expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
        assert header["y"] + header["height"] <= 1, f"{width}: hidden header occupies screen"
        assert abs(photo["y"] - header["height"] - 16) <= 2, f"{width}: portrait lacks header clearance"
        assert page.locator(".v3-home-art").bounding_box()["y"] <= 1, "artwork must extend to top"
        assert page.evaluate("!document.body.hasAttribute('data-header-revealed')")
        assert photo["y"] + photo["height"] <= copy["y"] + 1, f"{width}: portrait must precede hero copy without overlap"
        assert photo["height"] >= 180, f"{width}: portrait too small"
        assert page.locator(".v3-home-portrait img").evaluate("(img) => img.complete && img.naturalWidth > 0"), "portrait failed to load"
        assert page.locator(".v3-home-art img").evaluate("(img) => img.complete && img.naturalWidth > 0"), "hero artwork failed to load"
        if width <= 430:
            assert page.locator(".hero__copy h1").bounding_box()["y"] < height, f"{width}: headline not visible in first screen"
            # Larger phones retain first-screen actions; the smallest phones can scroll naturally.
            allowance = (112 if width < 360 else 32 if width < 390 else 0) + header["height"] + 16
            assert max(primary["y"] + primary["height"], secondary["y"] + secondary["height"]) <= height + allowance, f"{width}: actions too far below first screen"
    if width == 390 and label in PRIMARY:
        page.screenshot(path=str(OUTPUT / f"phone-{label}.png"), animations="disabled")
    heading_y = page.locator("main h1").bounding_box()["y"]
    page.evaluate("window.scrollTo({top: 8, behavior: 'instant'})")
    expect(page.locator("body")).to_have_attribute("data-header-revealed", "true")
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
    if label == "home":
        shown_header = page.locator(".site-header--v3").bounding_box()
        shown_photo = page.locator(".v3-home-portrait").bounding_box()
        assert shown_photo["y"] >= shown_header["y"] + shown_header["height"] + 6, "first scroll covers portrait"
    page.evaluate("window.scrollTo({top: 0, behavior: 'instant'})")
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
    assert abs(page.locator("main h1").bounding_box()["y"] - heading_y) <= 1, "header reveal shifts heading"
    if label == "home":
        assert abs(page.locator(".v3-home-portrait").bounding_box()["y"] - photo["y"]) <= 1, "header reveal shifts hero layout"
        shown_header = page.locator(".site-header--v3").bounding_box()
        assert photo["y"] >= shown_header["y"] + shown_header["height"] + 14, "header overlaps portrait at top"


def interactions(page):
    page.goto(BASE + "/")
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
    page.locator(".header-home").focus()
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
    expect(page.locator("body")).to_have_attribute("data-header-revealed", "true")
    page.reload()
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
    page.evaluate("window.scrollTo({top: 650, behavior: 'instant'})")
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
    y = page.evaluate("scrollY")
    burger = page.locator("[data-burger]")
    burger.tap()
    expect(burger).to_have_attribute("aria-expanded", "true")
    expect(page.locator("#mobile-nav")).to_be_visible()
    assert page.locator("main").get_attribute("inert") is not None
    assert page.locator(".mobile-nav__link").count() == 6
    assert page.locator(".mobile-nav__link").first.bounding_box()["height"] >= 44
    page.locator("#mobile-nav a").last.focus()
    page.keyboard.press("Tab")
    expect(burger).to_be_focused()
    page.keyboard.press("Escape")
    expect(burger).to_be_focused()
    expect(page.locator("#mobile-nav")).not_to_be_visible()
    assert abs(page.evaluate("scrollY") - y) <= 2
    burger.tap()
    page.locator('#mobile-nav a[href$="/ideas"]').first.tap()
    expect(page).to_have_url(BASE + "/ideas")
    page.goto(BASE + "/work#enquire")
    form = page.locator('form[wire\\:submit="submit"]')
    expect(form).to_be_visible()
    form.locator("button[type=submit]").tap()
    expect(form.locator('[aria-invalid="true"]').first).to_be_visible()
    form.locator('input[autocomplete=name]').fill("Mobile QA")
    form.locator('input[type=email]').fill("mobile-qa@example.test")
    form.locator("textarea").fill("This is an isolated browser test of the mobile enquiry form.")
    form.locator("button[type=submit]").tap()
    expect(page.get_by_text("Thanks, your message is in.")).to_be_visible(timeout=15000)


def main():
    OUTPUT.mkdir(parents=True, exist_ok=True)
    count = 0
    with sync_playwright() as playwright:
        for engine in (playwright.chromium, playwright.webkit):
            browser = engine.launch()
            for width, height in PHONES:
                context = browser.new_context(viewport={"width": width, "height": height}, is_mobile=True, has_touch=True, device_scale_factor=2, reduced_motion="reduce")
                page = context.new_page()
                for label in ROUTES if engine.name == "chromium" else PRIMARY:
                    visit(page, label, width, height)
                    count += 1
                if width == 390:
                    interactions(page)
                context.close()
            context = browser.new_context(viewport={"width": 390, "height": 844}, is_mobile=True, has_touch=True, java_script_enabled=False)
            page = context.new_page()
            page.goto(BASE + "/")
            expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
            page.locator(".mobile-fallback summary").tap()
            page.locator('.mobile-fallback a[href$="/story"]').tap()
            expect(page).to_have_url(BASE + "/story")
            expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
            context.close()
            browser.close()
    (OUTPUT / "mobile-first.json").write_text(json.dumps({"touch_route_checks": count, "viewports": PHONES, "engines": ["chromium", "webkit"], "menu_and_form": "passed", "no_js_navigation": "passed"}, indent=2))
    print(f"PASS mobile-first: {count} touch route checks, menu, form and no-JS navigation", flush=True)


if __name__ == "__main__":
    main()
