"""Computed responsive checks on an isolated server; not visual approval."""
import sys
from urllib.parse import urlsplit
from playwright.sync_api import sync_playwright

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080"
assert urlsplit(BASE).hostname in {"127.0.0.1", "localhost"}
PATHS = [
    "/blogs/post?slug=java-nullpointerexception-debugging-guide",
    "/blogs/post?slug=java-full-stack-roadmap-for-beginners-jaipur",
    "/career-guides", "/free-tutorials", "/interview-questions",
]

with sync_playwright() as p:
    browser = p.chromium.launch()
    context = browser.new_context(service_workers="block")
    # Do not contact analytics, CDNs, video embeds or production services.
    context.route("**/*", lambda route: route.continue_()
                  if urlsplit(route.request.url).netloc == urlsplit(BASE).netloc
                  and route.request.method in {"GET", "HEAD"}
                  else route.abort())
    page = context.new_page()
    for width in (360, 768, 1280):
        page.set_viewport_size({"width": width, "height": 900})
        for path in PATHS:
            response = page.goto(BASE + path, wait_until="networkidle")
            assert response.status == 200, (path, response.status)
            assert page.locator("h1").count() == 1
            assert page.locator("h1").is_visible()
            metrics = page.evaluate("""() => ({
                viewport: document.documentElement.clientWidth,
                document: document.documentElement.scrollWidth,
                css: [...document.styleSheets].filter(s => s.href &&
                    new URL(s.href).origin === location.origin).length,
                links: [...document.querySelectorAll('main a[href*="blogs/post"]')]
                    .map(a => a.href),
                code: [...document.querySelectorAll('.je-code-example pre')].map(e => ({
                    width: e.clientWidth, scroll: e.scrollWidth,
                    overflow: getComputedStyle(e).overflowX
                }))
            })""")
            assert metrics["css"] > 0, "Local stylesheets missing"
            assert metrics["document"] <= metrics["viewport"] + 1, (width, path, metrics)
            assert metrics["links"], (path, "No article links rendered")
            for link in metrics["links"]:
                parsed = urlsplit(link)
                assert parsed.netloc == urlsplit(BASE).netloc, link
                assert parsed.path == "/blogs/post" and parsed.query.startswith("slug="), link
            if "nullpointerexception" in path:
                assert metrics["code"], "Missing code examples"
                for code in metrics["code"]:
                    assert code["width"] > 0
                    if code["scroll"] > code["width"]:
                        assert code["overflow"] in {"auto", "scroll"}, code
                hero = page.locator(".je-post-image")
                assert hero.evaluate("e => e.complete && e.naturalWidth > 0"), "Broken hero"
            print(f"PASS browser {width}px {path}", flush=True)
    context.close()
    browser.close()
