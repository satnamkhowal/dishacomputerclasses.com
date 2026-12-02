"""Isolated PHP-render, download and responsive checks for the stacked NPE lab."""
import json
from pathlib import Path
import subprocess
import sys
import tempfile
from urllib.parse import urljoin, urlsplit
from playwright.sync_api import sync_playwright

BASE = sys.argv[1] if len(sys.argv) > 1 else "http://127.0.0.1:8080"
assert urlsplit(BASE).hostname in {"127.0.0.1", "localhost"}
SLUGS = ["java-nullpointerexception-debugging-guide", "java-full-stack-roadmap-for-beginners-jaipur"]

with sync_playwright() as p:
    browser = p.chromium.launch()
    context = browser.new_context(service_workers="block")
    context.route("**/*", lambda route: route.continue_()
                  if urlsplit(route.request.url).netloc == urlsplit(BASE).netloc
                  and route.request.method in {"GET", "HEAD"} else route.abort())
    page = context.new_page()

    def local_get(url):
        for _ in range(6):
            assert urlsplit(url).netloc == urlsplit(BASE).netloc, url
            response = context.request.get(url, max_redirects=0)
            if response.status not in {301, 302, 303, 307, 308}:
                assert response.status == 200, (url, response.status)
                return response
            url = urljoin(url, response.headers["location"])
        raise AssertionError("Redirect loop")

    for width in (360, 768, 1280):
        page.set_viewport_size({"width": width, "height": 900})
        for slug in SLUGS:
            response = page.goto(BASE + "/blogs/post?slug=" + slug, wait_until="networkidle")
            assert response.status == 200
            assert page.locator("h1").count() == 1 and page.locator("h1").is_visible()
            assert page.evaluate("document.documentElement.scrollWidth <= document.documentElement.clientWidth + 1")
            body = page.locator("body").inner_text()
            assert not any(x in body for x in ("Fatal error:", "Warning:", "Parse error:"))
            schemas = [json.loads(t) for t in page.locator('script[type="application/ld+json"]').all_text_contents()]
            schema = next(s for s in schemas if s.get("@type") == "BlogPosting")
            # CSS text-transform uppercases inner_text; inspect semantic date text.
            meta = page.locator(".je-blog-article > .je-blog-meta").text_content()
            if slug == SLUGS[0]:
                assert schema["datePublished"] == "2026-09-24"
                assert schema["dateModified"] == "2026-10-18"
                assert "Updated Oct 18, 2026" in meta, repr(meta)
                assert "java.util.Locale.ROOT" in body
                assert "All null-contract checks passed." in body
                blocks = page.locator(".je-code-example pre")
                assert blocks.count() >= 18
                assert blocks.evaluate_all("els => els.every(e => e.clientWidth > 0 && (e.scrollWidth <= e.clientWidth || ['auto','scroll'].includes(getComputedStyle(e).overflowX)))")
                links = page.locator('.je-blog-article a[href="resources/java/NullPointerDebuggingLab.java"]')
                assert links.count() == 1
                download_url = links.evaluate("e => e.href")
                assert urlsplit(download_url).path == "/resources/java/NullPointerDebuggingLab.java"
                if width == 360:
                    downloaded = local_get(download_url).body()
                    assert downloaded == Path("resources/java/NullPointerDebuggingLab.java").read_bytes()
                    with tempfile.TemporaryDirectory(prefix="je-npe-qa-") as directory:
                        source = Path(directory) / "NullPointerDebuggingLab.java"
                        source.write_bytes(downloaded)
                        for flags in ([], ["-Duser.language=tr", "-Duser.country=TR"]):
                            result = subprocess.run(["java", *flags, str(source)], capture_output=True, text=True, check=True, timeout=30)
                            assert "All null-contract checks passed." in result.stdout
                            print("PASS downloaded Java source", flags, flush=True)
                    for target in ("core-java-course-jaipur.php", "spring-boot-course-jaipur.php", "java-full-stack-course-jaipur.php", "enquiry.php"):
                        anchor = page.locator('.je-blog-article a[href="' + target + '"]').first
                        assert anchor.count() == 1
                        local_get(anchor.evaluate("e => e.href"))
                        print("PASS local course/enquiry GET", target, flush=True)
            else:
                assert schema["dateModified"] == schema["datePublished"]
                assert "Updated" not in meta
            print(f"PASS NPE render/browser {width}px {slug}", flush=True)
    context.close()
    browser.close()
