"""Rendu des scènes Genou (jambe droite) depuis Z-Anatomy / BodyParts3D.

Usage : python3 render_genou.py <scene>... [--overlays]
Écrit dans out/genou/ : <scene>.png (fond), <scene>__<childId>.png (structure seule, en bleu),
et out/genou/<scene>.json (position des pastilles, en fraction de l'image).
"""
import bpy, bmesh, mathutils, math, sys, json, os
from bpy_extras.object_utils import world_to_camera_view

OUT = '/home/claude/render/out/genou'
os.makedirs(OUT, exist_ok=True)
S = '.r'
RES = 1100

# Tout ce qui peut apparaître autour du genou, par famille.
GROUPS = {
    'bone': ['Femur', 'Tibia', 'Fibula', 'Patella'],
    'cart': ['Medial meniscus', 'Lateral meniscus'],
    'lig': ['Superficial part of tibial collateral ligament', 'Deep part of tibial collateral ligament', 'Fibular collateral ligament',
            'Anterior cruciate ligament', 'Posterior cruciate ligament', 'Medial patellar retinaculum', 'Lateral patellar retinaculum',
            'Oblique popliteal ligament', 'Arcuate popliteal ligament', 'Iliotibial tract'],
    'tendon': ['Sartorius muscle', 'Gracilis muscle', 'Semitendinosus muscle'],
    'mus': ['Semimembranosus muscle', 'Medial head of gastrocnemius', 'Lateral head of gastrocnemius', 'Vastus medialis muscle',
            'Vastus lateralis muscle', 'Rectus femoris muscle', 'Popliteus muscle', 'Long head of biceps femoris', 'Short head of biceps femoris'],
    'fat': ['Infrapatellar fat pad'],
    'bursa': ['Suprapatellar bursa'],
    'nerve': ['Tibial nerve', 'Common fibular nerve'],
    'artery': ['Popliteal artery'],
    'vein': ['Popliteal vein'],
    'capsule': ['Articular capsule of knee joint'],
}
COLORS = {  # couleur, rugosité, opacité
    'bone': ('EDE3CF', .6, 1), 'cart': ('BFD8EE', .35, 1), 'lig': ('F1F1F4', .35, 1), 'tendon': ('D9806F', .45, .4),
    'mus': ('C8605A', .5, .12), 'fat': ('F3D27A', .5, .8), 'bursa': ('F3D27A', .5, .35), 'nerve': ('F2C94C', .4, 1), 'artery': ('D2473F', .4, 1),
    'vein': ('4F6FB8', .4, 1), 'capsule': ('E8E6F0', .5, .25),
}

# Bande autour de l'interligne (mètres) : pour ne prendre que la partie utile d'un long muscle ou d'un os.
NEAR = (-.07, .07)
LOW = (-.10, -.015)

# Scènes : vue, familles à masquer ou à rendre plus transparentes, et cibles (childId de rules.json → parties).
SCENES = {
    'mem-inf-gen': {
        'view': 'front', 'hide': ['capsule', 'artery', 'vein'],
        'pills': {'gen-ant': [('Patella', None)], 'gen-med': [('Superficial part of tibial collateral ligament', None)],
                  'gen-lat': [('Fibular collateral ligament', None)], 'gen-pos': 'top', 'gen-glob': 'bottom'},
        'overlays': False,
    },
    'gen-ant': {
        'view': 'front', 'hide': ['capsule', 'artery', 'vein', 'nerve'],
        # Une teinte douce par choix ; points écartés : ailerons côté latéral, fémoro-patellaire côté médial.
        'tint': {'Medial patellar retinaculum': ('8FD9B6', .85), 'Lateral patellar retinaculum': ('8FD9B6', .85),
                 'Patella': ('F3C9A8', 1), 'Femur': ('CDBDEB', 1), 'Infrapatellar fat pad': ('F3D27A', .9)},
        'anchors': {'memi-gean-1': [('Lateral patellar retinaculum', None)],
                    'memi-gean-3': [('Medial patellar retinaculum', (.0, .04))], 'memi-gean-4': [('Infrapatellar fat pad', (-.008, -.002))],
                    'memi-gean-2': [('Patella', (.012, .033))]},
        'targets': {
            'memi-gean-1': [('Medial patellar retinaculum', None), ('Lateral patellar retinaculum', None)],
            'memi-gean-2': [('Patella', None)],
            'memi-gean-3': [('Femur', (-.0, .05))],
            'memi-gean-4': [('Infrapatellar fat pad', None)],
        },
    },
    'gen-pos': {
        'view': 'back', 'hide': ['capsule', 'fat'],
        'targets': {
            'memi-gepo-1': [('Popliteus muscle', None)],
            'memi-gepo-2': [('Medial head of gastrocnemius', NEAR), ('Lateral head of gastrocnemius', NEAR)],
            'memi-gepo-3': [('Popliteal artery', NEAR), ('Popliteal vein', NEAR), ('Tibial nerve', NEAR)],
            'memi-gepo-4': [('Oblique popliteal ligament', None), ('Arcuate popliteal ligament', None)],
        },
    },
    'gen-med': {
        'view': 'med', 'hide': ['capsule', 'artery', 'vein', 'fat'],
        'targets': {
            'memi-geme-1': [('Superficial part of tibial collateral ligament', None), ('Deep part of tibial collateral ligament', None)],
            'memi-geme-2': [('Semimembranosus muscle', NEAR), ('Oblique popliteal ligament', None)],
            'memi-geme-3': [('Sartorius muscle', LOW), ('Gracilis muscle', LOW), ('Semitendinosus muscle', LOW)],
            'memi-geme-4': [('Medial meniscus', None)],
        },
    },
    'gen-lat': {
        'view': 'lat', 'hide': ['capsule', 'artery', 'vein', 'fat'],
        'targets': {
            'memi-gela-1': [('Fibular collateral ligament', None)],
            'memi-gela-2': [('Arcuate popliteal ligament', None), ('Popliteus muscle', NEAR)],
            'memi-gela-3': [('Iliotibial tract', NEAR)],
            'memi-gela-4': [('Long head of biceps femoris', NEAR), ('Short head of biceps femoris', NEAR), ('Fibula', (-.08, 0))],
        },
    },
    'gen-glob': {
        'view': 'front', 'hide': ['mus', 'tendon', 'artery', 'vein', 'nerve', 'fat'], 'bone_alpha': .3,
        'tint': {'Anterior cruciate ligament': ('F29DB4', 1), 'Posterior cruciate ligament': ('B9A6EA', 1),
                 'Medial meniscus': ('8FC8EE', 1), 'Lateral meniscus': ('8FC8EE', 1), 'Suprapatellar bursa': ('F3D27A', .7)},
        # LCA pris à son attache fémorale (haut, côté latéral), LCP à son attache tibiale (bas) ; cartilage sur l'interligne médial.
        'anchors': {'memi-gegl-1': [('Anterior cruciate ligament', (.012, .025))], 'memi-gegl-2': [('Posterior cruciate ligament', (-.017, -.008))],
                    'memi-gegl-3': [('Medial meniscus', None)]},
        'targets': {
            'memi-gegl-1': [('Anterior cruciate ligament', None)],
            'memi-gegl-2': [('Posterior cruciate ligament', None)],
            'memi-gegl-3': [('Femur', (0, .035)), ('Tibia', (-.03, 0))],
            'memi-gegl-4': [('Suprapatellar bursa', None), ('Articular capsule of knee joint', None)],
        },
    },
}

args = [a for a in sys.argv[1:] if not a.startswith('--')]
want_overlays = '--overlays' in sys.argv


def hx(h):
    return tuple((int(h[i:i + 2], 16) / 255) ** 2.2 for i in (0, 2, 4))


def material(name, hexcol, rough, alpha):
    m = bpy.data.materials.new(name)
    m.use_nodes = True
    b = m.node_tree.nodes['Principled BSDF']
    b.inputs['Base Color'].default_value = (*hx(hexcol), 1)
    b.inputs['Roughness'].default_value = rough
    b.inputs['Alpha'].default_value = alpha
    return m


def load():
    bpy.ops.wm.read_factory_settings(use_empty=True)
    for m in ['skeletal', 'joints', 'muscular', 'nervous', 'cardiovascular']:
        bpy.ops.import_scene.gltf(filepath=f'/home/claude/za-models/{m}.plain.glb')
    keep = {n + S: g for g, names in GROUPS.items() for n in names}
    # Certaines structures sont rattachées à un parent (artère poplitée → artère fémorale…) :
    # on les détache en gardant leur place avant de supprimer le reste, sinon elles se déplacent.
    for o in bpy.data.objects:
        if o.name in keep and o.parent:
            mw = o.matrix_world.copy()
            o.parent = None
            o.matrix_world = mw
    for o in list(bpy.data.objects):
        if o.type == 'MESH' and o.name not in keep:
            bpy.data.objects.remove(o, do_unlink=True)
    for o in bpy.data.objects:
        if o.type == 'MESH':
            o['grp'] = keep[o.name]
    missing = [k for k in keep if k not in bpy.data.objects]
    if missing:
        print('MISSING', missing)


def world_verts(o):
    mw = o.matrix_world
    return [mw @ v.co for v in o.data.vertices]


def knee_center():
    f = world_verts(bpy.data.objects['Femur' + S])
    t = world_verts(bpy.data.objects['Tibia' + S])
    fz = min(v.z for v in f)
    tz = max(v.z for v in t)
    low = [v for v in f if v.z < fz + .05]
    cx = sum(v.x for v in low) / len(low)
    cy = sum(v.y for v in low) / len(low)
    return mathutils.Vector((cx, cy, (fz + tz) / 2))


def clipped_copy(o, band, center):
    """Copie de l'objet réduite à une bande de hauteur autour de l'interligne."""
    me = o.data.copy()
    bm = bmesh.new()
    bm.from_mesh(me)
    mw = o.matrix_world
    kill = [v for v in bm.verts if not (band[0] <= (mw @ v.co).z - center.z <= band[1])]
    # Rien dans la bande : on garde la structure entière plutôt qu'un calque vide.
    if len(kill) < len(bm.verts):
        bmesh.ops.delete(bm, geom=kill, context='VERTS')
    bm.to_mesh(me)
    bm.free()
    c = bpy.data.objects.new(o.name + '.clip', me)
    c.matrix_world = o.matrix_world
    bpy.context.scene.collection.objects.link(c)
    return c


def setup_camera(view, center, az=0):
    # Avant du corps : côté de la rotule. Médial : vers la ligne médiane (x = 0).
    pat = sum(world_verts(bpy.data.objects['Patella' + S]), mathutils.Vector()) / len(bpy.data.objects['Patella' + S].data.vertices)
    front = 1 if pat.y > center.y else -1
    med = 1 if center.x < 0 else -1
    d = {'front': (0, front, 0), 'back': (0, -front, 0), 'med': (med, 0, 0), 'lat': (-med, 0, 0)}[view]
    if az:  # rotation depuis la vue de base, vers le côté latéral pour az > 0
        a = math.radians(az)
        lat = mathutils.Vector((-med, 0, 0))
        d = tuple(mathutils.Vector(d) * math.cos(a) + lat * math.sin(a))
    cam = bpy.data.cameras.new('cam')
    cam.type = 'ORTHO'
    cam.ortho_scale = .30
    co = bpy.data.objects.new('cam', cam)
    bpy.context.scene.collection.objects.link(co)
    co.location = center + mathutils.Vector(d) * 1.5
    co.rotation_euler = (center - co.location).to_track_quat('-Z', 'Y').to_euler()
    bpy.context.scene.camera = co
    # Lumière accrochée à la caméra : toujours en haut à gauche de l'image.
    sun = bpy.data.lights.new('sun', 'SUN')
    sun.energy = 3.4
    so = bpy.data.objects.new('sun', sun)
    bpy.context.scene.collection.objects.link(so)
    so.parent = co
    so.rotation_euler = (math.radians(-35), math.radians(-30), 0)
    w = bpy.data.worlds.new('w')
    w.use_nodes = True
    bg = w.node_tree.nodes['Background']
    bg.inputs['Strength'].default_value = .9
    bg.inputs['Color'].default_value = (1, 1, 1, 1)
    bpy.context.scene.world = w
    return co


def render(path, samples):
    sc = bpy.context.scene
    sc.render.engine = 'CYCLES'
    sc.cycles.device = 'CPU'
    sc.cycles.samples = samples
    sc.cycles.use_denoising = True
    sc.render.film_transparent = True
    sc.render.resolution_x = RES
    sc.render.resolution_y = RES
    sc.view_settings.view_transform = 'Standard'
    sc.render.filepath = path
    bpy.ops.render.render(write_still=True)


def anchor(parts, center, cam):
    pts = []
    for name, band in parts:
        o = bpy.data.objects[name + S]
        vs = world_verts(o)
        if band:
            inside = [v for v in vs if band[0] <= v.z - center.z <= band[1]]
            if inside:
                vs = inside
            else:
                print('EMPTY BAND', name, band)
        pts += vs
    c = sum(pts, mathutils.Vector()) / len(pts)
    p = world_to_camera_view(bpy.context.scene, cam, c)
    return [round(p.x, 4), round(1 - p.y, 4)]


load()
center = knee_center()
print('center', center)
for sid in args:
    sc = SCENES[sid]
    # Matériaux de base de la scène.
    mats = {g: material(f'{sid}-{g}', *COLORS[g]) for g in COLORS}
    if sc.get('bone_alpha'):
        mats['bone'] = material(f'{sid}-bone-a', COLORS['bone'][0], .6, sc['bone_alpha'])
    for o in bpy.data.objects:
        if o.type != 'MESH' or o.name.endswith('.clip'):
            continue
        o.hide_render = o['grp'] in sc.get('hide', []) or (o['grp'] == 'bursa' and sid != 'gen-glob')
        o.data.materials.clear()
        t = (sc.get('tint') or {}).get(o.name[:-len(S)])
        o.data.materials.append(material(f'{sid}-t-{o.name}', t[0], .45, t[1]) if t else mats[o['grp']])
    cam = setup_camera(sc['view'], center, sc.get('az', 0))
    render(f'{OUT}/{sid}.png', 48)

    meta = {'pills': {}}
    targets = sc.get('targets') or {k: v for k, v in sc['pills'].items() if isinstance(v, list)}
    for cid, parts in targets.items():
        meta['pills'][cid] = anchor((sc.get('anchors') or {}).get(cid, parts), center, cam)
    for cid, v in (sc.get('pills') or {}).items():
        if v == 'top':
            meta['pills'][cid] = [.5, .1]
        elif v == 'bottom':
            meta['pills'][cid] = [.5, .9]

    # Calques de sélection : la structure seule, en bleu, sans ce qui la cache.
    if want_overlays and sc.get('targets'):
        sel = material(f'{sid}-sel', '3F6FD8', .35, 1)
        meta['overlays'] = []
        for cid, parts in sc['targets'].items():
            for o in bpy.data.objects:
                if o.type == 'MESH':
                    o.hide_render = True
            clips = []
            for name, band in parts:
                o = bpy.data.objects[name + S]
                t = clipped_copy(o, band, center) if band else o
                if band:
                    clips.append(t)
                t.hide_render = False
                t.data.materials.clear()
                t.data.materials.append(sel)
            render(f'{OUT}/{sid}__{cid}.png', 16)
            meta['overlays'].append(cid)
            for c in clips:
                bpy.data.objects.remove(c, do_unlink=True)
    json.dump(meta, open(f'{OUT}/{sid}.json', 'w'))
    for o in [o for o in bpy.data.objects if o.type in ('CAMERA', 'LIGHT')]:
        bpy.data.objects.remove(o, do_unlink=True)
    print('scene', sid, meta)
