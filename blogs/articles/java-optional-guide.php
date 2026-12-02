<?php
return [
    'intro' => 'Java Optional represents a value that may be absent, most often as a method return type. Used well, it makes “no result” explicit and encourages callers to handle both cases. This guide covers construction, map and flatMap, fallback methods, common pitfalls, and where Optional usually does not belong.',
    'body_html' => <<<'HTML'
<h2>Represent absence explicitly</h2>
<p>An <code>Optional&lt;T&gt;</code> contains either a non-null value or no value. It is primarily intended as a method return type when “no result” is a normal outcome and returning <code>null</code> would make mistakes easy.</p>
<div class="je-code-example"><pre><code>public Optional&lt;Student&gt; findStudent(long id) {
    Student student = repositoryLookup(id); // may return null
    return Optional.ofNullable(student);
}</code></pre></div>
<p>Use <code>Optional.of(value)</code> when the value must be non-null; it throws <code>NullPointerException</code> if it is null. Use <code>Optional.ofNullable(value)</code> when converting a possibly-null value. Do not set an Optional variable itself to null; use <code>Optional.empty()</code> to represent absence.</p>

<h2>Transform a present value with map</h2>
<p><code>map</code> applies a function only when a value is present and wraps the result. This makes a simple lookup chain readable without repeated null checks:</p>
<div class="je-code-example"><pre><code>Optional&lt;String&gt; email =
    findStudent(42)
        .map(Student::email)
        .map(String::strip)
        .filter(value -&gt; !value.isEmpty());</code></pre></div>
<p>If a mapping function returns null, <code>map</code> produces an empty Optional. Keep transformations short enough that the chain remains easy to understand.</p>

<h2>Use flatMap when the next step is also optional</h2>
<p>If a method already returns an Optional, <code>flatMap</code> avoids creating a nested type such as <code>Optional&lt;Optional&lt;Address&gt;&gt;</code>:</p>
<div class="je-code-example"><pre><code>Optional&lt;Address&gt; address =
    findStudent(42)
        .flatMap(Student::preferredAddress);</code></pre></div>
<p>Use <code>map</code> for a function returning a plain value and <code>flatMap</code> for a function returning another Optional. This is the same distinction used by many container-style APIs.</p>

<h2>Choose the right fallback</h2>
<p><code>orElse</code> takes a value; its argument expression is evaluated before the method call. <code>orElseGet</code> takes a supplier, so the fallback is computed only if the Optional is empty:</p>
<div class="je-code-example"><pre><code>Student student = findStudent(id)
    .orElseGet(() -&gt; createGuestStudent());

String label = findStudent(id)
    .map(Student::name)
    .orElse("Guest");</code></pre></div>
<p>Use <code>orElse</code> for a cheap, already available fallback. Prefer <code>orElseGet</code> when fallback creation is expensive or has side effects you only want on absence. If absence is exceptional, use <code>orElseThrow()</code> or supply an exception factory.</p>

<h2>Handle a value at the boundary</h2>
<p>At a point where you need to perform an action, <code>ifPresent</code> can express work that only applies when a result exists. If both outcomes need explicit handling, an ordinary <code>if</code> or <code>ifPresentOrElse</code> may be clearer.</p>
<p>Avoid calling <code>get()</code> without first establishing presence; it throws <code>NoSuchElementException</code> for an empty Optional. In most code, map/filter/orElse/orElseThrow express the intent more directly. Also, do not compare Optional instances by identity or synchronize on them: the API defines Optional as a value-based class.</p>

<h2>Where Optional usually does not belong</h2>
<ul>
<li><strong>Every field:</strong> the Java API describes Optional primarily for method return values. For object state, a nullable field or an explicit domain model may be clearer.</li>
<li><strong>Every method parameter:</strong> callers can often pass a nullable argument or use overloads without wrapping ordinary input in Optional.</li>
<li><strong>Collections of optional values:</strong> a collection usually represents zero or more values directly. Avoid storing empty Optional entries unless the domain requires that distinction.</li>
<li><strong>Serialization or framework boundaries:</strong> verify the framework's expectations for records, fields, JSON binding, or persistence instead of assuming Optional is supported as a property type.</li>
</ul>
<p>For primitive results, Java provides <code>OptionalInt</code>, <code>OptionalLong</code>, and <code>OptionalDouble</code>. They avoid boxing a primitive value, though they have a smaller API than <code>Optional&lt;T&gt;</code>.</p>

<h2>Practical checklist</h2>
<ol>
<li>Is absence a normal result of this method?</li>
<li>Does the return type make the absence contract clearer than null?</li>
<li>Are you using <code>of</code> only for values guaranteed non-null?</li>
<li>Can <code>map</code>, <code>flatMap</code>, or <code>filter</code> express the transformation without deeply nested chains?</li>
<li>Should the fallback be eager (<code>orElse</code>) or lazy (<code>orElseGet</code>)?</li>
<li>Are you avoiding Optional as a null-like wrapper around fields, parameters, and collection contents without a clear need?</li>
</ol>
<p>Optional does not eliminate all nulls or make code automatically safer. It is a focused return-type tool: use it where absence is meaningful, and handle that absence deliberately at the point where the application must decide what to do.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://docs.oracle.com/en/java/javase/25/docs/api/java.base/java/util/Optional.html">Java SE API: Optional</a></li>
<li><a href="https://dev.java/learn/api/streams/optionals/">Dev.java: using Optionals</a></li>
</ul>
HTML,
];
?>