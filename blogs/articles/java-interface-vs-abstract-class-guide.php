<?php
return [
    'intro' => 'Java interfaces and abstract classes both define types that concrete classes can build on, but they solve different design problems. This guide compares contracts, shared state, inheritance limits, default methods, and practical choices with small examples.',
    'body_html' => <<<'HTML'
<h2>The short distinction</h2>
<p>Use an <strong>interface</strong> to describe a capability or contract that potentially unrelated classes can provide. Use an <strong>abstract class</strong> when related subclasses share implementation or instance state and need a common base. A concrete class can extend one class and implement multiple interfaces, so these tools can be combined.</p>
<p>The choice is about the relationship your types express, not about which syntax is newer or faster. Avoid creating a base type until it makes the API clearer or lets real consumers share a meaningful abstraction.</p>

<h2>Define a capability with an interface</h2>
<p>Suppose several kinds of reports can be exported, even if they do not share a parent class:</p>
<div class="je-code-example"><pre><code>public interface Exportable {
    byte[] export();
}

public class InvoiceReport implements Exportable {
    @Override
    public byte[] export() {
        return new byte[0]; // replace with real encoding
    }
}

public class AuditSummary implements Exportable {
    @Override
    public byte[] export() {
        return new byte[0]; // replace with real encoding
    }
}</code></pre></div>
<p>Code can accept the interface type and work with any implementation. This reduces dependence on concrete classes and lets a class implement more than one capability. Interface fields are constants, not per-object instance state. Modern Java interfaces can also declare default and static methods, plus private helper methods, but they do not become stateful base classes.</p>

<h2>Share state and implementation with an abstract class</h2>
<p>When subclasses are closely related and share fields or protected helper methods, an abstract class can centralize that common behavior:</p>
<div class="je-code-example"><pre><code>public abstract class Report {
    private final String title;

    protected Report(String title) {
        this.title = title;
    }

    public String getTitle() {
        return title;
    }

    public abstract byte[] render();
}

public final class InvoiceReport extends Report {
    public InvoiceReport() {
        super("Invoice");
    }

    @Override
    public byte[] render() {
        return new byte[0]; // replace with real encoding
    }
}</code></pre></div>
<p>An abstract class cannot be instantiated directly. A subclass must implement inherited abstract methods or remain abstract itself. It can hold instance fields and define constructors and methods with different access levels.</p>

<h2>Compare the tradeoffs</h2>
<ul>
<li><strong>Inheritance:</strong> a class has one direct superclass, abstract or concrete; it may implement multiple interfaces.</li>
<li><strong>State:</strong> an abstract class can hold per-instance fields. Interface fields are implicitly <code>public static final</code>.</li>
<li><strong>Implementation:</strong> an abstract class can share constructors and instance behavior. Interfaces can provide default/static behavior, but are primarily useful as types and contracts.</li>
<li><strong>Coupling:</strong> implementing an interface says a class supports a capability. Extending a base class also commits it to that class hierarchy.</li>
<li><strong>Evolution:</strong> adding an abstract method to an interface requires implementations to address it; a default method can provide behavior but still needs compatibility review. Changes to a base class can affect all subclasses.</li>
</ul>
<p>These are design guidelines, not an automatic rule. Check the language version your project targets, especially when using private interface methods or newer syntax.</p>

<h2>Combine both when each expresses a different relationship</h2>
<p>A class may extend a shared implementation and implement a capability:</p>
<div class="je-code-example"><pre><code>public final class InvoiceReport extends Report implements Exportable {
    public InvoiceReport() {
        super("Invoice");
    }

    @Override
    public byte[] render() {
        return new byte[0];
    }

    @Override
    public byte[] export() {
        return render();
    }
}</code></pre></div>
<p>Here <code>Report</code> provides common report state while <code>Exportable</code> describes behavior callers can depend on. Do not add an interface solely to mirror every abstract class; add it when independent callers or implementations benefit from the contract.</p>

<h2>A practical decision checklist</h2>
<ol>
<li>Could unrelated classes reasonably provide this behavior? Start by considering an interface.</li>
<li>Do several related subclasses need the same instance data, constructor rules, or protected implementation? An abstract base may fit.</li>
<li>Would a class need to inherit from another base already? Interfaces can add a capability without consuming its single class inheritance path.</li>
<li>Is shared code truly invariant, or would composition with a helper object make the relationship clearer?</li>
<li>Can you name the contract in a way callers understand without knowing the implementation?</li>
</ol>
<p>Small examples in textbooks often show one ideal choice. Real libraries use both: interfaces expose useful abstractions, while abstract classes can provide an optional partial implementation. Decide based on the clients and types in your own design.</p>

<h2>Common mistakes</h2>
<ul>
<li>Using an abstract class only to share a few unrelated utility methods; a helper or composition may be simpler.</li>
<li>Putting mutable per-object state in a design that should be a broadly implementable interface.</li>
<li>Creating a large interface that forces implementers to provide unrelated methods; split coherent capabilities where that improves the API.</li>
<li>Assuming default methods remove every compatibility concern when evolving a public interface.</li>
<li>Using inheritance only to reuse code when the subtype relationship is not meaningful.</li>
</ul>

<h2>Further reading</h2>
<ul>
<li><a href="https://dev.java/learn/language/oop/interfaces/defining-interfaces/">Dev.java: defining interfaces</a></li>
<li><a href="https://dev.java/learn/inheritance/abstract-classes/">Dev.java: abstract classes</a></li>
<li><a href="https://docs.oracle.com/javase/specs/jls/se25/html/jls-9.html">Java Language Specification: interfaces</a></li>
</ul>
HTML,
];
?>