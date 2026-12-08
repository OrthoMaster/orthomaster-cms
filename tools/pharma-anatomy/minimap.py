"""Mini-carte d'orientation : silhouettes au trait du corps (face, dos, profils) et, pour chaque scène,
le cadre de la caméra reporté sur la silhouette la plus proche de son angle de vue.

Écrit out/mini/<vue>.png (silhouettes) et out/mini/frames.json :
  { scène: { "v": "face"|"dos"|"droit"|"gauche", "box": [x0, y0, x1, y1] (fractions de l'image de la silhouette),
             "top": true si vue de dessus } }
"""
import bpy, mathutils, math, json, os, re, sys
from bpy_extras.object_utils import world_to_camera_view

sys.argv = ['x', '--noop']
exec(open('/home/claude/render/render_all.py').read().split('# ---------------------------------------------------------------- boucle')[0])

OUT = '/home/claude/render/out/mini'
os.makedirs(OUT, exist_ok=True)
load()
scene_setup()
axes = world_axes()
lateral = -axes['m']


def view_dir(az, el=0):
    a, e = math.radians(az), math.radians(el)
    d = (axes['f'] * math.cos(a) + lateral * math.sin(a)) * math.cos(e) + axes['u'] * math.sin(e)
    return d.normalized()


def basis(d, top=False):
    up = axes['f'] if top else axes['u']
    right = up.cross(d).normalized()
    return right, d.cross(right).normalized()


# ---- silhouettes : tout le corps, les deux côtés, os + muscles (le contour du corps)
body = [o for o in bpy.data.objects if o.type == 'MESH' and o['fam'] in ('bone', 'mus', 'tendon')]
pts = []
for o in body:
    pts += [o.matrix_world @ mathutils.Vector(c) for c in o.bound_box]
VIEWS = {'face': 0, 'dos': 180, 'droit': 90, 'gauche': -90}
W, H = 220, 520
sil = {}
for name, az in VIEWS.items():
    d = view_dir(az)
    right, up = basis(d)
    xs = [p.dot(right) for p in pts]
    ys = [p.dot(up) for p in pts]
    zs = [p.dot(d) for p in pts]
    c = right * (min(xs) + max(xs)) / 2 + up * (min(ys) + max(ys)) / 2 + d * (min(zs) + max(zs)) / 2
    height = (max(ys) - min(ys)) * 1.04
    cam = bpy.data.cameras.new('mini')
    cam.type = 'ORTHO'
    cam.ortho_scale = height  # la plus grande dimension de l'image (la hauteur)
    cam.clip_end = 20
    co = bpy.data.objects.new('mini-' + name, cam)
    bpy.context.scene.collection.objects.link(co)
    co.location = c + d * 4
    co.rotation_euler = mathutils.Matrix((right, up, d)).transposed().to_euler()
    sil[name] = (co, right, up, d)
    s = bpy.context.scene
    s.camera = co
    s.render.resolution_x, s.render.resolution_y = W, H
    for o in bpy.data.objects:
        if o.type == 'MESH':
            o.hide_render = o not in body
    s.render.engine = 'BLENDER_WORKBENCH'
    sh = s.display.shading
    sh.light = 'FLAT'
    sh.color_type = 'SINGLE'
    sh.single_color = (1, 1, 1)
    s.render.film_transparent = True
    s.render.filepath = f'{OUT}/{name}-mask.png'
    bpy.ops.render.render(write_still=True)


def nearest_view(az):
    a = ((az + 180) % 360) - 180
    return min(VIEWS, key=lambda k: abs(((a - VIEWS[k] + 180) % 360) - 180))


def project(view, center, span, top):
    co, right, up, d = sil[view]
    s = bpy.context.scene
    s.render.resolution_x, s.render.resolution_y = W, H
    h = span / 2
    # Vue de dessus : la profondeur du cadre devient la hauteur sur la silhouette de face (le pied).
    corners = [center + right * sx * h + up * sy * h for sx in (-1, 1) for sy in (-1, 1)]
    if top:
        corners = [center + right * sx * h + up * sy * h * .35 for sx in (-1, 1) for sy in (-1, 1)]
    uv = [world_to_camera_view(s, co, p) for p in corners]
    x0, x1 = min(p.x for p in uv), max(p.x for p in uv)
    y0, y1 = 1 - max(p.y for p in uv), 1 - min(p.y for p in uv)
    return [round(max(0, x0), 4), round(max(0, y0), 4), round(min(1, x1), 4), round(min(1, y1), 4)]


frames = {}
# ---- scènes de render_all : même calcul de cadre que camera()
for sid, sc in SCENES.items():
    fpts = points(sc['focus'], mathutils.Vector(), axes)
    az, el = sc.get('az', 0), sc.get('el', 0)
    d = view_dir(az, el)
    top = abs(el) > 60
    right, up = basis(d, top)
    xs = [p.dot(right) for p in fpts]
    ys = [p.dot(up) for p in fpts]
    zs = [p.dot(d) for p in fpts]
    center = right * (min(xs) + max(xs)) / 2 + up * (min(ys) + max(ys)) / 2 + d * (min(zs) + max(zs)) / 2
    span = max(max(xs) - min(xs), max(ys) - min(ys)) * sc.get('pad', 1.35)
    view = 'face' if top else nearest_view(az)
    frames[sid] = {'v': view, 'box': project(view, center, span, top)}
    if top:
        frames[sid]['top'] = True

# ---- genou (render_genou.py) : centre de l'interligne, cadre de 0,30 m
f = wverts(obj('Femur'))
t = wverts(obj('Tibia'))
fz, tz = min(v.z for v in f), max(v.z for v in t)
low = [v for v in f if v.z < fz + .05]
knee = mathutils.Vector((sum(v.x for v in low) / len(low), sum(v.y for v in low) / len(low), (fz + tz) / 2))
gsrc = open('/home/claude/render/render_genou.py').read()
for sid, view in re.findall(r"^    '([a-z0-9-]+)': \{\s*'view': '(\w+)'", gsrc, re.M):
    az = {'front': 0, 'back': 180, 'lat': 90, 'med': -90}[view]
    frames[sid] = {'v': nearest_view(az), 'box': project(nearest_view(az), knee, .30, False)}

json.dump(frames, open(f'{OUT}/frames.json', 'w'), indent=0)
print('FRAMES', len(frames))
