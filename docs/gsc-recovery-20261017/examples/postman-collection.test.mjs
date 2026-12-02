import assert from "node:assert/strict";
import fs from "node:fs";

const source = JSON.parse(fs.readFileSync(new URL("./postman-users-collection.json", import.meta.url), "utf8"));
assert.equal(source.info.schema, "https://schema.getpostman.com/json/collection/v2.1.0/collection.json");
assert.equal(source.auth.type, "noauth");
assert.equal(source.item.length, 1);
const request = source.item[0].request;
assert.equal(request.method, "GET");
assert.equal(request.url.raw, "{{baseUrl}}/users/{{userId}}");
assert.equal(source.variable.find(({key}) => key === "baseUrl").value, "http://127.0.0.1:3000");
assert.ok(!JSON.stringify(source).includes("Bearer "));
assert.ok(!JSON.stringify(source).includes("api_key"));
const script = source.item[0].event.find(({listen}) => listen === "test").script.exec.join("\n");
for (const check of ["status is 200", "response is JSON", "user shape matches the contract", "to.have.status(200)", "Content-Type", "property(\"id\"", "property(\"name\""]) {
  assert.ok(script.includes(check), check);
}
const pageData = JSON.parse(fs.readFileSync("includes/recovered-learning-pages.json", "utf8"));
const displayed = JSON.parse(pageData["postman-tutorial-api-testing-tools"].examples[0].code);
assert.deepEqual(displayed, source);
console.log("PASS: localhost-only Postman collection, no auth secrets, three response-contract tests, displayed/source consistency");
