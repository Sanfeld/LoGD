"""
Systematic smoke test: every module active, the admin account allowed to open
any URL (its allowednavs is set before each request), then:
  1. the main game pages (fire the modules' hooks),
  2. every module's own pages (runmodule.php?module=X and links inside it, depth 2),
  3. every registered random event (specialinc forced, then the place it happens).
Results: per-module list of Application Errors and PHP warnings from the error log.
"""
import os, re, sys, json, subprocess, collections, time
import requests
from bs4 import BeautifulSoup

BASE = sys.argv[1].rstrip('/')
OUT = sys.argv[2]
LOG = '/tmp/php-errors.log'
ONLY = set(sys.argv[3].split(',')) if len(sys.argv) > 3 and sys.argv[3] else None

AVOID = re.compile(r'(logout|op=quit|quit=|delete|suicide|uninstall|deactivate|op=del\b|op=del&|wipe|'
                   r'reset|purge|truncate|dragon\.php|op=remove|charrestore|op=save&|rawsql|op=kill|'
                   r'op=ban|op=dk|op=resetall|op=uninst|op=fire|clan\.php\?op=withdraw|login\.php)', re.I)


def sql(q):
    subprocess.run(['mariadb', '-uroot', 'lotgd', '-e', q], check=False, capture_output=True)


def php_serialize(urls):
    parts = []
    for u in urls:
        b = u.encode('utf-8')
        parts.append(f's:{len(b)}:"{u}";b:1;')
    return f'a:{len(urls)}:{{{"".join(parts)}}}'


def reset_player():
    sql("UPDATE accounts SET alive=1, hitpoints=maxhitpoints, turns=20, gold=5000, gems=50, "
        "specialinc='', specialmisc='', restorepage='village.php', location='Degolburg', "
        "playerfights=3, boughtroomtoday=0, badguy='', companions='' WHERE login='Admin'")


def allow(url):
    s = php_serialize([url]).replace("'", "''")
    sql(f"UPDATE accounts SET allowednavs='{s}' WHERE login='Admin'")


session = requests.Session()
session.get(BASE + '/index.php', timeout=60)
# Use a throwaway TEST install only: this script activates every module and edits the database.
session.post(BASE + '/login.php', data={'name': os.environ.get('LOTGD_ADMIN', 'Admin'), 'password': os.environ['LOTGD_ADMIN_PASSWORD']}, timeout=60)

results = collections.defaultdict(lambda: {'apperror': [], 'warnings': collections.Counter(), 'pages': 0})
log_pos = 0


def read_log():
    global log_pos
    with open(LOG, 'r', errors='replace') as fh:
        fh.seek(log_pos)
        data = fh.read()
        log_pos = fh.tell()
    return data


def attribute(text, fallback):
    mods = re.findall(r'/modules/([A-Za-z0-9_]+)(?:\.php|/)', text)
    return mods[0] if mods else fallback


def get(url, owner):
    allow(url)
    try:
        r = session.get(BASE + '/' + url, timeout=90)
        text = r.text
    except Exception as e:
        results[owner]['apperror'].append(f'{url}: TIMEOUT {e}')
        return ''
    title = re.search(r'<title>(.*?)</title>', text, re.S)
    title = title.group(1) if title else ''
    if r.status_code >= 500 or 'Application Error' in title:
        m = re.search(r'Application Error\s*</h1>\s*(.*?)(<style|<div|$)', text, re.S)
        detail = ' '.join(re.sub(r'<[^>]+>', ' ', m.group(1) if m else text[:600]).split())[:260]
        culprit = attribute(text, owner)
        results[culprit]['apperror'].append(f'{url}: {detail}')
    results[owner]['pages'] += 1
    import html as _html
    for w in re.findall(r'PHP (?:Warning|Notice|Deprecated): .{0,300}? at \d+', _html.unescape(re.sub(r'<[^>]+>', '', text))):
        culprit = attribute(w, owner)
        results[culprit]['warnings'][w[:240]] += 1
    for line in read_log().splitlines():
        if 'PHP ' not in line:
            continue
        msg = re.sub(r'^\[[^\]]*\]\s*', '', line)
        culprit = attribute(msg, owner)
        results[culprit]['warnings'][msg[:240]] += 1
    return text


def module_links(text, module):
    soup = BeautifulSoup(text, 'html.parser')
    out = []
    for a in soup.find_all('a', href=True):
        h = a['href'].strip()
        if h.startswith('/'):
            h = h[1:]
        if f'module={module}' not in h or not h.startswith('runmodule.php'):
            continue
        if AVOID.search(h):
            continue
        h = re.sub(r'&c=[0-9\-]+', '', h)
        out.append(h)
    return list(dict.fromkeys(out))


read_log()  # skip old log content
reset_player()

# 1. main pages
core = ['village.php', 'forest.php', 'inn.php', 'gardens.php', 'bank.php', 'stables.php', 'weapons.php',
        'armor.php', 'train.php', 'healer.php', 'graveyard.php', 'hof.php', 'list.php', 'news.php', 'prefs.php',
        'superuser.php', 'lodge.php', 'gypsy.php', 'rock.php', 'mercenarycamp.php', 'clan.php', 'pvp.php',
        'bio.php?char=1', 'inn.php?op=bartender', 'inn.php?op=converse', 'forest.php?op=search',
        'village.php', 'newday.php']
if not ONLY:
    for u in core:
        get(u, '_core_pages')
        reset_player()

# 2. module pages
mods = subprocess.run(['mariadb', '-uroot', 'lotgd', '-N', '-e', 'SELECT modulename FROM modules WHERE active=1 ORDER BY modulename'],
                      capture_output=True, text=True).stdout.split()
evts = subprocess.run(['mariadb', '-uroot', 'lotgd', '-N', '-e', 'SELECT modulename, event_type FROM module_event_hooks'],
                      capture_output=True, text=True).stdout.splitlines()
if ONLY:
    mods = [m for m in mods if m in ONLY]
start = time.time()
for i, m in enumerate(mods):
    reset_player()
    seen = set()
    frontier = [f'runmodule.php?module={m}']
    for depth in range(3):
        nxt = []
        for u in frontier[:6]:
            if u in seen:
                continue
            seen.add(u)
            text = get(u, m)
            reset_player()
            nxt += module_links(text, m)
        frontier = [u for u in nxt if u not in seen]
    if i % 50 == 0:
        print(f'{i}/{len(mods)} modules, {time.time()-start:.0f}s', flush=True)

# 3. events
place = {'forest': 'forest.php', 'village': 'village.php', 'inn': 'inn.php', 'graveyard': 'graveyard.php',
         'travel': 'runmodule.php?module=cities&op=travel', 'darkalley': 'village.php', 'gardens': 'gardens.php'}
for line in evts:
    m, typ = line.split('\t')
    if ONLY and m not in ONLY:
        continue
    if typ not in place:
        continue
    reset_player()
    sql(f"UPDATE accounts SET specialinc='module:{m}' WHERE login='Admin'")
    text = get(place[typ], m)
    # one step into the event, if it offers a choice
    soup = BeautifulSoup(text, 'html.parser')
    for a in soup.find_all('a', href=True):
        h = a['href'].lstrip('/')
        if ('op=' in h or 'action=' in h) and not AVOID.search(h) and h.split('?')[0] == place[typ].split('?')[0]:
            get(re.sub(r'&c=[0-9\-]+', '', h), m)
            break

out = {k: {'apperror': v['apperror'], 'warnings': dict(v['warnings']), 'pages': v['pages']} for k, v in results.items()}
json.dump(out, open(OUT, 'w'), indent=1)
bad = {k: v for k, v in out.items() if v['apperror']}
print(f'done: {sum(v["pages"] for v in out.values())} pages; modules with fatal errors: {len(bad)}; '
      f'modules with warnings: {sum(1 for v in out.values() if v["warnings"])}')
