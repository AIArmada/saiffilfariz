import json
import os
import subprocess
from pathlib import Path

from playwright.sync_api import expect, sync_playwright
from browser_visual import BASE, OUTPUT, ROUTES

PRIMARY = ("home", "story", "creations", "speaking", "ideas", "work")
VIEWPORTS = {"mobile": (390, 844), "desktop": (1440, 900)}
AXE_TAGS = ["wcag2a", "wcag2aa", "wcag21a", "wcag21aa", "wcag22aa"]


def audit_accessibility(browser):
    report = {}
    for size, (width, height) in VIEWPORTS.items():
        context = browser.new_context(viewport={"width": width, "height": height}, reduced_motion="reduce")
        for label, route in ROUTES.items():
            page = context.new_page()
            response = page.goto(BASE + route, wait_until="load")
            assert response and response.ok, f"{size}/{label}: page failed"
            page.evaluate("document.fonts.ready")
            page.add_script_tag(path=os.environ["AXE_PATH"])
            result = page.evaluate("(tags) => axe.run(document, {runOnly: {type: 'tag', values: tags}})", AXE_TAGS)
            violations = [
                {
                    "id": violation["id"],
                    "impact": violation["impact"],
                    "help": violation["help"],
                    "nodes": [{"target": n["target"], "failure": n.get("failureSummary", "")} for n in violation["nodes"]],
                }
                for violation in result["violations"]
            ]
            report[f"{size}/{label}"] = violations
            print(f"AXE {size}/{label}: {len(violations)} rules", flush=True)
            for violation in violations:
                for node in violation["nodes"]:
                    print(f"  {violation['id']} {node['target']}: {node['failure']}", flush=True)
            page.close()
        context.close()
    (OUTPUT / "accessibility.json").write_text(json.dumps(report, indent=2))
    return report


def audit_engines(playwright):
    checks = 0
    for engine in (playwright.firefox, playwright.webkit):
        browser = engine.launch()
        for size, (width, height) in VIEWPORTS.items():
            context = browser.new_context(viewport={"width": width, "height": height}, reduced_motion="reduce")
            for label in PRIMARY:
                page = context.new_page()
                response = page.goto(BASE + ROUTES[label], wait_until="load")
                assert response and response.ok
                assert page.locator("main h1").count() == 1
                assert page.locator("main h1").is_visible()
                expect(page.locator(".site-header--v3")).to_have_css("opacity", "0")
                page.evaluate("window.scrollTo({top: 8, behavior: 'instant'})")
                expect(page.locator(".site-header--v3")).to_have_css("opacity", "1")
                assert page.evaluate("document.documentElement.scrollWidth <= innerWidth + 1"), f"{engine.name}/{size}/{label}: overflow"
                if label == "home":
                    assert page.locator("[data-journey-chapter]").count() == 5
                checks += 1
                page.close()
            context.close()
        browser.close()
    print(f"PASS {checks} Firefox and WebKit primary-page checks", flush=True)


def audit_lighthouse(chrome_path):
    summary = {}
    env = {**os.environ, "CHROME_PATH": chrome_path}
    for label in PRIMARY:
        for size in VIEWPORTS:
            path = OUTPUT / f"lighthouse-{label}-{size}.json"
            command = [
                os.environ["LIGHTHOUSE_BIN"], BASE + ROUTES[label],
                "--quiet", "--chrome-flags=--headless --no-sandbox",
                "--only-categories=performance,accessibility,best-practices,seo",
                "--output=json", f"--output-path={path}",
                "--max-wait-for-load=45000",
            ]
            if size == "desktop":
                command.append("--preset=desktop")
            subprocess.run(command, env=env, check=True, timeout=100)
            data = json.loads(path.read_text())
            assert not data.get("runtimeError"), data.get("runtimeError")
            summary[f"{label}/{size}"] = {
                "scores": {key: round(value["score"] * 100) if value["score"] is not None else None for key, value in data["categories"].items()},
                "labMetrics": {key: data["audits"][key].get("numericValue") for key in ("largest-contentful-paint", "cumulative-layout-shift", "total-blocking-time", "first-contentful-paint")},
            }
            print(f"LIGHTHOUSE {label}/{size}: {summary[f'{label}/{size}']}", flush=True)
    (OUTPUT / "lighthouse-summary.json").write_text(json.dumps(summary, indent=2))


def main():
    OUTPUT.mkdir(parents=True, exist_ok=True)
    with sync_playwright() as playwright:
        browser = playwright.chromium.launch()
        violations = audit_accessibility(browser)
        browser.close()
        audit_engines(playwright)
        audit_lighthouse(playwright.chromium.executable_path)
    # Do not treat automatic checks as full WCAG certification.
    count = sum(len(rules) for rules in violations.values())
    print(f"ACCESSIBILITY: {count} route/viewport rule violations across {len(violations)} audits", flush=True)
    assert count == 0, "Inspect accessibility.json for remaining WCAG findings."


if __name__ == "__main__":
    main()
