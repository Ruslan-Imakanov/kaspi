# Статическая копия локального WordPress для превью на Cloudflare Pages.
import sys, os, re, html, urllib.request, urllib.parse, urllib.error
BASE = 'http://127.0.0.1:8080'
OUT = sys.argv[1]
TEXT = ('text/html', 'text/css', 'javascript', 'json', 'xml', 'svg')
SKIP = re.compile(r'^/(wp-admin|wp-json|wp-login\.php|xmlrpc\.php|feed|comments/feed|wp-sitemap)|/feed/?$|\?replytocom=|/embed/?$')

class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self, *a, **k): return None
opener = urllib.request.build_opener(NoRedirect)

def fetch(path):
    try:
        r = opener.open(BASE + urllib.parse.quote(path, safe='/%?=&+'), timeout=60)
        return r.status, r.headers, r.read()
    except urllib.error.HTTPError as e:
        return e.code, e.headers, e.read()

def local_path(path):
    p = urllib.parse.urlsplit(path).path
    p = urllib.parse.unquote(p)
    if p.endswith('/'): p += 'index.html'
    elif '.' not in os.path.basename(p): p += '/index.html'
    return os.path.join(OUT, p.lstrip('/'))

def norm(u, ctx):
    u = html.unescape(u.strip())
    if not u or u.startswith(('data:', 'mailto:', 'tel:', 'javascript:', '#')): return None
    if re.search(r'\s', u) or not (u.startswith(('/', 'http', '.')) or re.match(r'^[\w.-]+(/|\.\w+$)', u)): return None
    full = urllib.parse.urljoin(BASE + ctx, u)
    sp = urllib.parse.urlsplit(full)
    if sp.scheme + '://' + sp.netloc != BASE: return None
    path = sp.path or '/'
    if SKIP.search(path + ('?' + sp.query if sp.query else '')): return None
    # ?ver= и подобные — один и тот же файл
    if sp.query and not re.search(r'\.(css|js|svg|woff2?|png|jpe?g|webp|gif|pdf)$', path, re.I):
        return None
    return path

def links(body, ctx, ctype):
    found = set()
    if 'css' in ctype:
        for u in re.findall(r'url\(\s*["\']?([^"\')]+)', body): found.add(u)
    else:
        for attr in ('href', 'src', 'data-preview', 'content', 'data-src'):
            for u in re.findall(attr + r'\s*=\s*["\']([^"\']+)["\']', body): found.add(u)
        for ss in re.findall(r'srcset\s*=\s*["\']([^"\']+)["\']', body):
            for part in ss.split(','):
                found.add(part.strip().split(' ')[0])
        for u in re.findall(r'url\(\s*["\']?([^"\')]+)', body): found.add(u)
    out = set()
    for u in found:
        p = norm(u, ctx)
        if p: out.add(p)
    return out

def rewrite(text):
    return (text.replace('http://127.0.0.1:8080', '').replace('http:\\/\\/127.0.0.1:8080', '')
                .replace('http%3A%2F%2F127.0.0.1%3A8080', ''))

queue = ['/', '/kz/', '/en/', '/projects/', '/kz/projects/', '/en/projects/']
seen, redirects, pages, files, total = set(), [], 0, 0, 0
while queue:
    path = queue.pop(0)
    if path in seen: continue
    seen.add(path)
    code, hdr, body = fetch(path)
    if code in (301, 302):
        loc = hdr.get('Location', '')
        tgt = urllib.parse.urlsplit(loc).path if loc.startswith(BASE) else loc
        redirects.append(f'{path} {tgt} 301')
        p = norm(loc, path)
        if p and p not in seen: queue.append(p)
        continue
    if code != 200:
        print('skip', code, path); continue
    ctype = hdr.get('Content-Type', '')
    dst = local_path(path)
    os.makedirs(os.path.dirname(dst), exist_ok=True)
    if any(t in ctype for t in TEXT):
        text = body.decode('utf-8', 'replace')
        for l in links(text, path, ctype):
            if l not in seen: queue.append(l)
        open(dst, 'w', encoding='utf-8').write(rewrite(text))
        pages += 'text/html' in ctype
    else:
        open(dst, 'wb').write(body)
    files += 1; total += len(body)

# Страница 404
code, hdr, body = fetch('/stranica-ne-naydena-404/')
open(os.path.join(OUT, '404.html'), 'w', encoding='utf-8').write(rewrite(body.decode('utf-8', 'replace')))
# Редиректы, служебные файлы
redirects += ['/kz/basty-bet/ /kz/ 301', '/en/home/ /en/ 301']
open(os.path.join(OUT, '_redirects'), 'w').write('\n'.join(sorted(set(redirects))) + '\n')
open(os.path.join(OUT, '_headers'), 'w').write('/*\n  X-Robots-Tag: noindex, nofollow\n\n/wp-content/*\n  Cache-Control: public, max-age=604800\n')
open(os.path.join(OUT, 'robots.txt'), 'w').write('User-agent: *\nDisallow: /\n')
print(f'pages {pages}, files {files}, {total/1048576:.1f} MB, redirects {len(set(redirects))}')
