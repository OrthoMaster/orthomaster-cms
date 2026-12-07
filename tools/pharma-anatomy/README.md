# Rendus anatomiques de l'écran Pharma (Que choisir ? › Localisation)

Images de `public/pharma-app/anatomy/` et leur `scenes.json`, rendues depuis Z-Anatomy (dérivé de BodyParts3D).

Sources (à citer, licences CC BY-SA) :
- BodyParts3D © The Database Center for Life Science — CC BY-SA 2.1 JP
- Z-Anatomy — CC BY-SA 4.0 (modèles glTF repris de github.com/nqwrc/3d-anatomy, `public/models/*.glb`)

Étapes :
1. Récupérer les `.glb` (skeletal, joints, muscular, nervous, cardiovascular) dans `/home/claude/za-models/`.
2. Les décompresser (Draco) : `npm i @gltf-transform/core @gltf-transform/extensions draco3dgltf`, puis
   `node undraco.mjs skeletal joints muscular nervous cardiovascular` → `*.plain.glb`.
3. Blender en module Python (`pip install bpy`) : `python3 render_genou.py <scènes…> --overlays`
   (fond 48 échantillons, calques bleus 16 ; ~1 min par fond sur CPU).
4. `python3 package.py` : WebP + `scenes.json` dans `public/pharma-app/anatomy/`.

Une scène = une vue caméra (face, dos, médiale, latérale), les familles de structures visibles, et pour chaque
choix de `rules.json` (childId) les structures à surligner. La place des pastilles est calculée en projetant
le centre de ces structures sur l'image.

Attention : certaines structures ont un parent dans les modèles (artère poplitée → artère fémorale…) ;
`load()` les détache en gardant leur place avant de supprimer le reste.
