import os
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
SIZES = {"desktop": (1440, 900), "tablet": (768, 1024), "mobile": (390, 844), "small": (320, 720)}


def verify(page, label, route, size):
    errors = []
    page.on("pageerror", lambda error: errors.append(str(error)))
    response = page.goto(BASE + route, wait_until="load")
    assert response and response.ok, f"{label}: HTTP {response.status if response else 'no response'}"
    page.evaluate("document.fonts.ready")
    assert page.locator("link[rel=stylesheet][href*=approved-v3]").count() == 1, f"{label}: cinematic stylesheet not loaded"
    assert page.locator("main h1").count() == 1, f"{label}: missing or duplicate main heading"
    assert page.locator("main h1").is_visible(), f"{label}: hidden heading"
    assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"), f"{label}: horizontal overflow"
    if label == "home":
        art = page.locator(".v3-home-art")
        portrait = page.locator(".v3-home-portrait")
        assert art.evaluate("(el) => getComputedStyle(el).opacity") == "1"
        assert art.locator("img").evaluate("(el) => getComputedStyle(el).filter") == "none"
        assert portrait.evaluate("(el) => getComputedStyle(el).opacity") == "1"
        assert portrait.evaluate("(el) => Number(getComputedStyle(el).zIndex) > Number(getComputedStyle(el.closest('.hero--connected'), '::before').zIndex)")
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
    if label == "home" and size != "desktop":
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
        browser.close()


if __name__ == "__main__":
    main()
