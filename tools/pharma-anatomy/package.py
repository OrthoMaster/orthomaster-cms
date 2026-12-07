"""Images WebP et scenes.json pour public/pharma-app/anatomy/ (toutes les scènes rendues dans out/<dossier>/)."""
import json, os, glob
from PIL import Image

SRC = '/home/claude/render/out'
DST = '/home/claude/orthomaster-cms/public/pharma-app/anatomy'
RULES = '/home/claude/preview/rules.json'

# Localisation → segment (vue d'ensemble à précharger), d'après rules.json.
rules = {n['id']: n for n in json.load(open(RULES))}
FROM = {c['id']: c['visibilityRule']['childId'] for c in rules['localisation']['children']}
# Vue d'ensemble du genou, rendue avant que le script ne note les pastilles libres.
FREE_DEFAULT = {'mem-inf-gen': ['gen-pos', 'gen-glob']}

scenes = {}
total = 0
for meta_path in sorted(glob.glob(SRC + '/*/*.json')):
    folder = os.path.basename(os.path.dirname(meta_path))
    sid = os.path.basename(meta_path)[:-5]
    meta = json.load(open(meta_path))
    os.makedirs(f'{DST}/{folder}', exist_ok=True)
    Image.open(f'{SRC}/{folder}/{sid}.png').save(f'{DST}/{folder}/{sid}.webp', 'WEBP', quality=82, method=6)
    sc = {'img': f'{folder}/{sid}.webp', 'pills': meta['pills']}
    free = meta.get('free') or FREE_DEFAULT.get(sid)
    if free:
        sc['free'] = free
    if sid in FROM:
        sc['from'] = FROM[sid]
    ov = {}
    for cid in meta.get('overlays', []):
        Image.open(f'{SRC}/{folder}/{sid}__{cid}.png').save(f'{DST}/{folder}/{sid}__{cid}.webp', 'WEBP', quality=80, method=6)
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
