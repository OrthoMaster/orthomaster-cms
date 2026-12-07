"""Images WebP et scenes.json pour public/pharma-app/anatomy/."""
import json, os, glob
from PIL import Image
SRC = '/home/claude/render/out/genou'
DST = '/home/claude/orthomaster-cms/public/pharma-app/anatomy'
os.makedirs(DST + '/genou', exist_ok=True)
FREE = {'mem-inf-gen': ['gen-pos', 'gen-glob']}
FROM = {k: 'mem-inf-gen' for k in ['gen-ant', 'gen-pos', 'gen-med', 'gen-lat', 'gen-glob']}
scenes = {}
for meta_path in sorted(glob.glob(SRC + '/*.json')):
    sid = os.path.basename(meta_path)[:-5]
    meta = json.load(open(meta_path))
    Image.open(f'{SRC}/{sid}.png').save(f'{DST}/genou/{sid}.webp', 'WEBP', quality=82, method=6)
    sc = {'img': f'genou/{sid}.webp', 'pills': meta['pills']}
    if sid in FREE: sc['free'] = FREE[sid]
    if sid in FROM: sc['from'] = FROM[sid]
    ov = {}
    for cid in meta.get('overlays', []):
        Image.open(f'{SRC}/{sid}__{cid}.png').save(f'{DST}/genou/{sid}__{cid}.webp', 'WEBP', quality=80, method=6)
        ov[cid] = f'genou/{sid}__{cid}.webp'
    if ov: sc['overlays'] = ov
    scenes[sid] = sc
data = {
    'credit': 'Anatomie : BodyParts3D © DBCLS (CC BY-SA 2.1 JP) · Z-Anatomy (CC BY-SA 4.0)',
    'scenes': scenes,
}
json.dump(data, open(DST + '/scenes.json', 'w'), ensure_ascii=False, indent=1)
tot = sum(os.path.getsize(f) for f in glob.glob(DST + '/genou/*'))
print(len(scenes), 'scenes', round(tot / 1024), 'KB')
