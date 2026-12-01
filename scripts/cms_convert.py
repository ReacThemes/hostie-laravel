#!/usr/bin/env python3
"""
Convert a static Hostie Blade view into an admin-editable one.

    python3 scripts/cms_convert.py SOURCE.blade.php PAGE_KEY "Admin label" OUT.blade.php [--group G]

Writes OUT.blade.php (text, images and links replaced by cms() calls) and
app/Cms/Generated/PAGE_KEY.json (the admin fields, with the original content as defaults).

Rules (the same ones the existing generated pages follow):
  * an upper-case HTML comment such as <!-- HERO BANNER --> starts an admin section
  * every visible text  -> text field   tN  (textarea when long)
  * every asset() image -> image field  iN  (also background-image: url(asset(...)))
  * route() / external links -> link field lN ("#" links are left alone)
  * placeholder="..."   -> text field
  * <span rt-currency-symbol>$</span> -> the site-wide currency symbol from Settings
Scripts, styles, inline SVG, Blade directives and tooltips (title=) are left untouched.
"""
import html
import json
import os
import re
import sys

ROOT = os.path.dirname(os.path.dirname(os.path.abspath(__file__)))


def route_map():
    """route name -> URL path, read from routes/web.php"""
    src = open(os.path.join(ROOT, 'routes/web.php'), encoding='utf-8').read()
    out = {}
    for m in re.finditer(r"Route::get\(\s*'([^']*)'[^;]*?->name\('([^']+)'\)", src):
        path = m.group(1)
        out[m.group(2)] = '/' if path in ('', '/') else '/' + path.strip('/')
    return out


TOKEN = re.compile(
    r"(<!--.*?-->"                       # comments
    r"|<script\b.*?</script>"             # scripts
    r"|<style\b.*?</style>"               # styles
    r"|<svg\b.*?</svg>"                   # inline svg
    r"|\{\{.*?\}\}|\{!!.*?!!\}"           # blade echoes
    r"|\x00\d+\x00"                       # protected blade directive lines
    r"|<[^>]+>"                           # tags
    r"|(?:[^<{\x00]|\{(?!\{|!!))+)",       # text
    re.S,
)
ASSET = re.compile(r"\{\{\s*asset\s*\(\s*['\"]([^'\"]+)['\"]\s*\)\s*\}\}")
ROUTE = re.compile(r"\{\{\s*route\s*\(\s*['\"]([^'\"]+)['\"]\s*\)\s*\}\}")
HAS_WORD = re.compile(r"[A-Za-z0-9]")


def slug(s):
    return re.sub(r'[^a-z0-9]+', '_', s.lower()).strip('_') or 'section'


class Converter:
    def __init__(self, page, routes):
        self.page = page
        self.routes = routes
        self.sections = {}          # key -> {"label":..., "fields":[...]}
        self.order = []
        self.sec = None
        self.n = 0
        self.new_section('Top', 'top')
        self.currency_next = False

    def new_section(self, label, key=None):
        key = key or slug(label)
        base, i = key, 2
        while key in self.sections:
            key = f'{base}_{i}'
            i += 1
        self.sections[key] = {'label': label.title() if label.isupper() else label, 'fields': []}
        self.order.append(key)
        self.sec, self.n = key, 0

    def field(self, kind, prefix, label, default):
        self.n += 1
        name = f'{prefix}{self.n}'
        self.sections[self.sec]['fields'].append({'type': kind, 'name': name, 'label': label, 'default': default})
        return f"cms('{self.page}.{self.sec}.{name}')"

    # ---- tokens -------------------------------------------------------------
    def comment(self, tok):
        text = tok[4:-3].strip()
        if text and text == text.upper() and HAS_WORD.search(text) and not re.search(r'\bEND$', text) \
                and not text.endswith('END'):
            self.new_section(text)
        return tok

    def text(self, tok):
        if self.currency_next and tok.strip():
            self.currency_next = False
            return tok.replace(tok.strip(), "{{ cms('global.currency.symbol') }}")
        if not HAS_WORD.search(tok):
            return tok
        value = re.sub(r'\s+', ' ', html.unescape(tok)).strip()
        lead = tok[:len(tok) - len(tok.lstrip())]
        trail = tok[len(tok.rstrip()):]
        kind = 'textarea' if len(value) > 90 else 'text'
        call = self.field(kind, 't', value[:60] + ('…' if len(value) > 60 else ''), value)
        return f'{lead}{{{{ {call} }}}}{trail}'

    def tag(self, tok):
        if tok.startswith('</'):
            return tok
        if re.search(r'\brt-currency-symbol\b', tok):
            self.currency_next = True
            tok = re.sub(r'\s*\brt-currency-symbol\b', '', tok)
            tok = tok[:-1].rstrip() + ' class="currency-symbol">' if 'class=' not in tok \
                else re.sub(r'class="', 'class="currency-symbol ', tok, count=1)

        def img(m):
            path = m.group(1)
            call = self.field('image', 'i', 'Image: ' + os.path.basename(path), path)
            return '{{ cms_img(' + call + ') }}'

        tok = ASSET.sub(img, tok)

        def href(m):
            val = m.group(1)
            r = ROUTE.fullmatch(val.strip())
            if r:
                default = self.routes.get(r.group(1), '#')
            elif re.match(r'https?://', val):
                default = val
            else:
                return m.group(0)          # "#", javascript:, mailto: ... stay as they are
            call = self.field('url', 'l', 'Link: ' + default, default)
            return 'href="{{ cms_url(' + call + ') }}"'

        tok = re.sub(r'href="([^"]*)"', href, tok)

        def placeholder(m):
            val = html.unescape(m.group(1))
            if '{{' in val or not HAS_WORD.search(val):
                return m.group(0)
            call = self.field('text', 't', 'Placeholder: ' + val[:50], val)
            return 'placeholder="{{ ' + call + ' }}"'

        tok = re.sub(r'placeholder="([^"]*)"', placeholder, tok)
        return tok

    def convert(self, src):
        src = src.replace('\r\n', '\n')
        title = None
        m = re.search(r"@section\(\s*'title'\s*,\s*'([^']*)'\s*\)", src)
        if m:
            title = m.group(1)
            src = src.replace(m.group(0), f"@section('title', cms('{self.page}.seo.title'))")
        directives = []

        def protect(m):
            directives.append(m.group(0))
            return f'\x00{len(directives) - 1}\x00'

        src_p = re.sub(r'(?m)^[ \t]*@[A-Za-z].*$', protect, src)
        out = []
        for tok in TOKEN.findall(src_p):
            if tok.startswith('<!--'):
                out.append(self.comment(tok))
            elif tok.startswith(('<script', '<style', '<svg', '{{', '{!!', '\x00')):
                out.append(tok)
            elif tok.startswith('<'):
                out.append(self.tag(tok))
            else:
                out.append(self.text(tok))
        assert ''.join(TOKEN.findall(src_p)) == src_p, 'tokenizer skipped characters'
        result = re.sub(r'\x00(\d+)\x00', lambda m: directives[int(m.group(1))], ''.join(out))
        sections = {'seo': {'label': 'SEO', 'fields': [
            {'type': 'text', 'name': 'title', 'label': 'Page title', 'default': title or ''},
            {'type': 'textarea', 'name': 'description', 'label': 'Meta description', 'default': ''},
        ]}} if title is not None else {}
        for k in self.order:
            if self.sections[k]['fields']:
                sections[k] = self.sections[k]
        return result, sections


def main():
    args = sys.argv[1:]
    group = 'Pages'
    if '--group' in args:
        i = args.index('--group')
        group = args[i + 1]
        del args[i:i + 2]
    src_path, page, label, out_path = args
    conv = Converter(page, route_map())
    blade, sections = conv.convert(open(src_path, encoding='utf-8').read())
    os.makedirs(os.path.dirname(out_path), exist_ok=True)
    open(out_path, 'w', encoding='utf-8').write(blade)
    data = {'label': label, 'group': group, 'sections': sections}
    json_path = os.path.join(ROOT, 'app/Cms/Generated', page + '.json')
    open(json_path, 'w', encoding='utf-8').write(json.dumps(data, indent=1, ensure_ascii=False) + '\n')
    n = sum(len(s['fields']) for s in sections.values())
    print(f'{page}: {len(sections)} sections, {n} fields -> {os.path.relpath(out_path, ROOT)}')


if __name__ == '__main__':
    main()
