import { spawn, spawnSync } from 'node:child_process';
import { existsSync, copyFileSync, mkdirSync, symlinkSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import { createConnection } from 'node:net';
import { setTimeout as wait } from 'node:timers/promises';

process.chdir(fileURLToPath(new URL('.', import.meta.url)));
const win = process.platform === 'win32';
if (win && existsSync('E:/Composer/home')) process.env.COMPOSER_HOME ??= 'E:/Composer/home';
if (win) process.env.Path = 'E:\\xampp\\php;' + process.env.Path;
if (process.argv.includes('--test')) {
  run('php', ['vendor/bin/phpunit']);
  process.exit(0);
}
const children = new Set();
let stopping = false;
function shutdown(code) {
  if (stopping) return;
  stopping = true;
  for (const child of children) {
    if (!child.pid) continue;
    if (win) spawnSync('taskkill', ['/pid', String(child.pid), '/T', '/F'], { windowsHide: true });
    else child.kill();
  }
  process.exit(code);
}
process.on('SIGINT', () => shutdown(0));
process.on('SIGTERM', () => shutdown(0));

function run(cmd, args, cwd = 'backend') {
  const result = spawnSync(cmd, args, { cwd, stdio: 'inherit', windowsHide: true });
  if (result.status !== 0) throw result.error || new Error(cmd + ' failed');
}

function serve(cwd, cmd, ...args) {
  const child = spawn(cmd, args, { cwd, stdio: 'inherit', windowsHide: true });
  children.add(child);
  child.on('error', err => { console.error(err.message); shutdown(1); });
  child.on('exit', code => { children.delete(child); shutdown(code ?? 1); });
}

function listening(port) {
  return new Promise(resolve => {
    const socket = createConnection(port, '127.0.0.1');
    socket.once('connect', () => { socket.destroy(); resolve(true); });
    socket.once('error', () => resolve(false));
  });
}

function prepare() {
  if (!existsSync('backend/vendor/autoload.php')) {
    run('php', [win ? 'E:/xampp/php/composer.phar' : '/usr/local/bin/composer', 'install', '--no-interaction']);
  }
  if (!existsSync('backend/.env')) {
    copyFileSync('backend/.env.example', 'backend/.env');
    run('php', ['artisan', 'key:generate', '--no-interaction']);
  }
  run('php', ['artisan', 'migrate', '--no-interaction']);
}

function api(host, port) {
  serve('backend/public', 'php', '-S', host + ':' + port, '../vendor/laravel/framework/src/Illuminate/Foundation/resources/server.php');
}
if (await listening(8010)) throw new Error('Cổng 8010 đang được sử dụng');
if (!(await listening(3306)) && win) {
  const mysql = spawn('E:/xampp/mysql/bin/mysqld.exe', ['--defaults-file=E:/xampp/mysql/bin/my.ini', '--standalone'],
    { detached: true, windowsHide: true, stdio: 'ignore' });
  mysql.unref();
  for (let i = 0; i < 40 && !(await listening(3306)); i++) await wait(500);
  if (!(await listening(3306))) throw new Error('MySQL chưa sẵn sàng');
}
process.env.APP_URL = 'http://127.0.0.1:8010';
mkdirSync('backend/public/assets', { recursive: true });
if (!existsSync('backend/public/assets/frontend')) {
  symlinkSync(fileURLToPath(new URL('./frontend/assets', import.meta.url)), 'backend/public/assets/frontend', 'junction');
}
prepare();
console.log('Sneaker Zone · ' + process.env.APP_URL);
api('127.0.0.1', 8010);
