<?php
return [
    'intro' => 'Java generics catch many type errors at compile time, but generic types are invariant: a List<Integer> is not a List<Number>. Wildcards let APIs accept related types safely. This guide explains upper and lower bounds, the producer-extends/consumer-super rule, generic methods, and type erasure.',
    'body_html' => <<<'HTML'
<h2>Why List&lt;Integer&gt; is not List&lt;Number&gt;</h2>
<p>Integer is a subtype of Number, but Java does not make <code>List&lt;Integer&gt;</code> a subtype of <code>List&lt;Number&gt;</code>. If it did, a method receiving a list of Numbers could add a Double to a list that was originally declared as holding only Integers. Invariance prevents that unsafe substitution.</p>
<div class="je-code-example"><pre><code>List&lt;Integer&gt; integers = new ArrayList&lt;&gt;();
// Does not compile:
// List&lt;Number&gt; numbers = integers;</code></pre></div>
<p>Wildcards express a limited relationship when a method needs to read from or write to different parameterized types.</p>

<h2>Use an upper bound to read values</h2>
<p><code>? extends Number</code> means an unknown type that is Number or a subtype of Number. A method can safely read those elements as Numbers, but generally cannot add a specific Number because the actual list might be a <code>List&lt;Integer&gt;</code> or another narrower type.</p>
<div class="je-code-example"><pre><code>static double sum(List&lt;? extends Number&gt; values) {
    double total = 0;
    for (Number value : values) {
        total += value.doubleValue();
    }
    return total;
}</code></pre></div>
<p>This is useful for a producer of values consumed by the method. The method receives values from the collection, so the wildcard widens what it can accept while preserving safe reads.</p>

<h2>Use a lower bound to add values</h2>
<p><code>? super Integer</code> means an unknown type that is Integer or one of its supertypes. You can safely add Integers to that collection, but when reading an element the compile-time type is only guaranteed to be Object:</p>
<div class="je-code-example"><pre><code>static void addDefaults(List&lt;? super Integer&gt; destination) {
    destination.add(10);
    destination.add(20);
}</code></pre></div>
<p>This pattern is useful when the collection is a consumer that receives values. It can accept <code>List&lt;Integer&gt;</code>, <code>List&lt;Number&gt;</code>, or <code>List&lt;Object&gt;</code>.</p>

<h2>Remember PECS, then check the whole method</h2>
<p>A common mnemonic is <strong>PECS: Producer Extends, Consumer Super.</strong> If an argument only supplies T values, consider <code>? extends T</code>. If it only accepts T values, consider <code>? super T</code>. Use an exact type parameter when the method both reads and writes the same collection, or when the type relationship needs to connect multiple arguments.</p>
<div class="je-code-example"><pre><code>static &lt;T&gt; void copy(
        List&lt;? super T&gt; destination,
        List&lt;? extends T&gt; source) {
    for (T item : source) {
        destination.add(item);
    }
}</code></pre></div>
<p>The source produces T values and the destination consumes them. The method-level type parameter T connects the two wildcards. PECS is a design aid, not a rule to put wildcards on every generic type. Prefer the simplest signature that matches the operations the method performs.</p>

<h2>Know when a type parameter is clearer</h2>
<p>Wildcards are helpful for flexible parameters, but they can make return types harder for callers. A named type parameter can express relationships among multiple inputs and outputs:</p>
<div class="je-code-example"><pre><code>static &lt;T&gt; T firstOrDefault(List&lt;T&gt; values, T fallback) {
    return values.isEmpty() ? fallback : values.get(0);
}</code></pre></div>
<p>Here both the list elements and fallback share one type T. A wildcard would lose that connection. Use a named type variable when the method needs to refer back to the same type in more than one place.</p>

<h2>Type erasure and runtime limits</h2>
<p>Java implements generics with type erasure: parameterized types and type variables are mapped to non-parameterized types as part of compilation. Generic type checks provide compile-time safety, but most concrete type arguments are not available for ordinary runtime tests. For example, Java does not allow <code>value instanceof List&lt;String&gt;</code> because that parameterized type is not reifiable.</p>
<p>Avoid raw types in new code. They bypass generic checks and can move a type error to a later cast. When interoperating with legacy APIs, confine raw values to a small boundary and convert them to a typed representation as soon as possible.</p>

<h2>Common mistakes</h2>
<ul>
<li>Assuming subtype relationships automatically apply to generic containers.</li>
<li>Trying to add a specific value to a <code>? extends T</code> collection.</li>
<li>Reading from a <code>? super T</code> collection as though the result were a T rather than Object.</li>
<li>Using wildcards in public return types when a named type parameter would be easier for callers.</li>
<li>Expecting generic type arguments to be fully available at runtime.</li>
</ul>

<h2>Practical checklist</h2>
<ol>
<li>List the operations the method needs: read, write, or both.</li>
<li>For a read-only producer, consider <code>? extends T</code>.</li>
<li>For a write-only consumer, consider <code>? super T</code>.</li>
<li>Use a named type parameter when multiple arguments or the return value must share the same type.</li>
<li>Keep raw types out of new APIs, and rely on compile-time checking rather than unsafe casts.</li>
</ol>
<p>Wildcards make generic APIs more flexible without giving up type safety, provided their bounds match the direction of data flow. Start from what the method does with the values, then choose the narrowest clear signature.</p>

<h2>Further reading</h2>
<ul>
<li><a href="https://dev.java/learn/generics/wildcards/">Dev.java: wildcards</a></li>
<li><a href="https://docs.oracle.com/javase/tutorial/java/generics/wildcardGuidelines.html">Oracle Java Tutorial: wildcard guidelines</a></li>
<li><a href="https://docs.oracle.com/javase/specs/jls/se25/html/jls-4.html#jls-4.6">Java Language Specification: type erasure</a></li>
</ul>
HTML,
];
?>