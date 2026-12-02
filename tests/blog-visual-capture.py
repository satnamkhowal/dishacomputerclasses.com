"""Capture bounded visual-review evidence from the isolated combined branch."""
from pathlib import Path
import sys
from urllib.parse import urlsplit
from playwright.sync_api import sync_playwright

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080"
OUT = Path(sys.argv[2] if len(sys.argv) > 2 else "visual-qa")
assert urlsplit(BASE).hostname in {"127.0.0.1", "localhost"}
OUT.mkdir(parents=True, exist_ok=True)

with sync_playwright() as p:
    browser = p.chromium.launch()
    context = browser.new_context(service_workers="block")
    context.route("**/*", lambda route: route.continue_()
                  if urlsplit(route.request.url).netloc == urlsplit(BASE).netloc
                  and route.request.method in {"GET", "HEAD"} else route.abort())
    page = context.new_page()
    for width in (360, 1280):
        page.set_viewport_size({"width": width, "height": 900})
        response = page.goto(BASE + "/blogs/post?slug=java-nullpointerexception-debugging-guide", wait_until="networkidle")
        assert response.status == 200
        page.screenshot(path=OUT / f"npe-{width}-top.png")
        heading = page.get_by_role("heading", name="Worked debugging lab: make the null contract executable")
        assert heading.count() == 1
        heading.scroll_into_view_if_needed()
        page.wait_for_timeout(100)
        box = heading.bounding_box()
        assert box
        top = max(0, box["y"] - 20)
        document_height = page.evaluate("document.documentElement.scrollHeight")
        page.screenshot(path=OUT / f"npe-{width}-lab.png", clip={
            "x": 0, "y": top, "width": width,
            "height": min(1800, document_height - top)
        })
        print(f"CAPTURED visual evidence {width}px", flush=True)
    context.close()
    browser.close()
