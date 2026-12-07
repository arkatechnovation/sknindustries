// Local integration test using the actual database and HTTP application.
// Creates an isolated authenticated session and removes all test posts/images.
import assert from 'node:assert/strict';
import { execFileSync } from 'node:child_process';
import { readFileSync, existsSync, mkdtempSync, rmSync, renameSync } from 'node:fs';
import { dirname, resolve, join } from 'node:path';
import { fileURLToPath } from 'node:url';
import { tmpdir } from 'node:os';
import { randomUUID } from 'node:crypto';

const ROOT = resolve(dirname(fileURLToPath(import.meta.url)), '..');
const PHP = process.env.SKN_TEST_PHP || resolve(ROOT, '../../php/php.exe');
const BASE = process.env.SKN_TEST_BASE_URL || 'http://localhost/sknindustries/';
const MARK = 'igtest_' + randomUUID().replaceAll('-', '');
const literal = value => "'" + String(value).replaceAll('\\', '\\\\').replaceAll("'", "\\'") + "'";
const php = code => execFileSync(PHP, [], { input: '<?php\n' + code, cwd: ROOT, encoding: 'utf8' }).trim();
const db = sql => JSON.parse(php("require 'admin/config/db.php'; $r=mysqli_query($con," + literal(sql) + "); if(!$r){exit(1);} echo json_encode(mysqli_fetch_all($r,MYSQLI_ASSOC));"));
const session = JSON.parse(php("require 'admin/config/session-security.php'; $_SESSION['ADMIN_LOGIN']='yes'; $_SESSION['ADMIN_LAST_ACTIVITY']=time(); $_SESSION['instagram_token']=bin2hex(random_bytes(32)); echo json_encode(['id'=>session_id(),'token'=>$_SESSION['instagram_token']]); session_write_close();"));
const originalProfile = db('SELECT profile_url FROM instagram_settings WHERE id=1')[0].profile_url;
const originalCustomers = db('SELECT COUNT(*) AS n FROM customer')[0].n;
const trackedImages = new Set();

async function request(route, values, upload, authenticated = true) {
  const headers = authenticated ? { Cookie: 'PHPSESSID=' + session.id } : {};
  let body;
  if (values) {
    if (upload) {
      body = new FormData();
      for (const [key, value] of Object.entries(values)) body.append(key, String(value));
      body.append('cover_image', new Blob([upload.content], { type: upload.type }), upload.name);
    } else body = new URLSearchParams(values);
  }
  let url = new URL(route, BASE).href;
  let res = await fetch(url, { headers, body, method: values ? 'POST' : 'GET', redirect: 'manual' });
  for (let i = 0; i < 5 && [301, 302, 303].includes(res.status); i++) {
    url = new URL(res.headers.get('location'), url).href;
    await res.arrayBuffer();
    res = await fetch(url, { headers, redirect: 'manual' });
  }
  return { status: res.status, url, html: await res.text() };
}
const post = (action, fields = {}) => request('admin/instagram-posts.php', { token: session.token, action, ...fields });
function records() {
  const rows = db("SELECT * FROM instagram_posts WHERE instagram_url LIKE '%" + MARK + "%' ORDER BY id");
  for (const row of rows) trackedImages.add(row.cover_image);
  return rows;
}
async function save(url, image, changes = {}) {
  const res = await request('admin/instagram-posts.php', { token: session.token, action: 'save', id: 0, instagram_url: url, caption: 'Integration check', status: 'draft', display_order: 10, ...changes }, image);
  assert.equal(res.status, 200, res.html);
  return res.html;
}
const imagePath = name => join(ROOT, 'admin/home/instagram', name);

try {
  let res = await request('admin/instagram-posts.php', null, null, false);
  assert(res.url.includes('login.php'), 'Anonymous listing was not redirected');
  res = await request('admin/instagram-posts.php', { action: 'delete', id: 1 }, null, false);
  assert(res.url.includes('login.php'), 'Anonymous write was not redirected');
  res = await request('admin/instagram-posts.php');
  assert(res.html.includes('Manage Instagram posts') && res.html.includes('Instagram Profile'));
  res = await request('admin/instagram-posts.php', { action: 'profile', token: 'invalid', profile_url: '' });
  assert.equal(res.status, 403, 'Invalid CSRF token accepted');

  const directory = mkdtempSync(join(tmpdir(), 'skn-instagram-'));
  let png;
  try {
    const fixture = join(directory, 'cover.png');
    php('$im=imagecreatetruecolor(1200,900); $c=imagecolorallocate($im,30,100,150); imagefill($im,0,0,$c); imagepng($im,' + literal(fixture) + '); imagedestroy($im);');
    png = readFileSync(fixture);
  } finally { rmSync(directory, { recursive: true }); }
  const image = { name: 'cover.png', type: 'image/png', content: png };
  const url1 = 'https://www.instagram.com/p/' + MARK + 'a/';
  const url2 = 'https://www.instagram.com/reel/' + MARK + 'b/';
  let html = await save('https://instagram.com.evil.example/p/' + MARK + '/', image);
  assert(html.includes('valid Instagram') && !records().length, 'Spoofed URL accepted');
  html = await save(url1, { name: 'cover.jpg', type: 'image/jpeg', content: '<?php echo "invalid"; ?>' });
  assert(html.includes('Upload failed') && !records().length, 'Fake image accepted');
  html = await save(url1, { ...image, name: 'cover.gif', type: 'image/gif' });
  assert(html.includes('Choose a JPG') && !records().length, 'Disallowed extension accepted');
  html = await save(url1);
  assert(html.includes('cover image is required') && !records().length, 'Missing cover accepted');
  html = await save(url1, { ...image, content: Buffer.concat([png, Buffer.alloc(10 * 1024 * 1024)]) });
  assert(html.includes('Upload failed') && !records().length, 'Oversized image accepted');

  html = await save(url1 + '?utm_source=test', image);
  assert(html.includes('Changes saved successfully'), html.slice(-1000));
  let rows = records();
  assert.equal(rows.length, 1);
  let first = rows[0];
  assert.equal(first.instagram_url, url1);
  const path1 = imagePath(first.cover_image);
  assert(existsSync(path1));
  assert.equal(Number(php('echo getimagesize(' + literal(path1) + ')[0];')), 960, 'Image not optimized');
  res = await request('', null, null, false);
  assert(!res.html.includes(url1), 'Draft appeared publicly');

  await post('profile', { profile_url: 'https://www.instagram.com/skn.integration.test/' });
  await post('toggle', { id: first.id });
  res = await request('', null, null, false);
  assert(res.html.includes(url1) && res.html.includes('FOLLOW OUR JOURNEY'));
  assert(res.html.indexOf('FOLLOW OUR JOURNEY') < res.html.indexOf('OUR CUSTOMERS'));
  assert(res.html.includes('https://www.instagram.com/skn.integration.test/'));
  assert(res.html.includes('href="' + url1 + '" target="_blank" rel="noopener noreferrer"'));
  res = await request('admin/home/instagram/' + first.cover_image, null, null, false);
  assert.equal(res.status, 200);

  const xss = '<script>alert("test")</script> & packaging';
  await save(url1, image, { id: first.id, status: 'published', caption: xss, is_video: 1 });
  first = records()[0];
  assert(!existsSync(path1), 'Replaced image left behind');
  const path2 = imagePath(first.cover_image);
  assert(existsSync(path2));
  res = await request('', null, null, false);
  assert(res.html.includes('&lt;script&gt;') && !res.html.includes(xss) && res.html.includes('instagram-journey__play'));
  html = await save('https://evil.example/p/' + MARK + '/', image, { id: first.id });
  assert(html.includes('valid Instagram') && records()[0].cover_image === first.cover_image && existsSync(path2));
  html = await save(url1, null, { id: first.id, status: 'published', display_order: 7 });
  assert(html.includes('Changes saved successfully') && records()[0].cover_image === first.cover_image);
  res = await request('admin/instagram-posts.php?edit=' + first.id);
  assert(res.html.includes('Edit Post') && res.html.includes(first.cover_image));

  await save(url2, image, { status: 'published', display_order: 2 });
  const second = records()[1];
  res = await request('', null, null, false);
  assert(res.html.indexOf(url2) < res.html.indexOf(url1), 'Initial ordering wrong');
  await post('order', { id: first.id, display_order: 0 });
  assert.equal(Number(records()[0].display_order), 0);
  res = await request('', null, null, false);
  assert(res.html.indexOf(url1) < res.html.indexOf(url2), 'Reordering failed');
  await post('toggle', { id: first.id });
  res = await request('', null, null, false);
  assert(!res.html.includes(url1) && res.html.includes(url2), 'Unpublish failed');
  await post('order', { id: second.id, display_order: -1 });
  assert.equal(Number(records()[1].display_order), 2);

  const secondPath = imagePath(second.cover_image);
  const temporaryPath = secondPath + '.temporary-test';
  renameSync(secondPath, temporaryPath);
  try {
    res = await request('', null, null, false);
    assert(!res.html.includes(url2), 'Missing image rendered');
  } finally { renameSync(temporaryPath, secondPath); }

  // Exercise pagination through the actual create route, using draft fixtures.
  for (let i = 0; i < 19; i++) {
    html = await save('https://www.instagram.com/p/' + MARK + 'page' + i + '/', image);
    assert(html.includes('Changes saved successfully'));
    records();
  }
  res = await request('admin/instagram-posts.php');
  assert.equal((res.html.match(/class="instagram-thumbnail"/g) || []).length, 20, 'First page did not contain 20 posts');
  res = await request('admin/instagram-posts.php?page=2');
  assert(res.html.includes('Page 2 of') && res.html.includes('Previous'), 'Second page unavailable');
  for (const row of records()) {
    if (row.id !== first.id && row.id !== second.id) await post('delete', { id: row.id });
  }
  await post('delete', { id: first.id });
  assert(!existsSync(path2), 'Delete did not remove image');
  await post('delete', { id: second.id });
  assert(!existsSync(secondPath) && !records().length);
  assert.equal(db('SELECT COUNT(*) AS n FROM customer')[0].n, originalCustomers);
  console.log('PASS: authenticated CRUD, required/invalid/oversized uploads, WebP optimization, URL validation, CSRF, anonymous access, profile setting, published-only output, XSS escaping, correct links, placement, ordering, pagination, missing images and file cleanup.');
} finally {
  for (const row of records()) await post('delete', { id: row.id });
  await post('profile', { profile_url: originalProfile });
  for (const name of trackedImages) assert(!existsSync(imagePath(name)), 'Test image remains: ' + name);
  php('session_id(' + literal(session.id) + "); require 'admin/config/session-security.php'; skn_admin_logout();");
}
