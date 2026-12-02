<?php
return [
    'intro' => 'If a Java Stream pipeline starts with courses and each course contains several modules, should you use map() or flatMap()? Use map() when each input becomes one output value. Use flatMap() when each input can produce a stream of values that you want to combine into one flat stream.',
    'body_html' => <<<'HTML'
<h2>Java Stream map() vs flatMap(): the practical difference</h2>
<p>Java Streams are easiest to understand when you pay attention to the shape of the data. A stream may contain individual values, or each value may itself contain a collection of child values. The choice between <code>map()</code> and <code>flatMap()</code> is not about which method is more advanced. It is about whether one input should create one output or many outputs that must become one continuous stream.</p>
<p>Use <code>map()</code> for a one-to-one transformation. A course name can become an uppercase course name, a student can become an email address, and an order can become its total. Use <code>flatMap()</code> when each source item can expose zero, one, or many child values: modules inside courses, tags inside articles, line items inside orders, or words inside lines of text.</p>

<h2>The short answer: transform with map, flatten with flatMap</h2>
<table>
    <thead><tr><th>Operation</th><th>Mapper returns</th><th>Result shape</th><th>Typical use</th></tr></thead>
    <tbody>
        <tr><td><code>map()</code></td><td>One value</td><td><code>Stream&lt;R&gt;</code></td><td>Convert each name to a length</td></tr>
        <tr><td><code>flatMap()</code></td><td>A stream of values</td><td>One flattened <code>Stream&lt;R&gt;</code></td><td>Combine modules from many courses</td></tr>
    </tbody>
</table>
<p>The important difference is what your mapper returns. With <code>map()</code>, the function has the form <code>T -&gt; R</code>. With <code>flatMap()</code>, it has the form <code>T -&gt; Stream&lt;R&gt;</code>. Java takes the elements of all those returned streams and joins them into the next stream in the pipeline.</p>

<h2>Example 1: use map() for one-to-one conversion</h2>
<p>Suppose a list of course names needs to become a list of character counts. Every input string produces one integer, so <code>map()</code> is the natural choice:</p>
<div class="je-code-example"><pre><code>import java.util.Arrays;
import java.util.List;
import java.util.stream.Collectors;

List&lt;String&gt; courses = Arrays.asList("Java", "Python", "Data Science");

List&lt;Integer&gt; nameLengths = courses.stream()
    .map(String::length)
    .collect(Collectors.toList());

System.out.println(nameLengths); // [4, 6, 12]</code></pre></div>
<p>The source type is <code>Stream&lt;String&gt;</code>. The mapper turns each <code>String</code> into one <code>Integer</code>, so the result is <code>Stream&lt;Integer&gt;</code>. There is no nested result to unpack. A method reference such as <code>String::trim</code>, an arithmetic expression such as <code>price -&gt; price * 1.18</code>, or a conversion such as <code>User::getEmail</code> all fit the same pattern.</p>

<h2>Example 2: use flatMap() to combine nested lists</h2>
<p>Now imagine that every course has its own list of modules. The source is a list of lists, not a flat list of module names:</p>
<div class="je-code-example"><pre><code>List&lt;List&lt;String&gt;&gt; modulesByCourse = Arrays.asList(
    Arrays.asList("Collections", "Streams"),
    Arrays.asList("Lists", "Dictionaries")
);

List&lt;String&gt; allModules = modulesByCourse.stream()
    .flatMap(List::stream)
    .collect(Collectors.toList());

System.out.println(allModules);
// [Collections, Streams, Lists, Dictionaries]</code></pre></div>
<p><code>List::stream</code> turns each inner list into a stream. <code>flatMap()</code> then takes the elements of those inner streams and places them into one output stream. The shape changes from <code>Stream&lt;List&lt;String&gt;&gt;</code> to <code>Stream&lt;String&gt;</code>. That is why it is called “flat” map: one nesting layer disappears.</p>

<h2>What happens if you use map() here?</h2>
<p>Using <code>map(List::stream)</code> is legal Java, but it has a different result:</p>
<div class="je-code-example"><pre><code>List&lt;java.util.stream.Stream&lt;String&gt;&gt; streams = modulesByCourse.stream()
    .map(List::stream)
    .collect(Collectors.toList());</code></pre></div>
<p>You now have a list whose elements are separate streams. The nested shape has been preserved as <code>List&lt;Stream&lt;String&gt;&gt;</code>. That can be useful when you genuinely need a separate stream per parent, but it is not useful when the next step needs one list of all modules. When the compiler reports <code>Stream&lt;List&lt;T&gt;&gt;</code>, <code>Stream&lt;Stream&lt;T&gt;&gt;</code>, or another unexpected nested generic type, stop and inspect the mapper output. Flattening may be the missing operation.</p>

<h2>Follow the types before writing the pipeline</h2>
<p>A small type sketch prevents most confusion. If you start with <code>Stream&lt;Course&gt;</code> and call <code>map(Course::getName)</code>, the result is <code>Stream&lt;String&gt;</code>, because every course supplies one name. If you call <code>map(Course::getModules)</code>, the result is <code>Stream&lt;List&lt;Module&gt;&gt;</code>, because every course supplies one list. If the next step should handle individual modules, write <code>flatMap(course -&gt; course.getModules().stream())</code> instead.</p>
<p>Thinking in types also separates a data-model question from a Stream question. Ask: “Does one parent own many children?” If yes, its getter probably returns a collection, and a later flattening step is likely. If no, mapping a single property may be enough. This habit makes pipelines easier to explain in code reviews and interviews.</p>

<h2>Build a useful pipeline with both methods</h2>
<p><code>map()</code> and <code>flatMap()</code> are often used together. First flatten child collections, then transform each child value. This example combines modules from several courses, normalizes their case, removes duplicates, sorts the result, and collects it:</p>
<div class="je-code-example"><pre><code>List&lt;String&gt; uniqueModules = modulesByCourse.stream()
    .flatMap(List::stream)
    .map(String::trim)
    .map(String::toLowerCase)
    .filter(name -&gt; !name.isEmpty())
    .distinct()
    .sorted()
    .collect(Collectors.toList());</code></pre></div>
<p>Each stage has one clear responsibility. <code>flatMap()</code> removes nesting. The two <code>map()</code> calls clean the individual strings. <code>filter()</code> removes invalid values, and the remaining operations organize the final list. Avoid compressing unrelated work into a clever lambda; named stages make a data pipeline easier to debug.</p>

<h2>Flattening strings, arrays, and optional values</h2>
<p>Nested lists are only one use case. If each line of a file can contain several words, split a line into an array and then turn that array into a stream:</p>
<div class="je-code-example"><pre><code>List&lt;String&gt; words = lines.stream()
    .flatMap(line -&gt; Arrays.stream(line.split("\\s+")))
    .filter(word -&gt; !word.isEmpty())
    .collect(Collectors.toList());</code></pre></div>
<p>The mapper returns a stream of words for every line. Blank lines produce an array that is filtered afterward. In modern Java, <code>Optional::stream</code> is another useful case. A stream of optionals can be flattened to keep only present values:</p>
<div class="je-code-example"><pre><code>List&lt;String&gt; emails = possibleEmails.stream()
    .flatMap(java.util.Optional::stream)
    .collect(Collectors.toList());</code></pre></div>
<p>This expresses “an optional has zero or one value” without calling <code>get()</code>. For Java 8, where <code>Optional.stream()</code> does not exist, use a mapper that returns <code>Stream.of(value)</code> for a present value and <code>Stream.empty()</code> otherwise.</p>

<h2>Handle null deliberately, not accidentally</h2>
<p><code>flatMap(List::stream)</code> assumes every inner list is non-null. If an inner list may be null, Java will throw a <code>NullPointerException</code> before flattening. The best fix is usually to design the model so “no child values” is represented by an empty list instead of null. Empty collections are safer to loop over, stream, and serialize.</p>
<p>When you must process imperfect input, make the policy visible:</p>
<div class="je-code-example"><pre><code>List&lt;String&gt; modules = courses.stream()
    .flatMap(course -&gt; {
        List&lt;String&gt; courseModules = course.getModules();
        return courseModules == null
            ? java.util.stream.Stream.empty()
            : courseModules.stream();
    })
    .collect(Collectors.toList());</code></pre></div>
<p>Do not use this as permission to ignore bad data. Decide whether null means “not supplied yet,” “not applicable,” or “a broken contract.” If it means an error, fail early with a useful message. If it means no values, return an empty stream. The correct behavior belongs to the domain, not to a generic null-check pattern copied everywhere.</p>

<h2>mapToInt(), flatMapToInt(), and primitive streams</h2>
<p>Java also provides primitive Stream variants to avoid boxing when you work with numbers. <code>mapToInt(String::length)</code> creates an <code>IntStream</code>, which has numeric operations such as <code>sum()</code>, <code>average()</code>, and <code>max()</code>. If every parent contains an <code>int[]</code>, use <code>flatMapToInt(parent -&gt; Arrays.stream(parent.getMarks()))</code> to produce one <code>IntStream</code>. The same shape rule applies: one value per input uses a map operation; a primitive stream per input uses a flat-map operation.</p>
<p>Choose primitive streams when they make an aggregate calculation clearer. Do not convert back and forth merely because the API is available. Readability and the surrounding data model matter more than a micro-optimization in ordinary application code.</p>

<h2>Laziness, terminal operations, and side effects</h2>
<p>Both <code>map()</code> and <code>flatMap()</code> are intermediate operations. They describe a pipeline but do not execute it until a terminal operation such as <code>collect()</code>, <code>count()</code>, <code>findFirst()</code>, or <code>forEach()</code> is reached. This lazy behavior allows Java to process only as much data as a terminal operation needs. For example, a pipeline ending in <code>findFirst()</code> may not inspect every child stream.</p>
<p>Because evaluation can be lazy and short-circuiting, keep mapper functions free of side effects. Avoid changing source collections, writing database records, or updating counters inside <code>map()</code>. A mapper should transform data. If an action is genuinely required, make it explicit at the edge of the program after the result has been calculated. Side effects make tests unreliable and create surprises if the pipeline later changes to use <code>limit()</code>, <code>findFirst()</code>, or parallel execution.</p>

<h2>Performance and parallel stream cautions</h2>
<p><code>flatMap()</code> is not automatically slow. Its cost is normally proportional to the child elements you choose to process, which is exactly what you need when producing a flat result. The more important performance questions are whether you are building unnecessary temporary collections, sorting more values than needed, or calling expensive remote services inside a mapper. Keep I/O outside a stream transformation wherever possible.</p>
<p>Be careful before adding <code>parallelStream()</code>. Flattening itself works with parallel streams, but ordering, shared mutable state, and uneven child sizes can make a parallel version harder to reason about. First write a correct sequential pipeline and measure a real bottleneck. If a parallel pipeline is justified, use stateless operations and verify that the chosen collector is appropriate. A clean sequential stream is often the right choice for course projects and web applications.</p>

<h2>Common mistakes to avoid</h2>
<ol>
    <li><strong>Using flatMap for a simple conversion.</strong> If each student name becomes one character count, use <code>map()</code>.</li>
    <li><strong>Expecting map to flatten a collection.</strong> <code>map()</code> preserves a collection or stream as the result for that input.</li>
    <li><strong>Forgetting to create the inner stream.</strong> A list becomes streamable with <code>List::stream</code>; an array needs <code>Arrays.stream()</code>.</li>
    <li><strong>Hiding null behavior.</strong> Define whether a missing child collection is empty or invalid before calling <code>stream()</code>.</li>
    <li><strong>Reusing a stream.</strong> Build a new stream from the source for another pipeline; a stream is intended for one consumption.</li>
    <li><strong>Mutating data in a mapper.</strong> Keep transformations pure, then perform visible actions after calculating a result.</li>
</ol>

<h2>A small practice exercise</h2>
<p>Start with two teams: <code>["Asha", "Dev"]</code> and <code>["Mina"]</code>. Create a <code>List&lt;List&lt;String&gt;&gt;</code>, use <code>flatMap(List::stream)</code> to make one stream of names, then use <code>map(String::toUpperCase)</code>. The expected result is <code>[ASHA, DEV, MINA]</code>. Next, apply <code>map(String::length)</code> to those flattened names. Predict the result before you run the code.</p>
<p>For a second exercise, create a <code>Course</code> class with a name and a list of modules. Produce a comma-separated list of all distinct module names. Then change one course so that it has no modules. Decide whether your constructor should store an empty list or whether the pipeline should return <code>Stream.empty()</code>. That decision is more valuable than memorizing method names because it connects Stream use to reliable object design.</p>

<h2>Quick decision checklist</h2>
<ul>
    <li>Does each input produce exactly one target value? Use <code>map()</code>.</li>
    <li>Does each input produce zero or more target values that should join one stream? Use <code>flatMap()</code>.</li>
    <li>Did the result become a nested stream or collection? Check whether flattening is missing.</li>
    <li>Can child data be absent? Define that behavior explicitly before calling <code>stream()</code>.</li>
    <li>Can each stage be described in one sentence? If not, split the pipeline or extract a named method.</li>
</ul>

<h2>Continue learning Java collections and streams</h2>
<p>Streams become more useful when you connect them with collections, generics, lambdas, and good data modeling. Practice with small inputs first, inspect types in your IDE, and print an intermediate result when your expected shape and the compiler’s type do not match. For structured practice, explore Disha Computer Classes’ <a href="core-java-course-jaipur.php">Core Java course information</a> and connect stream exercises with collections and object-oriented programming.</p>
<p>For API detail, consult Oracle’s <a href="https://docs.oracle.com/en/java/javase/21/docs/api/java.base/java/util/stream/Stream.html#map(java.util.function.Function)" target="_blank" rel="noopener noreferrer"><code>Stream.map()</code> documentation</a> and <a href="https://docs.oracle.com/en/java/javase/21/docs/api/java.base/java/util/stream/Stream.html#flatMap(java.util.function.Function)" target="_blank" rel="noopener noreferrer"><code>Stream.flatMap()</code> documentation</a>. The API describes the methods precisely; the examples above show how to recognize their most common real-world shapes.</p>
HTML,
    'faq' => [
        [
            'question' => 'When should I use map instead of flatMap in Java?',
            'answer' => 'Use map when every source element produces one result, such as converting each String to its length. Use flatMap when each source element produces a stream or collection of results that should be joined into one stream.',
        ],
        [
            'question' => 'Does flatMap remove duplicate values?',
            'answer' => 'No. flatMap only removes one layer of stream or collection nesting. Add distinct() after flatMap when duplicate values should be removed.',
        ],
        [
            'question' => 'Can flatMap handle null lists?',
            'answer' => 'Not by itself. A null inner list throws NullPointerException when stream() is called. Prefer empty lists in the model, or deliberately return Stream.empty() when a null value represents no child data.',
        ],
    ],
];
?>
