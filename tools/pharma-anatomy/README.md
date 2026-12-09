# Rendus anatomiques de l'écran Pharma (Que choisir ? › Localisation)

Images de `public/pharma-app/anatomy/` et leur `scenes.json`, rendues depuis Z-Anatomy (dérivé de BodyParts3D).

Sources (à citer, licences CC BY-SA) :
- BodyParts3D © The Database Center for Life Science — CC BY-SA 2.1 JP
- Z-Anatomy — CC BY-SA 4.0 (modèles glTF repris de github.com/nqwrc/3d-anatomy, `public/models/*.glb`)

Étapes :
1. Récupérer les `.glb` (skeletal, joints, muscular, nervous, cardiovascular) dans `/home/claude/za-models/`.
2. Les décompresser (Draco) : `npm i @gltf-transform/core @gltf-transform/extensions draco3dgltf`, puis
   `node undraco.mjs skeletal joints muscular nervous cardiovascular` → `*.plain.glb`.
3. Blender en module Python (`pip install bpy`) :
   - genou : `python3 render_genou.py <scènes…> --overlays` (premier lot, gardé tel quel) ;
   - reste du corps : `python3 render_all.py --all --skip-done` ou `python3 render_all.py <scènes…>`.
     Fond en Cycles (20 échantillons, peu de rebonds, débruité, ~1 à 3 min sur CPU),
     calques bleus en Workbench (quelques secondes).
4. `python3 package.py` : WebP + `scenes.json` dans `public/pharma-app/anatomy/`.

Une scène (`SCENES` dans `render_all.py`) = un angle de vue (`az` depuis l'avant vers la droite du corps, `el` en hauteur),
les structures à cadrer (`focus`), et pour chaque choix de `rules.json` (childId) les structures à surligner.
Une partie de structure : `(nom, (axe, a, b)…)`, axe `u`/`f`/`m` = fraction le long du haut, de l'avant, du côté médial ;
`z` = hauteur en mètres autour du centre. Seul ce qui touche la boîte autour du `focus` est rendu ; `hide` (regex)
retire en plus ce qui gêne (rétinaculums, main le long de la cuisse…). Côté droit uniquement (les objets `.l` sont retirés). La place des pastilles est calculée en projetant
le centre de ces structures sur l'image.

Attention : certaines structures ont un parent dans les modèles (artère poplitée → artère fémorale…) ;
`load()` les détache en gardant leur place avant de supprimer le reste.
