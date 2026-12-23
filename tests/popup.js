// Drives assets/js/clickhive-popup-frontend.js in a real browser. No WordPress needed.
const http = require('http'), fs = require('fs'), path = require('path');
const { chromium } = require('playwright');
const root = path.join(__dirname, '..', 'assets');
const JS = fs.readFileSync(path.join(root, 'js/clickhive-popup-frontend.js'), 'utf8');
const CSS = fs.readFileSync(path.join(root, 'css/clickhive-popup-frontend.css'), 'utf8');

const PHONE = '<input name="f_name" value="Ann"><input name="phonenumber" type="tel" value="(360) 555-0100">';
const SHORT = '<input name="phonenumber" type="tel" value="555-01">';
const EMAIL = '<input name="email" type="email" value="ann@example.test">';
let hits = [];

function popup({ id = 'offer', fields = PHONE, scope = 'site', ajax = false, action = '/submit' } = {}) {
  const cfg = { id, trigger: 'delay', delay: 0.2, scroll: 50, frequency: 'always', days: 7, maxDisplays: 0,
    stopAfterClose: false, escape: true, backdropClose: true, autoClose: 0, lockScroll: true, animOut: 'same',
    conversion: { forms: true, stop: true, scope, close: true, delay: 5, external: '', event: '' } };
  const js = ajax ? ` onsubmit="event.preventDefault();this.outerHTML='<p>Thanks</p>'"` : '';
  return `<div class="clickhive-popup clickhive-popup--modal" hidden data-clickhive-popup='${JSON.stringify(cfg)}'>
    <div class="clickhive-popup-backdrop"></div><div class="clickhive-popup-dialog" tabindex="-1">
    <form method="post" action="${action}"${js}>${fields}<button>Go</button></form>
    <a id="leave" href="/plain">Leave</a></div></div>`;
}
const doc = (body) => `<!doctype html><style>${CSS}</style><script>window.chpTrack={url:'/track',count:true}</script><body>
  <button id="open" data-clickhive-popup-open="offer">Save</button>${body}<script>${JS}</script>`;
const pages = {
  '/plain': () => doc('no popup here'),
  '/phone': () => doc(popup({ ajax: true })),
  '/short': () => doc(popup({ ajax: true, fields: SHORT })),
  '/email': () => doc(popup({ ajax: true, fields: EMAIL })),
  '/redirect': () => doc(popup()),
  '/redirect-email': () => doc(popup({ fields: EMAIL })),
  '/redirect-self': () => doc(popup({ action: '/submit-self' })),
  '/refused': () => doc(popup({ action: '/refused' })),
  '/hang': () => doc(popup({ action: 'javascript:void 0' })),
  '/january': () => doc(popup({ id: 'offer-jan', scope: 'popup', ajax: true })),
  '/february': () => doc(popup({ id: 'offer-feb', scope: 'popup', ajax: true })),
};
const server = http.createServer((req, res) => {
  let body = '';
  req.on('data', (c) => (body += c)).on('end', () => {
    const p = req.url.split('?')[0];
    if (p === '/track') { const q = new URLSearchParams(body); hits.push(q.get('event') + ':' + q.get('id')); return res.end(); }
    if (p === '/submit') { res.writeHead(302, { Location: '/plain?opted_in=true' }); return res.end(); }
    if (p === '/submit-self') { res.writeHead(302, { Location: '/redirect-self?opted_in=true' }); return res.end(); }
    res.setHeader('content-type', 'text/html'); res.end(pages[p] ? pages[p]() : '');
  });
});

(async () => {
  await new Promise((r) => server.listen(0, '127.0.0.1', r));
  const base = `http://127.0.0.1:${server.address().port}`;
  const browser = await chromium.launch(process.env.CHROME ? { executablePath: process.env.CHROME } : {});
  let failed = 0;
  const ok = (name, pass, extra = '') => { if (!pass) { failed++; } console.log(`${pass ? 'ok  ' : 'FAIL'} ${name}${pass ? '' : '  ' + extra}`); };
  const isOpen = (g) => g.locator('.clickhive-popup.is-open').count();
  async function run(url, fn) {
    hits = [];
    const ctx = await browser.newContext(), g = await ctx.newPage();
    await g.goto(base + url); await g.waitForSelector('.clickhive-popup.is-open');
    await fn(g, async () => Object.fromEntries((await ctx.cookies()).map((c) => [c.name, c.value])));
    await ctx.close();
  }
  const signups = () => hits.filter((h) => h.startsWith('signup')).length;
  const go = async (g) => { await g.click('form button'); await g.waitForTimeout(600); };

  await run('/email', async (g, ck) => { await go(g); ok('email signup counts', signups() === 1 && (await ck()).chp_signed_up === '1', hits); });
  await run('/phone', async (g, ck) => { await go(g); ok('phone-only signup counts', signups() === 1 && (await ck()).chp_signed_up === '1', hits); });
  await run('/short', async (g) => { await go(g); ok('a partial phone number does not count', signups() === 0, hits); });
  for (const u of ['/redirect', '/redirect-email']) {
    await run(u, async (g, ck) => {
      await go(g); ok(`${u}: counts on a page with no popup`, signups() === 1 && (await ck()).chp_signed_up === '1', hits);
      await g.reload(); await g.waitForTimeout(300); ok(`${u}: counts once`, signups() === 1, hits);
      await g.goto(base + u); await g.waitForTimeout(600); ok(`${u}: not shown again`, !(await isOpen(g)));
    });
  }
  await run('/redirect-self', async (g) => { await go(g); ok('redirect back to the popup page counts', signups() === 1, hits); ok('and the popup stays closed', !(await isOpen(g))); });
  await run('/refused', async (g) => { await go(g); ok('same address, form still there: not counted', signups() === 0, hits); ok('and the popup shows again', !!(await isOpen(g))); });
  await run('/hang', async (g) => { await go(g); await g.click('#leave'); await g.waitForTimeout(500); ok('leaving through a link is not a signup', signups() === 0, hits); });
  await run('/january', async (g, ck) => {
    await go(g); ok('This Popup Only: signup counts, no site-wide cookie', signups() === 1 && !(await ck()).chp_signed_up, hits);
    await g.goto(base + '/january'); await g.waitForTimeout(600); ok('January stays hidden', !(await isOpen(g)));
    await g.goto(base + '/february'); await g.waitForTimeout(600); ok('February still shows', !!(await isOpen(g)));
    await g.keyboard.press('Escape'); await g.goto(base + '/redirect'); await g.waitForTimeout(600); ok('other popups still show', !!(await isOpen(g)));
  });
  await run('/email', async (g) => { await go(g); await g.goto(base + '/redirect'); await g.waitForTimeout(600); ok('All Popups: signup hides the others', !(await isOpen(g))); });
  await run('/redirect', async (g) => { await g.keyboard.press('Escape'); await g.waitForTimeout(500); await g.click('#open'); await g.waitForTimeout(300); ok('a button reopens a closed popup', !!(await isOpen(g))); });

  await browser.close(); server.close();
  console.log(failed ? `${failed} failed` : 'all passed'); process.exit(failed ? 1 : 0);
})();
