// BIG-A — превью сайта на Cloudflare Workers. Файлы статической копии лежат в KV (binding SITE).
const REDIRECTS = { '/kz/basty-bet/': '/kz/', '/en/home/': '/en/' };
const DEMO = {
  ru: 'Это демо-версия сайта: так выглядит подтверждение заявки. На рабочем сайте заявка придёт на почту и в Telegram.',
  kz: 'Бұл сайттың демо-нұсқасы: өтінімді растау осылай көрінеді. Жұмыс сайтында өтінім поштаға және Telegram-ға келеді.',
  en: 'This is a demo version: this is how the request confirmation looks. On the live site requests go to e-mail and Telegram.',
};
const HEADERS = { 'X-Robots-Tag': 'noindex, nofollow', 'X-Content-Type-Options': 'nosniff', 'Referrer-Policy': 'strict-origin-when-cross-origin' };

export default {
  async fetch(request, env) {
    const url = new URL(request.url);
    let path;
    try { path = decodeURIComponent(url.pathname); } catch (e) { path = url.pathname; }

    if (request.method === 'POST' && path === '/wp-admin/admin-ajax.php') {
      let lang = 'ru';
      try { lang = (await request.formData()).get('lang') || 'ru'; } catch (e) {}
      return Response.json({ ok: true, message: DEMO[lang] || DEMO.ru }, { headers: HEADERS });
    }
    if (request.method === 'POST' && path === '/wp-admin/admin-post.php') {
      return Response.redirect(new URL('/?lead=ok#lead', url).toString(), 303);
    }
    if (request.method !== 'GET' && request.method !== 'HEAD') {
      return new Response('Method Not Allowed', { status: 405, headers: { Allow: 'GET, HEAD' } });
    }
    if (REDIRECTS[path]) return Response.redirect(new URL(REDIRECTS[path], url).toString(), 301);

    const key = path.endsWith('/') ? path + 'index.html' : path;
    let { value, metadata } = await env.SITE.getWithMetadata(key, { type: 'arrayBuffer' });
    if (value === null && !/\.[a-z0-9]{2,5}$/i.test(path)) {
      const dir = await env.SITE.get(path + '/index.html', { type: 'arrayBuffer' });
      if (dir !== null) return Response.redirect(new URL(path + '/' + url.search, url).toString(), 301);
    }
    let status = 200;
    if (value === null) {
      ({ value, metadata } = await env.SITE.getWithMetadata('/404.html', { type: 'arrayBuffer' }));
      status = 404;
    }
    const ct = (metadata && metadata.ct) || 'application/octet-stream';
    return new Response(value, {
      status,
      headers: {
        ...HEADERS,
        'Content-Type': ct,
        'Cache-Control': ct.startsWith('text/html') ? 'public, max-age=300' : 'public, max-age=2592000, immutable',
      },
    });
  },
};
