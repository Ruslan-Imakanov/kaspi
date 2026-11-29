# Упаковка статической копии в JSON-пачки для массовой записи в Workers KV (до 24 МБ base64 на пачку).
import sys, os, json, base64
src, out = sys.argv[1], sys.argv[2]
os.makedirs(out, exist_ok=True)
CT = {'html': 'text/html; charset=utf-8', 'css': 'text/css; charset=utf-8', 'js': 'application/javascript; charset=utf-8',
      'svg': 'image/svg+xml', 'woff2': 'font/woff2', 'woff': 'font/woff', 'jpg': 'image/jpeg', 'jpeg': 'image/jpeg',
      'png': 'image/png', 'webp': 'image/webp', 'gif': 'image/gif', 'pdf': 'application/pdf', 'txt': 'text/plain; charset=utf-8',
      'xml': 'application/xml; charset=utf-8', 'json': 'application/json', 'ico': 'image/x-icon'}
items, size, chunk, n = [], 0, 0, 0
def flush():
    global items, size, chunk
    if items:
        json.dump(items, open(f'{out}/chunk-{chunk:02d}.json', 'w')); chunk += 1; items, size = [], 0
for root, _, files in os.walk(src):
    for f in sorted(files):
        if f in ('_headers', '_redirects'):
            continue
        p = os.path.join(root, f)
        key = '/' + os.path.relpath(p, src).replace(os.sep, '/')
        ext = f.rsplit('.', 1)[-1].lower() if '.' in f else ''
        b = base64.b64encode(open(p, 'rb').read()).decode()
        if size + len(b) > 24 * 1024 * 1024:
            flush()
        items.append({'key': key, 'value': b, 'base64': True, 'metadata': {'ct': CT.get(ext, 'application/octet-stream')}})
        size += len(b); n += 1
flush()
print('keys', n, 'chunks', chunk)
