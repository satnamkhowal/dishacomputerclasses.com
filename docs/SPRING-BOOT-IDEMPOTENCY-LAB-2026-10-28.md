# Spring Boot idempotent-write lab evidence — 2026-10-28

Repository: `satnamkhowal/je2`  
Base: `f7554a9d5099ef02b9cdc9b4725a1474e07f8f1b`  
Branch: `content/spring-boot-idempotency-lab-20261028`

## Purpose

Strengthen the existing `/spring-boot-course-jaipur` specialization with one original, runnable backend exercise and a visible review rubric. No new or overlapping SEO URL is created.

The lab isolates service-layer retry behaviour before a learner connects the rule to a Spring MVC controller, validation and persistence. It does not claim to be a complete Spring Boot application.

## Exercise contract

Run with Java 17:

```bash
java resources/java/IdempotentOrderServiceLab.java
```

Expected output:

```text
PASS: same idempotency key returns the same order
PASS: conflicting payload is rejected
PASS: a new key creates a new order
SUMMARY: createdOrders=2
```

The program checks:

1. identical key and payload return the stored result;
2. a retry does not create another order;
3. the same key with a different payload is rejected;
4. a new key creates a distinct order;
5. the final created-order count is deterministic.

## Local execution evidence

Executed with OpenJDK `17.0.20` using Java source-file mode. Exit code: `0`. Output matched the contract above.

The locally executed file had Git blob SHA `0a4d4ae53196782ccb70e97c95f502d876f5eb4a`. The committed GitHub file was fetched back at exact branch head and has the same blob SHA, so the committed source is byte-identical to the locally executed source.

## Page integration

- The existing Spring Boot page keeps its established Spring Boot, REST API, JPA, Validation and Microservices positioning.
- `course-page-quick.php` passes an optional `lab` block without changing defaults for other quick-course pages.
- `course-page-extra-template.php` renders the optional command, download, review rubric and primary-source links with escaped output.
- The learning resource links to the official Spring REST guide, Spring MVC controller reference and RFC 9110 idempotency semantics.
- No fees, duration, batch, faculty, review, placement, salary, guarantee or student outcome is introduced.
- No image was generated; the task did not establish a new audited image need.

## Primary sources

Checked 2026-10-28:

- https://spring.io/guides/gs/rest-service/
- https://docs.spring.io/spring-framework/reference/web/webmvc/mvc-controller.html
- https://datatracker.ietf.org/doc/html/rfc9110#section-9.2.2

RFC 9110 defines idempotency for request methods and warns against automatically retrying a non-idempotent request unless its application semantics make retry safe. The lab demonstrates one application-managed service contract; it does not redefine HTTP method semantics.

## Verification

Local:

- exact Java source executed successfully under OpenJDK 17.0.20;
- all three behavioural assertions passed;
- final count was exactly two;
- committed blob equals locally tested blob.

Repository contract:

- `tests/spring-boot-idempotency-lab.py` runs the exact source and checks exact stdout;
- checks page ownership, official references, optional adapter wiring, escaped template output and unsupported-claim absence;
- `.github/workflows/spring-boot-idempotency-lab.yml` lints all three PHP integration files and runs the Java/page contract.

GitHub Actions remains a separate execution gate. Do not merge or deploy until the exact-head workflow creates steps and passes.
