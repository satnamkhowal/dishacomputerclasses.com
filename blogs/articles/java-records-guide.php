<?php
return [
    'intro' => 'Java records provide compact syntax for classes that primarily carry data. The compiler supplies component fields, accessors, a canonical constructor, equals, hashCode, and toString, while records remain ordinary reference types with specific limits. This guide covers record syntax, validation, shallow immutability, and when a regular class is still a better fit.',
    'body_html' => <<<'HTML'
<h2>What a record declares</h2>
<p>Records became a permanent Java feature in Java 16. A record declaration lists its components in the header; the compiler derives common members from those components:</p>
<div class="je-code-example"><pre><code>public record Student(String name, int year) {}</code></pre></div>
<p>This declares a record class with component fields and accessor methods <code>name()</code> and <code>year()</code>, along with a canonical constructor and value-oriented implementations of <code>equals</code>, <code>hashCode</code>, and <code>toString</code>. Accessors use the component name, not JavaBean-style <code>getName()</code>.</p>

<h2>Validate components in the canonical constructor</h2>
<p>Use a compact canonical constructor when you need to validate or normalize input. Assignments to the record's component fields happen after the compact constructor body completes:</p>
<div class="je-code-example"><pre><code>public record Student(String name, int year) {
    public Student {
        name = name.strip();
        if (name.isEmpty()) {
            throw new IllegalArgumentException("name is required");
        }
        if (year < 1) {
            throw new IllegalArgumentException("year must be positive");
        }
    }
}</code></pre></div>
<p>Callers cannot bypass this constructor by using a different public constructor that omits the validation. If a record declares an additional constructor, it must delegate to the canonical constructor.</p>

<h2>Records are shallowly immutable</h2>
<p>A record is implicitly final, and its component fields are private and final. A record cannot declare additional instance fields or extend an arbitrary class; its direct superclass is <code>java.lang.Record</code>. It can implement interfaces and declare static fields, static methods, and instance methods.</p>
<p>Final component references do not make referenced objects immutable. Consider a record containing a mutable list:</p>
<div class="je-code-example"><pre><code>public record Team(String name, List&lt;String&gt; members) {}</code></pre></div>
<p>The reference cannot be reassigned through the record field, but callers may still mutate the list object. If the record should protect its data, defensively copy mutable inputs and avoid exposing mutable internals. <code>List.copyOf(members)</code> creates an unmodifiable list snapshot for typical collection components; the elements themselves may still be mutable.</p>
<p>Records therefore support a data-centric programming style, but they do not automatically provide deep immutability or thread safety.</p>

<h2>Understand generated equality</h2>
<p>The generated <code>equals</code> and <code>hashCode</code> use the record components. Two records of the same record class compare component values rather than object identity. This is useful for values such as coordinates, date ranges, or API response data.</p>
<p>Be careful when a component is a mutable object: changing its contents can affect equality or hash behavior. Do not mutate data used as a key in a hash-based collection. Arrays also have identity-based equality by default, so a record with an array component may not have the content-based equality some callers expect; use an appropriate immutable value type or explicitly define the intended behavior.</p>

<h2>When to use a record</h2>
<ul>
<li>Use a record for a transparent data carrier whose identity is determined by its components.</li>
<li>Use a regular class when you need a mutable lifecycle, hidden representation, additional instance state, or a class hierarchy.</li>
<li>Use an interface when you need a capability contract that multiple unrelated implementations can provide; records can implement interfaces.</li>
<li>Consider validation and defensive copying where the record crosses a trust or ownership boundary.</li>
</ul>
<p>Records are not a replacement for every POJO or entity. Frameworks may impose requirements on constructors, mutability, proxying, or naming conventions, so check the relevant framework's supported model before using records for persistence entities or binding objects.</p>

<h2>A record can implement behavior too</h2>
<p>Although records are concise data carriers, they can define methods that use their components:</p>
<div class="je-code-example"><pre><code>public record Point(int x, int y) {
    public double distanceFromOrigin() {
        return Math.hypot(x, y);
    }
}</code></pre></div>
<p>Keep methods closely related to the record's value. If a record begins accumulating unrelated responsibilities, split those into collaborating types.</p>

<h2>Quick review checklist</h2>
<ol>
<li>Does component-based equality match the meaning of this value?</li>
<li>Are inputs validated in the canonical constructor?</li>
<li>Can a referenced collection or array be mutated after construction?</li>
<li>Does a framework or API require a particular constructor, accessor, or mutability pattern?</li>
<li>Would a regular class communicate the behavior or lifecycle more clearly?</li>
</ol>
<p>Records reduce boilerplate for a specific design: a final data-focused class whose components define its state. Choose one when that contract fits, and use defensive design when the data includes mutable references.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://docs.oracle.com/en/java/javase/25/language/records.html">Oracle Java: record classes</a></li>
<li><a href="https://docs.oracle.com/javase/specs/jls/se25/html/jls-8.html#jls-8.10">Java Language Specification: record classes</a></li>
<li><a href="https://dev.java/learn/records/">Dev.java: records for immutable data</a></li>
</ul>
HTML,
];
?>