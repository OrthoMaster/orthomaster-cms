"""Images WebP et scenes.json pour public/pharma-app/anatomy/ (toutes les scènes rendues dans out/<dossier>/)."""
import json, os, glob
from PIL import Image, ImageFilter, ImageChops

SRC = '/home/claude/render/out'
DST = '/home/claude/orthomaster-cms/public/pharma-app/anatomy'
RULES = '/home/claude/preview/rules.json'

# Localisation → segment (vue d'ensemble à précharger), d'après rules.json.
rules = {n['id']: n for n in json.load(open(RULES))}
FROM = {c['id']: c['visibilityRule']['childId'] for c in rules['localisation']['children']}
# Segment → zone, zone → corps entier : chaque niveau précharge les images du suivant.
FROM.update({c['id']: c['visibilityRule']['childId'] for c in rules['segment']['children']})
FROM.update({c['id']: 'corps' for c in rules['zone']['children']})


def highlight(path):
    """Structure choisie : voile bleu léger et transparent, contour bleu foncé autour (plus de bleu plein)."""
    im = Image.open(path).convert('RGBA')
    a = im.getchannel('A')
    mask = a.point(lambda v: 255 if v > 90 else 0)
    ring = ImageChops.subtract(mask.filter(ImageFilter.MaxFilter(9)), mask)
    fill = Image.new('RGBA', im.size, (63, 111, 216, 0))
    fill.putalpha(a.point(lambda v: int(v * .28)))
    edge = Image.new('RGBA', im.size, (24, 52, 130, 0))
    edge.putalpha(ring)
    fill.alpha_composite(edge)
    return fill
# Vue d'ensemble du genou, rendue avant que le script ne note les pastilles libres.
FREE_DEFAULT = {'mem-inf-gen': ['gen-pos', 'gen-glob']}
# Structures vues à travers le corps (rachis derrière le ventre ou les côtes) : point creux, trait pointillé, étiquette au bord.
# Scènes où les étiquettes se posent hors de la silhouette (demande client) : on joint le contour de l'image,
# bord gauche et droit de la partie opaque sur 40 bandes horizontales (fractions de l'image).
OUTSIDE = {'cou-cou', 'mem-inf-che', 'che-glob', 'cui-lat', 'gen-ant', 'gen-glob'}


def edges(path, n=40):
    # Ouverture morphologique : les nerfs et vaisseaux fins (quelques pixels) ne comptent pas dans la silhouette.
    a = Image.open(path).getchannel('A').point(lambda v: 255 if v > 60 else 0)
    a = a.filter(ImageFilter.MinFilter(17)).filter(ImageFilter.MaxFilter(17)).resize((200, n * 5))
    W_, H_ = a.size
    px = a.load()
    rows = []
    for k in range(n):
        xs = [x for y in range(k * 5, k * 5 + 5) for x in range(W_) if px[x, y] > 60]
        rows.append([round(min(xs) / W_, 3), round(max(xs) / W_, 3)] if xs else None)
    return rows


BEHIND = {'tronc': ['tronc-rac-bas'], 'tronc-rac-hau': ['rach-hau-thor']}

# python3 package.py [scène…] : seules ces scènes sont réencodées ; scenes.json est toujours reconstruit en entier.
import sys
ONLY = set(sys.argv[1:])
# Angle de caméra de chaque scène (az : 0 face, 180 dos, 90 côté droit/latéral, -90 médial) : l'écran s'en sert pour
# faire tourner l'image quand on passe d'une vue de face à une vue de dos ou de côté.
import re
ANGLES = {}
for sid, az, el in re.findall(r"^    '([a-z0-9-]+)': dict\([^\n]*?\baz=(-?\d+), el=(-?\d+)", open('/home/claude/render/render_all.py').read(), re.M):
    ANGLES[sid] = (int(az), int(el))
VIEW_AZ = {'front': 0, 'back': 180, 'lat': 90, 'med': -90}
for sid, view in re.findall(r"^    '([a-z0-9-]+)': \{\s*'view': '(\w+)'", open('/home/claude/render/render_genou.py').read(), re.M):
    ANGLES[sid] = (VIEW_AZ[view], 0)

# Mini-carte : silhouette (face, dos, profil droit ou gauche) et cadre de la scène sur cette silhouette (minimap.py).
MINI = json.load(open('/home/claude/render/out/mini/frames.json')) if os.path.exists('/home/claude/render/out/mini/frames.json') else {}

scenes = {}
total = 0
for meta_path in sorted(glob.glob(SRC + '/*/*.json')):
    folder = os.path.basename(os.path.dirname(meta_path))
    if folder == 'mini':
        continue
    sid = os.path.basename(meta_path)[:-5]
    meta = json.load(open(meta_path))
    os.makedirs(f'{DST}/{folder}', exist_ok=True)
    encode = not ONLY or sid in ONLY
    encode and Image.open(f'{SRC}/{folder}/{sid}.png').save(f'{DST}/{folder}/{sid}.webp', 'WEBP', quality=82, method=4)
    sc = {'img': f'{folder}/{sid}.webp', 'pills': meta['pills']}
    if sid in ANGLES:
        sc['az'], sc['el'] = ANGLES[sid]
    if sid in MINI:
        sc['mini'] = MINI[sid]
    free = meta.get('free') or FREE_DEFAULT.get(sid)
    if free:
        sc['free'] = free
    if sid in OUTSIDE:
        sc['edge'] = edges(f'{SRC}/{folder}/{sid}.png')
    if sid in BEHIND:
        sc['behind'] = BEHIND[sid]
    if sid in FROM:
        sc['from'] = FROM[sid]
    ov = {}
    for cid in meta.get('overlays', []):
        encode and highlight(f'{SRC}/{folder}/{sid}__{cid}.png').save(f'{DST}/{folder}/{sid}__{cid}.webp', 'WEBP', quality=85, method=4)
        ov[cid] = f'{folder}/{sid}__{cid}.webp'
    if ov:
        sc['overlays'] = ov
    scenes[sid] = sc

data = {
    'credit': 'Anatomie : BodyParts3D © DBCLS (CC BY-SA 2.1 JP) · Z-Anatomy (CC BY-SA 4.0)',
    'scenes': scenes,
}
json.dump(data, open(DST + '/scenes.json', 'w'), ensure_ascii=False, indent=1)
for f in glob.glob(DST + '/*/*.webp'):
    total += os.path.getsize(f)
print(len(scenes), 'scenes', round(total / 1024), 'KB')
