<?php
return [
    'intro' => 'IndexedDB stores structured records in a browser asynchronously, making it useful for offline drafts, cached application data, and larger datasets. Learn how object stores, indexes, version upgrades, and short transactions fit together—and how to handle failures and multiple tabs.',
    'body_html' => <<<'HTML'
<p>When a web app needs to keep more than a few small preferences on the device, IndexedDB provides a structured, asynchronous database built into the browser. A notes app, for example, could keep draft records available while the network is down and synchronize them later. IndexedDB is a local persistence layer; it does not sync data to a server or provide a backup by itself.</p>
<p>It is a better fit than <code>localStorage</code> for collections of structured records and larger data such as blobs. Its API is asynchronous, so database work does not have to block the main thread while it completes. It is still worth choosing a simpler tool when the data is small: use Web Storage for a small preference, the Cache API for request and response caching, and IndexedDB when you need keyed records, queries, or indexes.</p>

<h2>Think in databases, object stores, and indexes</h2>
<p>An IndexedDB database has a name and integer version. Inside it, an <code>object store</code> holds records, usually JavaScript objects with a key path such as <code>id</code>. An <code>index</code> provides another lookup path through a record field, such as a date or status. IndexedDB uses structured cloning to store supported values; it does not store arbitrary executable JavaScript objects.</p>
<p>For a simple offline notes feature, a <code>notes</code> store might use <code>id</code> as its primary key and an index on <code>updatedAt</code> to retrieve notes in date order. Decide which lookups the interface needs before adding indexes: every extra index also has to be maintained as records change.</p>

<h2>Create or upgrade the schema deliberately</h2>
<p>Opening a database with a higher version triggers <code>upgradeneeded</code>. Create or adjust object stores and indexes there, inside the browser's version-change transaction. Keep upgrades incremental: check whether a store or index already exists, and add migrations in order as the schema evolves.</p>
<pre><code>function openNotesDatabase() {
  return new Promise((resolve, reject) =&gt; {
    const request = indexedDB.open("notes-app", 1);

    request.onupgradeneeded = (event) =&gt; {
      const db = event.target.result;
      let notes;

      if (!db.objectStoreNames.contains("notes")) {
        notes = db.createObjectStore("notes", { keyPath: "id" });
      } else {
        notes = event.target.transaction.objectStore("notes");
      }

      if (!notes.indexNames.contains("updatedAt")) {
        notes.createIndex("updatedAt", "updatedAt");
      }
    };

    request.onsuccess = () =&gt; {
      const db = request.result;
      db.onversionchange = () =&gt; db.close();
      resolve(db);
    };

    request.onerror = () =&gt; reject(request.error);
    request.onblocked = () =&gt; {
      console.warn("Close or reload another tab to finish the database upgrade.");
    };
  });
}</code></pre>
<p>The example uses database version <code>1</code> for the first schema. When the schema changes, ship a higher version and update the migration logic. If an older tab still has the database open, the upgrade can be blocked. Close the old connection when its <code>versionchange</code> event fires and provide a useful message when the opening request reports <code>blocked</code>; do not silently leave the user waiting.</p>

<h2>Read and write inside short transactions</h2>
<p>Every record read or write occurs in a transaction. Use <code>readonly</code> for queries and <code>readwrite</code> for changes. Scope a transaction to only the stores it needs, enqueue its requests promptly, and observe the transaction's completion or failure. An individual request succeeding is not the same as the transaction committing successfully.</p>
<pre><code>function saveNote(db, note) {
  return new Promise((resolve, reject) =&gt; {
    const tx = db.transaction("notes", "readwrite");
    const request = tx.objectStore("notes").put(note);

    request.onerror = () =&gt; reject(request.error);
    tx.oncomplete = () =&gt; resolve(note);
    tx.onabort = () =&gt; reject(tx.error || new Error("Save was aborted"));
    tx.onerror = () =&gt; reject(tx.error || new Error("Save failed"));
  });
}

function getNote(db, id) {
  return new Promise((resolve, reject) =&gt; {
    const tx = db.transaction("notes", "readonly");
    const request = tx.objectStore("notes").get(id);

    request.onsuccess = () =&gt; resolve(request.result);
    request.onerror = () =&gt; reject(request.error);
  });
}</code></pre>
<p><code>put()</code> inserts or replaces a record with the same key; <code>add()</code> instead fails if that key already exists. A read may return <code>undefined</code> when no record matches. Treat database and request errors as normal outcomes, and show a useful fallback rather than assuming a local write can never fail.</p>

<h2>Keep transaction work synchronous between requests</h2>
<p>IndexedDB requests are asynchronous, but a transaction is intentionally short-lived. Do not start a transaction, wait for unrelated work such as <code>fetch()</code>, and then try to issue a database request: the transaction may already be inactive. Finish network work first, then open a transaction for the database operations. For multi-step request chains, enqueue the next database request from a request event handler or use a well-tested promise wrapper whose transaction semantics are documented.</p>
<p>If several related records must change together, put those writes in one <code>readwrite</code> transaction. The transaction either completes or aborts, which is useful for keeping related local data consistent. Avoid holding a transaction open while waiting on user interaction or other asynchronous APIs.</p>

<h2>Plan for quota, privacy, and offline behavior</h2>
<ul>
<li><strong>Handle storage errors:</strong> browsers set origin storage limits and may evict data under pressure. A local database is not a guaranteed backup; let users export important work or sync it to a server when appropriate.</li>
<li><strong>Keep sensitive data out:</strong> same-origin scripts can access an app's IndexedDB. Do not treat it as a secure vault for passwords, access tokens, or other secrets. Protect against cross-site scripting and minimize stored personal data.</li>
<li><strong>Feature-detect:</strong> check that <code>indexedDB</code> is available and handle open, request, and transaction errors. Keep the interface usable when persistence is unavailable.</li>
<li><strong>Design offline states:</strong> IndexedDB can hold application records, but it does not intercept network requests. Pair it with a service worker and the Cache API when the app also needs offline HTML, scripts, or network responses.</li>
<li><strong>Test upgrades and multiple tabs:</strong> try first install, each schema migration, blocked upgrades, failed writes, and reloads. Close database connections when the app no longer needs them.</li>
</ul>

<h2>A practical decision checklist</h2>
<p>Before adding IndexedDB, list the records, their keys, the queries the UI needs, and the data that must survive a reload. Add indexes only for real query paths. Version schema changes, make transaction scopes small, and make errors visible. Then test realistic data volumes and offline transitions in the browsers your users rely on.</p>
<p>These habits keep client-side storage maintainable: choose a tool that matches the data, keep migrations explicit, and never confuse browser persistence with server synchronization or durable backup.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/IndexedDB_API">MDN: IndexedDB API</a></li>
<li><a href="https://developer.mozilla.org/en-US/docs/Web/API/IndexedDB_API/Using_IndexedDB">MDN: Using IndexedDB</a></li>
<li><a href="/blogs/post?slug=web-storage-api-guide">Web Storage API: localStorage and sessionStorage</a></li>
<li><a href="/blogs/post?slug=javascript-intersection-observer-guide">JavaScript IntersectionObserver guide</a></li>
</ul>
HTML,
];
