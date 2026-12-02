import { readFile } from "node:fs/promises";
import { resolve } from "node:path";
import { pathToFileURL } from "node:url";

async function text(path, issues, label) {
  try {
    return await readFile(path, "utf8");
  } catch {
    issues.push(`missing ${label}`);
    return "";
  }
}

export async function checkWorkspace(root) {
  const issues = [];
  const packageText = await text(resolve(root, "package.json"), issues, "package.json");
  const ignoreText = await text(resolve(root, ".gitignore"), issues, ".gitignore");
  const envExample = await text(resolve(root, ".env.example"), issues, ".env.example");

  if (packageText) {
    try {
      const pkg = JSON.parse(packageText);
      if (typeof pkg.scripts?.test !== "string" || !pkg.scripts.test.trim()) {
        issues.push("package.json needs a test script");
      }
    } catch {
      issues.push("package.json is not valid JSON");
    }
  }

  const ignoreLines = ignoreText.split(/\r?\n/).map(line => line.trim());
  if (ignoreText && !ignoreLines.includes(".env")) {
    issues.push(".gitignore must include .env");
  }

  const envKeys = envExample
    .split(/\r?\n/)
    .map(line => line.trim())
    .filter(line => line && !line.startsWith("#"))
    .map(line => line.split("=", 1)[0]);
  if (envExample && envKeys.some(key => !/^[A-Z][A-Z0-9_]*$/.test(key))) {
    issues.push(".env.example contains an invalid key");
  }

  return issues;
}

if (process.argv[1] && import.meta.url === pathToFileURL(resolve(process.argv[1])).href) {
  const issues = await checkWorkspace(process.cwd());
  if (issues.length) {
    console.error(issues.join("\n"));
    process.exitCode = 1;
  } else {
    console.log("workspace checks passed");
  }
}
