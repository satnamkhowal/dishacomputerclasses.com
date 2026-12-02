<?php
return [
    'intro' => 'The Web Storage API offers simple browser-side key/value storage, but localStorage and sessionStorage have different lifetimes and trade-offs. Learn when to use each, how to parse safely, handle unavailable storage, and avoid storing sensitive data.',
    'body_html' => <<<'HTML'
<p>Browser storage can preserve a draft, remember a display preference, or keep filters during a visit. <code>localStorage</code> and <code>sessionStorage</code> look similar in code, but their lifetimes differ. Both store strings, are scoped by origin, and perform synchronous reads and writes, so they suit small values rather than large databases.</p>
<h2>Choose storage by lifetime</h2>
<ul><li><code>sessionStorage</code> is scoped to an origin and a browser tab’s page session. It usually survives reloads in that tab and is cleared when that tab’s session ends.</li><li><code>localStorage</code> is scoped to an origin and persists across browser restarts until site data is cleared or the application removes it.</li></ul>
<p>Use session storage for temporary per-tab state, such as a multi-step form draft that should not carry into a later visit. Use local storage for small preferences that should remain, such as a dismissed non-sensitive notice. Neither mechanism is automatically synchronized with the server.</p>
<h2>Use the Storage methods and handle JSON</h2>
<pre><code>const key = "course-filters";

try {
  const raw = localStorage.getItem(key);
  const filters = raw ? JSON.parse(raw) : { level: "all" };

  filters.level = "beginner";
  localStorage.setItem(key, JSON.stringify(filters));
} catch (error) {
  // Storage may be unavailable, full, or contain invalid JSON.
  showDefaultFilters();
}</code></pre>
<p>The API stores strings. Convert objects with <code>JSON.stringify()</code> and parse them with <code>JSON.parse()</code>, but treat stored content as untrusted and handle malformed data. Prefer <code>getItem()</code>, <code>setItem()</code>, <code>removeItem()</code>, and <code>clear()</code> over bracket or property assignment; Storage methods avoid collisions with built-in names and prototype behavior.</p>
<h2>Storage can be unavailable or full</h2>
<p>Access can throw when browser settings or security restrictions block storage. Writes can fail with <code>QuotaExceededError</code> when a limit is reached. Private browsing modes and embedded contexts may behave differently across browsers. Wrap reads and writes in error handling, keep a usable in-memory or server-provided default, and avoid assuming that checking whether <code>window.localStorage</code> exists proves it is writable.</p>
<p>Web Storage is synchronous, so large reads or repeated writes can block the main thread. It also has relatively small limits compared with APIs designed for larger structured data. For substantial offline data, consider IndexedDB; for data that must be available across devices, store it server-side.</p>
<h2>Do not store secrets or authorization tokens casually</h2>
<p>JavaScript running on the same origin can read local and session storage. A cross-site scripting vulnerability can therefore expose data placed there. Avoid storing passwords, session identifiers, access tokens, or sensitive personal information in Web Storage. Choose authentication mechanisms with a deliberate threat model, and protect the application against XSS with output encoding and safe DOM APIs.</p>
<p>Do not treat browser storage as authoritative: users can edit or clear it. Validate important values on the server, and never use a stored role, price, or permission as proof of authorization.</p>
<h2>Coordinate changes across tabs</h2>
<p>The <code>storage</code> event can notify other documents when a storage area changes. For <code>localStorage</code>, this is useful when one tab changes a preference and another should refresh its display. The event is sent to other documents sharing that storage area, not the document that performed the write. <code>sessionStorage</code> is partitioned by tab, so it is not a general cross-tab messaging channel.</p>
<h2>Keep state small and recoverable</h2>
<ul><li>Store only values the UI can safely reconstruct or reset.</li><li>Version structured values if their shape may change between releases.</li><li>Handle missing keys, invalid JSON, blocked storage, and quota errors.</li><li>Debounce frequent writes such as typing to reduce synchronous work.</li><li>Clear only keys your application owns; avoid indiscriminate <code>clear()</code> on shared origin storage.</li></ul>
<p>Pick storage based on the required lifetime, keep values small and non-sensitive, and make the interface work when storage is missing. These habits make browser persistence helpful without making it a hidden dependency or a security boundary.</p>
HTML,
];
