"""Computed layout checks against isolated localhost only; no lead submissions."""
from pathlib import Path
from playwright.sync_api import sync_playwright
ROOT = Path(__file__).resolve().parents[1]
with sync_playwright() as p:
    browser = p.chromium.launch()
    page = browser.new_page()
    page.route("**/*", lambda route: route.continue_() if route.request.url.startswith("http://127.0.0.1:8080/") else route.abort())
    page.set_content((ROOT / "docs/gsc-recovery-20261017/examples/box-model.html").read_text())
    widths = page.locator(".sample").evaluate_all("(els) => els.map(el => el.getBoundingClientRect().width)")
    assert widths == [230, 200], widths
    page.set_content((ROOT / "docs/gsc-recovery-20261017/examples/portfolio.html").read_text())
    assert page.locator("#sample-revenue").inner_text() == "200 INR"
    assert page.locator("tbody").first.locator("tr").count() == 3
    rows = page.locator("tbody").first.locator("tr").evaluate_all("(rows) => rows.map(row => Array.from(row.cells).map(cell => cell.textContent.trim()))")
    totals = {}
    for _, product, quantity, price in rows:
        totals[product] = totals.get(product, 0) + int(quantity) * int(price)
    assert totals == {"Notebook": 150, "Pen": 50}, totals
    assert sum(totals.values()) == 200
    for width in [360, 768, 1280]:
        page.set_viewport_size({"width": width, "height": 900})
        assert page.evaluate("document.documentElement.scrollWidth <= window.innerWidth + 1"), ("portfolio example", width)
    for width in [360, 768, 1280]:
        page.set_viewport_size({"width": width, "height": 900})
        for slug in ["c-function-parameters-and-arguments", "css-box-model-margin-border-padding", "reading-and-writing-files-in-c", "github-for-data-analytics-projects", "data-analyst-portfolio-website", "handling-api-data-in-react", "dsa-for-full-stack-developers-is-it-necessary", "debugging-techniques-fixing-code-errors", "how-students-build-logical-thinking-for-coding", "data-analyst-resume-building-guide", "postman-tutorial-api-testing-tools", "local-development-setup-developer-environment", "habits-of-successful-software-developers", "aws-vs-azure-cloud-comparison", "technical-interview-preparation-guide-freshers"]:
            page.goto("http://127.0.0.1:8080/" + slug, wait_until="domcontentloaded")
            assert page.locator("h1").count() == 1
            code_blocks = page.locator(".je-lesson-code")
            code_texts = code_blocks.all_inner_texts()
            assert code_texts and all(text.strip() for text in code_texts), (slug, code_texts)
            assert page.locator("meta[property='og:title']").count() == 1
            assert page.evaluate("document.documentElement.scrollWidth <= window.innerWidth + 1"), (slug, width)
    page.goto("http://127.0.0.1:8080/docs/gsc-recovery-20261017/examples/react-demo.html", wait_until="domcontentloaded")
    page.get_by_text("Sample order", exact=True).wait_for()
    page.get_by_label("Scenario").select_option("empty")
    page.get_by_text("No orders found.", exact=True).wait_for()
    page.get_by_label("Scenario").select_option("http-error")
    page.get_by_role("alert").filter(has_text="HTTP 503").wait_for()
    page.get_by_label("Scenario").select_option("malformed")
    page.get_by_role("alert").filter(has_text="Unexpected data").wait_for()
    page.get_by_label("Scenario").select_option("slow")
    page.get_by_text("Loading orders...", exact=True).wait_for()
    page.get_by_label("Scenario").select_option("empty")
    page.get_by_text("No orders found.", exact=True).wait_for()
    page.wait_for_function("window.demoSlowCompleted >= 1")
    assert page.get_by_text("No orders found.", exact=True).is_visible()
    assert page.get_by_text("Slow order", exact=True).count() == 0
    assert page.evaluate("window.demoAborts > 0")
    browser.close()
print("PASS: CSS widths 230/200px; fifteen resources at 360/768/1280px; React response-state and stale-result cases passed without document overflow")
