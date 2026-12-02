<?php
return [
    'intro' => 'A Java class can look like the same key to a person but behave like a different key in a HashMap. The reason is the contract between equals() and hashCode(). This guide shows how the two methods work together, how to implement them, and how to diagnose common lookup bugs.',
    'body_html' => <<<'HTML'
<h2>Java equals() and hashCode(): why the contract matters</h2>
<p>Two Java objects can contain the same information and still be different objects in memory. Sometimes that distinction is exactly what you want. At other times, such as when a learner ID identifies a record or a product code identifies an item, two separately created objects should be treated as the same logical value. Java uses <code>equals()</code> to answer that logical-equality question and <code>hashCode()</code> to organize objects efficiently in hash-based collections.</p>
<p>The methods are usually introduced together because they must agree. If two objects are equal according to <code>equals()</code>, they must return the same result from <code>hashCode()</code>. If you override one and not the other, a <code>HashMap</code> or <code>HashSet</code> may store an object successfully but fail to find an equivalent object later. The failure often looks random until you understand how a hash lookup works.</p>

<h2>The short rule</h2>
<p>If <code>a.equals(b)</code> is true, then <code>a.hashCode() == b.hashCode()</code> must also be true. The reverse is not required: different objects may have the same hash code. A hash code is not a unique identity and is not proof of equality. It is a quick value that helps a collection find a small candidate area; equality decides whether a candidate key is actually the key you asked for.</p>
<table>
    <thead><tr><th>Method</th><th>Question it answers</th><th>Used by hash collections</th></tr></thead>
    <tbody>
        <tr><td><code>equals()</code></td><td>Do these two objects represent the same logical value?</td><td>Confirms the matching key inside a bucket</td></tr>
        <tr><td><code>hashCode()</code></td><td>Which candidate bucket should the collection inspect first?</td><td>Routes a lookup to a likely location</td></tr>
    </tbody>
</table>

<h2>A small example of the bug</h2>
<p>Suppose a course platform identifies every learner by a stable numeric ID. Two <code>Learner</code> objects with the same ID should represent the same logical learner, even if one came from a form submission and another came from a database query:</p>
<div class="je-code-example"><pre><code>final class Learner {
    private final int id;
    private final String name;

    Learner(int id, String name) {
        this.id = id;
        this.name = name;
    }

    @Override
    public boolean equals(Object other) {
        if (this == other) return true;
        if (!(other instanceof Learner)) return false;
        Learner learner = (Learner) other;
        return id == learner.id;
    }
}</code></pre></div>
<p>This class has a sensible equality decision: IDs define identity. But it has not overridden <code>hashCode()</code>. The inherited implementation from <code>Object</code> is associated with object identity, so separately created objects can have different hash codes even though their IDs compare equal. The class has broken the contract.</p>
<p>Now imagine the lookup:</p>
<div class="je-code-example"><pre><code>Map&lt;Learner, String&gt; progress = new HashMap&lt;&gt;();

Learner storedKey = new Learner(42, "Asha");
Learner lookupKey = new Learner(42, "Asha");

progress.put(storedKey, "Java collections");

System.out.println(storedKey.equals(lookupKey)); // true
System.out.println(progress.get(lookupKey));     // may be null</code></pre></div>
<p>The map uses the lookup key’s hash code before it has a chance to call <code>equals()</code>. When the two hash codes differ, the lookup can search a different bucket and never compare the two learners at all. This is why an apparently correct <code>equals()</code> method is not enough for a key type.</p>

<h2>How HashMap performs a lookup</h2>
<p>A simplified <code>HashMap</code> lookup has two stages. First, the map calculates a bucket from the key’s hash code. Second, it compares the supplied key with entries in that bucket using equality. The implementation has details that vary by Java version, but this model is accurate enough for day-to-day debugging.</p>
<ol>
    <li>Call <code>hashCode()</code> on the lookup key.</li>
    <li>Use that number to locate a candidate bucket.</li>
    <li>For entries in that bucket, compare hash values and then call <code>equals()</code> as needed.</li>
    <li>Return the value when an equal key is found.</li>
</ol>
<p>Equal keys must start in the same bucket, which explains the contract. Collisions are allowed: many unequal keys can land in one bucket. The map then uses equality to tell those keys apart. A good hash function aims to spread common keys across buckets, but correctness never depends on every object receiving a distinct number.</p>

<h2>Implement both methods using the same equality fields</h2>
<p>Use exactly the same identity fields in both methods. In this example, the learner ID defines equality, so it is also the only value used to create the hash code:</p>
<div class="je-code-example"><pre><code>import java.util.Objects;

final class Learner {
    private final int id;
    private final String name;

    Learner(int id, String name) {
        this.id = id;
        this.name = name;
    }

    @Override
    public boolean equals(Object other) {
        if (this == other) return true;
        if (!(other instanceof Learner)) return false;
        Learner learner = (Learner) other;
        return id == learner.id;
    }

    @Override
    public int hashCode() {
        return Objects.hash(id);
    }
}</code></pre></div>
<p>The name is deliberately not included. It may change when a learner updates a profile, but the ID remains the stable business identity. If your domain says that name and ID together define equality, include both in both methods. The important part is not the particular field list; it is the agreement between the comparison and the hash.</p>
<p>For a single primitive value, a simple implementation such as <code>return Integer.hashCode(id);</code> is also clear. <code>Objects.hash(...)</code> is convenient for multiple fields, though it creates a small varargs array. In most business code, clarity is worth more than avoiding that tiny allocation. Measure before replacing readable code with a hand-written hash formula.</p>

<h2>Test the corrected behavior with a HashMap</h2>
<div class="je-code-example"><pre><code>Map&lt;Learner, String&gt; progress = new HashMap&lt;&gt;();

Learner storedKey = new Learner(42, "Asha");
Learner lookupKey = new Learner(42, "Asha");

progress.put(storedKey, "Java collections");

System.out.println(storedKey.equals(lookupKey)); // true
System.out.println(progress.get(lookupKey));     // Java collections</code></pre></div>
<p>The variables hold different object instances, but they compare as equal and produce the same hash code. The map reaches the correct bucket and equality confirms the key. The same contract affects <code>HashSet.contains()</code>, <code>HashSet.remove()</code>, and any framework that uses hash-based key lookup internally.</p>

<h2>The equals() requirements in plain language</h2>
<p>The Java API defines several rules for <code>equals()</code>. They are not academic formalities; each protects a collection or algorithm from surprising behavior.</p>
<ul>
    <li><strong>Reflexive:</strong> an object equals itself. <code>a.equals(a)</code> must be true.</li>
    <li><strong>Symmetric:</strong> if <code>a.equals(b)</code> is true, <code>b.equals(a)</code> must also be true.</li>
    <li><strong>Transitive:</strong> if <code>a</code> equals <code>b</code> and <code>b</code> equals <code>c</code>, then <code>a</code> must equal <code>c</code>.</li>
    <li><strong>Consistent:</strong> repeated calls should give the same answer while the relevant data has not changed.</li>
    <li><strong>Null-safe:</strong> <code>a.equals(null)</code> must return false, not throw an exception.</li>
</ul>
<p>The early <code>this == other</code> check is a fast path. The type check prevents invalid casts and handles null because <code>null instanceof Learner</code> is false. After that, compare only the fields that define the logical value.</p>

<h2>Mutable keys are dangerous</h2>
<p>A field used in <code>equals()</code> or <code>hashCode()</code> should not change while the object is stored in a <code>HashMap</code> or <code>HashSet</code>. If it changes, the object may effectively be left in its old bucket while later lookups calculate a new bucket. The entry still exists, but <code>contains()</code> or <code>get()</code> may fail to find it.</p>
<div class="je-code-example"><pre><code>class BookingKey {
    String reference; // mutable: risky as a hash key

    // equals and hashCode use reference
}

Set&lt;BookingKey&gt; bookings = new HashSet&lt;&gt;();
BookingKey key = new BookingKey();
key.reference = "JE-101";
bookings.add(key);

key.reference = "JE-102"; // do not do this
System.out.println(bookings.contains(key)); // behavior is unreliable</code></pre></div>
<p>Prefer immutable key objects. If a business value genuinely changes, remove the object from the collection before changing equality-relevant data, then add it again. Better still, model a stable identifier separately from editable fields such as display name, address, or course preference.</p>

<h2>Inheritance: why equality becomes tricky</h2>
<p>Inheritance can make symmetry difficult. Imagine a base <code>Point</code> class that considers two points equal by x and y values, and a <code>ColoredPoint</code> subclass that also compares color. If <code>Point.equals()</code> accepts subclasses but <code>ColoredPoint.equals()</code> requires matching color, one direction can say true while the other says false. That violates symmetry.</p>
<p>There is no universal one-line solution because equality is a design choice. For simple value objects, making the class <code>final</code> avoids subclass ambiguity. Another option is composition: let a colored object contain a point rather than extend it. If the class is designed for inheritance, study its equality semantics carefully and write tests in both directions between parent and child objects. Avoid adding fields to equality casually in a subclass.</p>

<h2>Records make value equality simpler</h2>
<p>For immutable data carriers in modern Java, a record automatically supplies <code>equals()</code>, <code>hashCode()</code>, and <code>toString()</code> using its components:</p>
<div class="je-code-example"><pre><code>record LearnerKey(int id) {}

Map&lt;LearnerKey, String&gt; progress = new HashMap&lt;&gt;();
progress.put(new LearnerKey(42), "Java collections");

System.out.println(progress.get(new LearnerKey(42)));
// Java collections</code></pre></div>
<p>Records work well when every component participates in the value’s identity. If only some fields define identity, or if your project uses Java 8, an ordinary class with explicit methods may be more appropriate. Do not choose a record solely to avoid thinking about the domain rule; choose it when its all-components value semantics match the model.</p>

<h2>Common mistakes and how to diagnose them</h2>
<ol>
    <li><strong>Overriding only equals().</strong> A map lookup returns null for a separately created but logically equal key. Add a matching hashCode() method.</li>
    <li><strong>Using different fields.</strong> If equals uses ID and email but hashCode uses only email, equal instances can produce different hashes. Use the same field set.</li>
    <li><strong>Comparing mutable display data.</strong> A user’s name is rarely a safe map-key identity. Prefer a stable ID.</li>
    <li><strong>Expecting hash codes to be unique.</strong> Equal hashes do not imply equality. Collisions are normal and allowed.</li>
    <li><strong>Generating methods and never testing them.</strong> IDE generation is useful, but it cannot decide the correct business identity fields for you.</li>
</ol>
<p>When debugging, print both objects, their hash codes, and the result of equality in each direction. Then test a <code>HashSet</code> or <code>HashMap</code> with a stored instance and a separate lookup instance. This turns a vague collection bug into a small, repeatable example.</p>

<h2>A focused test checklist</h2>
<p>A good test suite covers the contract rather than only one successful lookup. The examples below describe useful cases whether you use JUnit or another test framework:</p>
<ul>
    <li>The same object equals itself and has a stable hash code.</li>
    <li>Two separately constructed objects with identical identity fields are equal and share a hash code.</li>
    <li>Objects with different identity fields are not equal.</li>
    <li>Equality with null and an unrelated type is false.</li>
    <li>A HashMap retrieves a value with a newly constructed but equal key.</li>
    <li>Changing non-identity display data does not alter equality, if that is the stated design.</li>
</ul>
<p>Testing the collection behavior is especially valuable because it verifies both methods together. It also helps future maintainers see why a field is, or is not, part of the value’s identity.</p>

<h2>Quick implementation checklist</h2>
<ul>
    <li>Write down the stable fields that define the object’s logical identity.</li>
    <li>Override both <code>equals()</code> and <code>hashCode()</code> using those same fields.</li>
    <li>Keep identity fields immutable while the object is used as a map key or set member.</li>
    <li>Test equal and unequal instances plus a real HashMap lookup.</li>
    <li>Use a final class, a record, or careful composition when inheritance could confuse equality.</li>
</ul>

<h2>Continue learning Java collections</h2>
<p>Understanding equality makes Java collections easier to use with confidence. It connects object-oriented design with practical structures such as <code>HashMap</code>, <code>HashSet</code>, caching, deduplication, and domain identifiers. For structured practice with Java fundamentals and collections, see the <a href="core-java-course-jaipur.php">Core Java course details</a> or explore the <a href="courses.php">IT course catalog</a>.</p>
<p>For the exact API contract, read Oracle’s <a href="https://docs.oracle.com/en/java/javase/21/docs/api/java.base/java/lang/Object.html" target="_blank" rel="noopener noreferrer">Java SE Object documentation</a> for <code>equals()</code> and <code>hashCode()</code>, and the <a href="https://docs.oracle.com/en/java/javase/21/docs/api/java.base/java/util/HashMap.html" target="_blank" rel="noopener noreferrer">HashMap documentation</a> for lookup behavior.</p>
HTML,
    'faq' => [
        [
            'question' => 'Why must equal Java objects have the same hash code?',
            'answer' => 'HashMap and HashSet use hashCode to find a candidate bucket before comparing objects with equals. If equal objects have different hashes, a lookup can search the wrong bucket and fail without checking equality.',
        ],
        [
            'question' => 'Can two different Java objects have the same hash code?',
            'answer' => 'Yes. Hash-code collisions are allowed. A hash collection uses equals after locating a bucket so that unequal objects with the same hash can still be distinguished.',
        ],
        [
            'question' => 'Should mutable fields be used in equals and hashCode?',
            'answer' => 'Avoid mutable equality fields for objects stored in HashMap or HashSet. If a field changes after insertion, the object can become difficult to find because its calculated bucket changes.',
        ],
    ],
];
?>
