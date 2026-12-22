import { existsSync, readFileSync, readdirSync } from 'node:fs';
import { dirname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { spawnSync } from 'node:child_process';
import assert from 'node:assert/strict';

const root = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const php = process.env.PHP_BINARY || 'php';
function files(directory) {
  return readdirSync(directory, { withFileTypes: true }).flatMap((entry) => {
    if (['node_modules', '.git', 'source'].includes(entry.name)) return [];
    const path = join(directory, entry.name);
    return entry.isDirectory() ? files(path) : [path];
  });
}
function run(command, args) {
  const result = spawnSync(command, args, { cwd: root, encoding: 'utf8' });
  if (result.error)
    throw new Error(`${command}: ${result.error.message}. Ustaw PHP_BINARY na ścieżkę do php.`);
  assert.equal(result.status, 0, result.stdout + result.stderr);
}
const all = files(root);
const phpFiles = all.filter((path) => path.endsWith('.php'));
for (const path of phpFiles) run(php, ['-l', path]);
for (const path of all.filter((path) => path.endsWith('.json'))) JSON.parse(readFileSync(path, 'utf8'));
for (const entry of ['main', 'store-cart', 'facilities-map']) {
  const path = join(root, 'assets/js', `${entry}.js`);
  assert.ok(existsSync(path), `Brak wynikowego skryptu ${entry}; uruchom npm run build`);
  run(process.execPath, ['--check', path]);
}
for (const path of all.filter((path) => path.endsWith('block.json'))) {
  const block = JSON.parse(readFileSync(path, 'utf8'));
  for (const key of ['editorScript', 'editorStyle', 'render']) {
    if (block[key]?.startsWith('file:'))
      assert.ok(existsSync(resolve(dirname(path), block[key].slice(5))), `${path}: ${key}`);
  }
}
for (const match of readFileSync(join(root, 'functions.php'), 'utf8').matchAll(
  /['"](\/inc\/[^'"]+\.php)['"]/g,
)) {
  assert.ok(existsSync(join(root, match[1])), `Brak modułu ${match[1]}`);
}
run(php, ['tests/contracts.php']);
console.log(`OK: ${phpFiles.length} plików PHP, JSON, zasoby bloków, skrypty wynikowe i kontrakty modułów.`);
