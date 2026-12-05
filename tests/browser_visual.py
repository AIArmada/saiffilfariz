import os
import re
from pathlib import Path

from playwright.sync_api import expect, sync_playwright

BASE = os.environ.get("APP_URL", "http://127.0.0.1:8123").rstrip("/")
OUTPUT = Path("storage/app/visual-qa")
ROUTES = {
    "home": "/",
    "story": "/story",
    "build": "/build",
    "creations": "/creations",
    "project": "/creations/nusavue",
    "speaking": "/speaking",
    "speaking-service": "/work/speaking",
    "talk": "/talks/matrade-celik-ai-2026-08",
    "series": "/talks/series/talk-with-ceo",
    "ideas": "/ideas",
    "article": "/ideas/how-to-start-with-ai",
    "programmes": "/programmes",
    "consulting": "/consulting",
    "work": "/work",
    **{f"pillar-{slug}": f"/pillars/{slug}" for slug in (
        "code", "commerce", "influence", "education", "character"
    )},
}
SIZES = {"small": (320, 720), "mobile": (390, 844), "tablet": (768, 1024), "desktop": (1440, 900)}


def scroll_and_settle(page, top):
    page.evaluate("""async top => {
        window.scrollTo({top, behavior: 'instant'});
        await new Promise(resolve => requestAnimationFrame(() => requestAnimationFrame(resolve)));
    }""", top)


def verify_header_reveal(page):
    header = page.locator(".site-header--v3")
    expect(header).to_have_css("opacity", "0")
    for offset in (8, 100):
        scroll_and_settle(page, offset)
        expect(header).to_have_css("opacity", "0")
        assert page.evaluate("!document.body.hasAttribute('data-header-revealed')"), "header revealed during a small scroll"

    portrait = page.locator(".v3-home-portrait")
    if portrait.count() and portrait.evaluate("(el) => getComputedStyle(el).position === 'relative'"):
        bottom = portrait.evaluate("(el) => el.getBoundingClientRect().bottom + scrollY")
        scroll_and_settle(page, int(bottom) - 8)
        expect(header).to_have_css("opacity", "0")
        assert page.evaluate("!document.body.hasAttribute('data-header-revealed')"), "header revealed before portrait cleared the viewport"
        scroll_and_settle(page, int(bottom) + 2)
        expect(page.locator("body")).to_have_attribute("data-header-revealed", "true")
        assert portrait.bounding_box()["y"] + portrait.bounding_box()["height"] <= 1, "header covers the portrait during reveal"
    else:
        threshold = page.evaluate("Math.ceil(Math.min(240, Math.max(120, innerHeight * 0.25)))")
        scroll_and_settle(page, threshold - 1)
        expect(header).to_have_css("opacity", "0")
        assert page.evaluate("!document.body.hasAttribute('data-header-revealed')")
        scroll_and_settle(page, threshold + 1)

    expect(page.locator("body")).to_have_attribute("data-header-revealed", "true")
    expect(header).to_have_css("opacity", "1")
    scroll_and_settle(page, 8)
    expect(header).to_have_css("opacity", "1")
    scroll_and_settle(page, 0)
    expect(header).to_have_css("opacity", "0")
    assert page.evaluate("!document.body.hasAttribute('data-header-revealed')"), "header must reset at the top"


def verify(page, label, route, size):
    errors = []
    page.on("pageerror", lambda error: errors.append(str(error)))
    response = page.goto(BASE + route, wait_until="load")
    assert response and response.ok, f"{label}: HTTP {response.status if response else 'no response'}"
    page.evaluate("document.fonts.ready")
    assert page.locator("link[rel=stylesheet][href*=approved-v3]").count() == 1, f"{label}: cinematic stylesheet not loaded"
    assert page.locator("main h1").count() == 1, f"{label}: missing or duplicate main heading"
    assert page.locator("main h1").is_visible(), f"{label}: hidden heading"
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
    assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"), f"{label}: horizontal overflow"
    surface = page.locator("main > .v3-page > section:first-child, main > .reading-page, main > .creation-story > section:first-child")
    assert surface.count() == 1, f"{label}: missing initial page surface"
    assert abs(surface.bounding_box()["y"]) <= 1, f"{label}: gap above initial page surface"
    if label == "creations":
        expect(page.locator(".v3-work-hero-proof img")).to_be_visible()
        assert page.locator(".v3-work-hero-proof img").evaluate("(img) => img.complete && img.naturalWidth > 0")
    if label.startswith("pillar-"):
        slug = label.removeprefix("pillar-")
        expect(page.locator(".v3-page--topic")).to_have_attribute("data-topic", slug)
        expect(page.locator(".phero .v3-discipline-media img")).to_have_attribute("src", re.compile(f"/topic-{slug}\\.svg$"))
        assert page.locator(".phero .v3-discipline-media img").evaluate("(img) => img.complete && img.naturalWidth > 0")
    if label == "series":
        expect(page.locator(".v3-series-hero__poster img")).to_have_attribute("src", re.compile("/assets/img/series/talk-with-ceo/"))
        assert page.locator(".v3-series-hero__poster img").evaluate("(img) => img.complete && img.naturalWidth > 0")
    if label == "home":
        art = page.locator(".v3-home-art")
        portrait = page.locator(".v3-home-portrait")
        assert art.evaluate("(el) => getComputedStyle(el).opacity") == "1"
        assert art.locator("img").evaluate("(el) => getComputedStyle(el).filter") == "none"
        assert portrait.evaluate("(el) => getComputedStyle(el).opacity") == "1"
        assert portrait.evaluate("(el) => Number(getComputedStyle(el).zIndex) > Number(getComputedStyle(el.closest('.hero--connected'), '::before').zIndex)")
        copy = page.locator(".hero__copy").bounding_box()
        photo = portrait.bounding_box()
        assert copy and photo
        if size in ("mobile", "small"):
            assert photo["y"] + photo["height"] <= copy["y"] + 1, "mobile hero portrait must precede text"
        if size == "desktop":
            assert photo["x"] > copy["x"], "desktop hero must retain its right-hand portrait"
            assert portrait.evaluate("(el) => getComputedStyle(el).position") == "absolute"
    if size in ("mobile", "small") and label in ("speaking", "work", "consulting", "programmes"):
        copy = page.locator(".phero__copy").bounding_box()
        photo = page.locator(".phero__media--portrait").bounding_box()
        assert copy and photo and photo["y"] >= copy["y"] + copy["height"] - 1, f"{label}: portrait overlaps hero copy"
    visual_assets = page.evaluate("""() => [...document.querySelectorAll('.phero, .v3-work-hero-art, .build-opening')].flatMap(el => [...getComputedStyle(el).backgroundImage.matchAll(/url\\(["']?([^"')]+)["']?\\)/g)].map(m => m[1]))""")
    for url in visual_assets:
        asset_response = page.request.get(url)
        assert asset_response.ok, f"{label}: background failed to load {url}"
        if "/images/identity/hero-" in url:
            assert page.locator('link[rel="preload"][as="image"]').evaluate_all("(els, url) => els.some(el => el.href === url)", url), f"{label}: hero artwork not preloaded"
    if size in ("desktop", "mobile"):
        page.evaluate("""async () => {
            const images = [...document.images].filter(img => img.getClientRects().length && img.getAttribute('src'));
            images.forEach(img => img.loading = 'eager');
            await Promise.allSettled(images.map(img => img.decode()));
        }""")
        broken = page.evaluate("""() => [...document.images]
            .filter(img => img.getClientRects().length && img.getAttribute('src') && (!img.complete || !img.naturalWidth))
            .map(img => img.currentSrc || img.src)""")
        assert not broken, f"{label}: broken images {broken}"
        page.screenshot(path=str(OUTPUT / f"{label}-{size}.png"), full_page=True, animations="disabled")
        if label in ("home", "story", "creations", "speaking", "ideas", "work"):
            page.screenshot(path=str(OUTPUT / f"{label}-{size}-hero.png"), animations="disabled")
    verify_header_reveal(page)
    if label in ("home", "story"):
        section = "journey" if label == "home" else "documentary"
        assert page.locator("[data-journey-chapter]").count() == (5 if label == "home" else 6)
        link = page.locator(f"#{section} .v3-journey__index a").nth(2)
        link.click()
        expect(link).to_have_attribute("aria-current", "location")
        if size in ("desktop", "mobile"):
            page.screenshot(path=str(OUTPUT / f"{section}-{size}.png"), animations="disabled")
        scroll_and_settle(page, 0)
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
    if label == "home" and size != "desktop":
        scroll_and_settle(page, 650)
        expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
        button = page.locator("[data-burger]")
        button.click()
        expect(button).to_have_attribute("aria-expanded", "true")
        expect(page.locator("body")).to_have_attribute("data-menu", "open")
        expect(page.locator("#mobile-nav")).to_be_visible()
        assert page.locator("main").get_attribute("inert") is not None
        page.keyboard.press("Escape")
        expect(button).to_have_attribute("aria-expanded", "false")
        expect(page.locator("#mobile-nav")).not_to_be_visible()
    assert not errors, f"{label}: browser errors {errors}"


def verify_interactions(browser):
    context = browser.new_context(viewport={"width": 1440, "height": 900}, reduced_motion="no-preference")
    page = context.new_page()
    assert page.goto(BASE + "/").ok
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
    expect(page.locator(".site-header--v3")).to_have_css("transition-duration", "0.65s, 0.65s")
    verify_header_reveal(page)
    verify_header_reveal(page)
    page.keyboard.press("Tab")
    page.keyboard.press("Tab")
    expect(page.locator(".header-home")).to_be_focused()
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
    page.locator("main").focus()
    expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
    assert page.locator("[data-journey-chapter]").count() == 5
    if page.evaluate("CSS.supports('animation-timeline: view()')"):
        assert page.locator(".v3-journey__photo img").first.evaluate("(img) => getComputedStyle(img).animationName") == "v3-documentary-arrival"
    assert page.goto(BASE + "/creations").ok
    page.locator('[data-creation-filter="music"]').click()
    assert page.locator("#konsert-kita").is_visible()
    assert not page.locator(".creation-web").first.is_visible()
    page.locator('[data-creation-filter="web"]').click()
    assert page.locator(".creation-web").first.is_visible()
    assert page.goto(BASE + "/creations/nusavue").ok
    buttons = page.locator("[data-experience-step]")
    expect(buttons.first).to_have_accessible_name('Choose a section')
    buttons.first.click()
    expect(page.locator('[data-experience-status]')).to_contain_text('Choose a section')
    expect(buttons.first).to_have_attribute("aria-pressed", "true")
    page.locator('[data-experience-panel="0"] [data-experience-zoom]').click()
    expect(page.locator("[data-experience-dialog]")).to_be_visible()
    page.keyboard.press("Escape")
    expect(page.locator("[data-experience-dialog]")).not_to_be_visible()
    context.close()

    context = browser.new_context(viewport={"width": 390, "height": 844}, java_script_enabled=False)
    page = context.new_page()
    assert page.goto(BASE + "/").ok
    assert page.locator("[data-journey-chapter]").count() == 5
    for chapter in page.locator("[data-journey-chapter]").all():
        assert chapter.is_visible()
    assert page.goto(BASE + "/creations").ok
    for project in page.locator(".creation-web").all():
        assert project.is_visible()
    context.close()
    print("PASS progressive enhancement, motion and project interactions", flush=True)


def main():
    OUTPUT.mkdir(parents=True, exist_ok=True)
    with sync_playwright() as playwright:
        browser = playwright.chromium.launch()
        for size, (width, height) in SIZES.items():
            context = browser.new_context(viewport={"width": width, "height": height}, reduced_motion="reduce")
            for label, route in ROUTES.items():
                page = context.new_page()
                try:
                    verify(page, label, route, size)
                    print(f"PASS {size}: {route}", flush=True)
                finally:
                    page.close()
            context.close()
        verify_interactions(browser)
        browser.close()


if __name__ == "__main__":
    main()
