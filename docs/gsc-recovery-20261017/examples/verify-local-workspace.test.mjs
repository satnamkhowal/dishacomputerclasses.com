import assert from "node:assert/strict";
import { mkdtemp, rm, writeFile } from "node:fs/promises";
import { tmpdir } from "node:os";
import { join } from "node:path";
import fs from "node:fs";
import { checkWorkspace } from "./verify-local-workspace.mjs";

async function fixture(files) {
  const root = await mkdtemp(join(tmpdir(), "je-workspace-"));
  await Promise.all(Object.entries(files).map(([name, body]) => writeFile(join(root, name), body)));
  return root;
}

const good = await fixture({
  "package.json": JSON.stringify({scripts: {test: "node --test"}}),
  ".gitignore": "node_modules\n.env\n",
  ".env.example": "APP_PORT=3000\nDATABASE_URL=replace-me\n"
});
assert.deepEqual(await checkWorkspace(good), []);

const missing = await fixture({});
assert.deepEqual(await checkWorkspace(missing), ["missing package.json", "missing .gitignore", "missing .env.example"]);

const broken = await fixture({
  "package.json": "{not json",
  ".gitignore": "node_modules\n",
  ".env.example": "bad-key=value\n"
});
assert.deepEqual(await checkWorkspace(broken), [
  "package.json is not valid JSON",
  ".gitignore must include .env",
  ".env.example contains an invalid key"
]);

const noTest = await fixture({
  "package.json": JSON.stringify({scripts: {start: "node app.mjs"}}),
  ".gitignore": ".env\n",
  ".env.example": "APP_PORT=3000\n"
});
assert.deepEqual(await checkWorkspace(noTest), ["package.json needs a test script"]);

for (const root of [good, missing, broken, noTest]) await rm(root, {recursive: true, force: true});

const pageData = JSON.parse(fs.readFileSync("includes/recovered-learning-pages.json", "utf8"));
assert.equal(pageData["local-development-setup-developer-environment"].examples[0].code.trim(), fs.readFileSync(new URL("./verify-local-workspace.mjs", import.meta.url), "utf8").trim());
console.log("PASS: complete, missing, invalid and no-test workspace cases; displayed/source consistency");
