"""Rendu des scènes anatomiques (côté droit) depuis Z-Anatomy / BodyParts3D.

Usage : python3 render_all.py <scène>... | --all [--skip-done]
Écrit dans out/<dossier>/ : <scène>.png (fond, Cycles), <scène>__<childId>.png (structure seule, en bleu, Workbench)
et <scène>.json (place des pastilles en fraction de l'image, liste des calques).

Une partie de structure s'écrit (nom, filtre...) ; un filtre est (axe, a, b) :
  u / f / m : fraction de la structure elle-même le long du haut, de l'avant, du côté médial (0 → 1) ;
  z : hauteur en mètres par rapport au centre de la scène.
"""
import bpy, bmesh, mathutils, math, sys, json, os, re
from bpy_extras.object_utils import world_to_camera_view

ROOT = '/home/claude/render/out'
RES = 1000
MODELS = ['skeletal', 'joints', 'muscular', 'nervous', 'cardiovascular']

# ---------------------------------------------------------------- scènes
# Zone de la main pendante (main, poignet, bas de l'avant-bras, des deux côtés) : tout ce dont le centre y tombe est
# retiré, quel que soit son nom (capsules des doigts, ligaments du carpe, branches nerveuses…). Les noms ne suffisent pas.
HAND_CUT = [n + side for side in ('.r', '.l') for n in ['Distal phalanx of third finger of hand', 'Distal phalanx of first finger of hand',
            'Capitate bone', 'First metacarpal bone', 'Fifth metacarpal bone']] + \
           [(n + side, ('u', 0, .35)) for side in ('.r', '.l') for n in ['Radius', 'Ulna']]
HAND = r'digit|finger|thenar|wrist|thumb|of hand|carpi|pollicis|digitorum superficialis|digitorum profundus|^radius|^ulna|metacarpal|capitate|hamate|lunate bone|scaphoid|trapezium|trapezoid|triquetrum|pisiform|palmar|brachioradialis|pronator|supinator'
P = lambda *names: list(names)
ribs = ['First', 'Second', 'Third', 'Fourth', 'Fifth', 'Sixth', 'Seventh', 'Eighth', 'Ninth', 'Tenth', 'Eleventh', 'Twelfth']
fing = ['second', 'third', 'fourth', 'fifth']
V = lambda *ids: ['Vertebra ' + i for i in ids]

SCENES = {
    # ===== Corps entier et zones (les deux côtés du corps)
    'corps': dict(dir='corps', az=0, el=0, both=True, mus=.25, pad=1.12, margin=.05,
        focus=['Vertebra C3', 'Calcaneus', 'Hip bone', 'Clavicle', 'Distal phalanx of third finger of hand'],
        pills={'tronc': ['Body of sternum'], 'mem-sup': [('Humerus', ('u', .3, .6))], 'mem-inf': [('Femur.l', ('u', .3, .6))]}),  # jambe gauche du sujet : fait pendant au membre supérieur (côté droit)
    'tronc': dict(dir='corps', az=30, el=5, both=True, mus=.25, hide=HAND, margin=.1,
        focus=['Vertebra C3', 'Hip bone', 'Clavicle', 'First rib', 'Twelfth rib'],
        pills={'tronc-rac-hau': [('Body of sternum', ('u', .6, 1))], 'tronc-rac-bas': ['Vertebra L3'],
               'tronc-abd': [('Rectus abdominis muscle', ('u', .3, .6))], 'tronc-bas': [('Hip bone', ('u', .5, 1))]}),
    'mem-sup': dict(dir='corps', az=20, el=0, both=True, hide=r'^Skull|cranium', mus=.25, margin=.08,
        focus=['Clavicle', 'Scapula', 'Humerus', 'Radius', 'Distal phalanx of third finger of hand'],
        pills={'mem-sup-epa': ['Articular capsule of glenohumeral joint'], 'mem-sup-cou': [('Humerus', ('u', 0, .08))],
               'mem-sup-poi': ['Capitate bone'], 'mem-sup-doi': ['Middle phalanx of third finger of hand']}),
    'mem-inf': dict(dir='corps', az=20, el=0, mus=.25, hide=HAND, margin=.06,
        focus=[('Hip bone', ('u', 0, .6)), 'Femur', 'Tibia', 'Calcaneus', 'Distal phalanx of first finger of foot'],
        pills={'mem-inf-cui': [('Femur', ('u', .4, .7))], 'mem-inf-gen': ['Patella'], 'mem-inf-che': [('Tibia', ('u', 0, .15))],
               'mem-inf-pie': ['Navicular bone']}),
    # ===== Tronc haut
    'tronc-rac-hau': dict(dir='tronc', az=35, el=8, focus=V('C3', 'T12') + ['Manubrium of sternum', 'Clavicle', 'First rib', 'Twelfth rib'],
        pills={'rach-hau-cerv': ['Vertebra C5'], 'rach-hau-thor': ['Vertebra T7'], 'rach-hau-cote': ['Sixth rib'], 'rach-hau-clav': ['Body of sternum']}),
    'rach-hau-cerv': dict(dir='tronc', az=90, el=0, focus=['Atlas (C1)', 'Vertebra C7', 'First rib'], nerves=True,
        targets={'tronc-cerv-1': P('Roots of brachial plexus', 'Superior trunk of brachial plexus', 'Middle trunk of brachial plexus', 'Inferior trunk of brachial plexus'),
                 'tronc-cerv-2': P('Sternocleidomastoid muscle', 'Scalenus anterior muscle', 'Scalenus medius muscle', 'Scalenus posterior muscle'),
                 'tronc-cerv-3': P('Atlas (C1)', 'Axis (C2)'),
                 'tronc-cerv-4': V('C3', 'C4', 'C5', 'C6', 'C7')}),
    'rach-hau-thor': dict(dir='tronc', az=180, el=0, focus=V('C7', 'L1'),
        targets={'tronc-thor-1': V('T1', 'T2', 'T3', 'T4', 'T5', 'T6', 'T7', 'T8', 'T9', 'T10', 'T11', 'T12'),
                 'tronc-thor-2': V('T12', 'L1') + ['Intervertebral disc T12-L1'],
                 'tronc-thor-3': V('C7', 'T1') + ['Intervertebral disc C7-T1']}),
    'rach-hau-cote': dict(dir='tronc', az=45, el=5, focus=[r + ' rib' for r in ribs] + ['Body of sternum', 'Vertebra T6'],
        targets={'tronc-cote-1': [r + ' rib' for r in ribs[4:8]],
                 'tronc-cote-2': P('Radiate ligament of head of rib', 'Costotransverse ligament'),
                 'tronc-cote-3': ['Costal cartilage of %s rib' % r.lower() for r in ribs[1:7]]}),
    'rach-hau-clav': dict(dir='tronc', az=0, el=5, focus=['Clavicle', 'Manubrium of sternum', 'Body of sternum', ('Scapula', ('u', .8, 1))],
        targets={'tronc-clav-1': P('Clavicle'),
                 'tronc-clav-2': P('Acromioclavicular ligament', 'Articular capsule of acromioclavicular joint'),
                 'tronc-clav-3': P('Anterior sternoclavicular ligament', 'Articular capsule of sternoclavicular joint'),
                 'tronc-clav-4': P('Manubrium of sternum', 'Body of sternum', 'Xiphoid process')}),
    # ===== Rachis bas
    'tronc-rac-bas': dict(dir='tronc', az=180, el=5, focus=V('L1', 'L5') + ['Sacrum', 'Hip bone'],
        pills={'rach-bas-lomb': ['Vertebra L3'], 'rach-bas-l5': ['Intervertebral disc L5-S1'], 'rach-bas-dou': [('Sciatic nerve', ('u', .75, 1))]}, nerves=True),
    'rach-bas-lomb': dict(dir='tronc', az=180, el=5, focus=V('L1', 'L5'), mus=.25,
        targets={'tronc-lomb-1': V('L1', 'L2', 'L3', 'L4', 'L5'),
                 'tronc-lomb-2': P('Quadratus lumborum muscle', 'Iliocostalis lumborum muscle', 'Multifidus lumborum muscle')}),
    'rach-bas-l5': dict(dir='tronc', az=180, el=10, focus=V('L4') + ['Sacrum'], nerves=True,
        targets={'tronc-rach-1': V('L5') + [('Sacrum', ('u', .75, 1))],
                 'tronc-rach-2': [('Multifidus lumborum muscle', ('z', -.04, .04)), 'Iliolumbar ligament'],
                 'tronc-rach-3': P('Intervertebral disc L5-S1')}),
    'rach-bas-dou': dict(hide=HAND, dir='tronc', az=90, el=0, focus=['Hip bone', ('Femur', ('u', .45, 1))], nerves=True,
        targets={'tronc-doul-1': P('Sciatic nerve'),
                 'tronc-doul-2': P('Lateral femoral cutaneous nerve', 'Gluteus medius muscle'),
                 'tronc-doul-3': P('Femoral nerve', 'Obturator nerve')}),
    # ===== Abdomen
    'tronc-abd': dict(hide=HAND, dir='tronc', az=0, el=5, focus=['Hip bone', 'Vertebra L1', 'Tenth rib', 'Xiphoid process'], mus=.3,
        pills={'abd-abd': ['Rectus abdominis muscle'], 'abd-mat': ['Pubic symphysis']}),
    'abd-abd': dict(hide=HAND, dir='tronc', az=0, el=5, focus=['Hip bone', 'Vertebra L1', 'Tenth rib', 'Xiphoid process'], mus=.3,
        targets={'tronc-abdo-1': P('Linea alba'),
                 'tronc-abdo-2': [('Linea alba', ('u', .7, 1)), ('Rectus abdominis muscle', ('u', .7, 1))],
                 'tronc-abdo-3': [('Linea alba', ('u', .35, .6)), ('Rectus abdominis muscle', ('u', .35, .6))],
                 'tronc-abdo-4': P('Inguinal ligament')}),
    'abd-mat': dict(hide=HAND, dir='tronc', az=0, el=5, focus=['Hip bone', 'Sacrum'],
        targets={'tronc-mate-1': P('Pubic symphysis', 'Interpubic disc')}),
    # ===== Bassin
    'tronc-bas': dict(dir='tronc', az=20, el=5, focus=['Hip bone', 'Sacrum'],
        pills={'bas-os': [('Hip bone', ('u', .55, 1))], 'bas-sac': ['Sacrum']}),
    'bas-os': dict(hide=HAND, dir='tronc', az=0, el=5, focus=['Hip bone', 'Sacrum', ('Femur', ('u', .85, 1))], vessels=True, nerves=True,
        targets={'tronc-os-1': P('Anterior sacro-iliac ligament', 'Interosseous sacro-iliac ligament'),
                 'tronc-os-2': P('Pubic symphysis', 'Interpubic disc'),
                 'tronc-os-3': [('Hip bone', ('u', 0, .4), ('m', .55, 1), ('f', .45, 1))],
                 'tronc-os-4': [('Femoral artery', ('u', .8, 1)), ('Femoral vein', ('u', .8, 1)), 'Inguinal ligament']}),
    'bas-sac': dict(dir='tronc', az=180, el=5, focus=['Sacrum', 'Coccyx', 'Hip bone'],
        targets={'tronc-sacc-1': P('Posterior sacro-iliac ligament', 'Interosseous sacro-iliac ligament'),
                 'tronc-sacc-2': P('Coccyx'),
                 'tronc-sacc-3': P('Sacrum')}),
    # ===== Épaule
    'mem-sup-epa': dict(dir='membre-sup', az=0, el=5, focus=['Clavicle', 'Scapula', ('Humerus', ('u', .7, 1))], vessels=True,
        pills={'epa-cla': ['Clavicle'], 'epa-epa': ['Articular capsule of glenohumeral joint'], 'epa-scap': [('Scapula', ('u', 0, .6))], 'epa-creu': ['Axillary artery']}),
    'epa-cla': dict(dir='membre-sup', az=0, el=20, focus=['Clavicle', 'Manubrium of sternum', ('Scapula', ('u', .8, 1))],
        targets={'mems-clav-1': [('Clavicle', ('m', 0, .33))], 'mems-clav-2': [('Clavicle', ('m', .33, .66))],
                 'mems-clav-3': [('Clavicle', ('m', .66, 1))],
                 'mems-clav-4': P('Anterior sternoclavicular ligament', 'Articular capsule of sternoclavicular joint')}),
    'epa-epa': dict(dir='membre-sup', az=20, el=5, focus=[('Scapula', ('m', 0, .5)), ('Humerus', ('u', .7, 1)), ('Clavicle', ('m', 0, .5))], mus=.2,
        targets={'mems-epa-1': P('Articular capsule of glenohumeral joint'),
                 'mems-epa-2': P('Acromioclavicular ligament', 'Articular capsule of acromioclavicular joint'),
                 'mems-epa-3': P('Supraspinatus muscle', 'Infraspinatus muscle', 'Subscapularis muscle', 'Teres minor muscle'),
                 'mems-epa-4': [('Humerus', ('u', .86, 1))]}),
    'epa-scap': dict(dir='membre-sup', az=150, el=10, focus=['Scapula', ('Humerus', ('u', .8, 1))],
        targets={'mems-scap-1': P('Glenoid labrum'), 'mems-scap-2': [('Scapula', ('u', 0, .7))],
                 'mems-scap-3': [('Scapula', ('u', .82, 1), ('m', 0, .45))], 'mems-scap-4': [('Scapula', ('f', .86, 1))]}),
    'epa-creu': dict(dir='membre-sup', az=20, el=-10, focus=['Clavicle', ('Humerus', ('u', .6, 1)), 'First rib', 'Fourth rib'], vessels=True, nerves=True,
        targets={'mems-creu-1': P('Superior trunk of brachial plexus', 'Middle trunk of brachial plexus', 'Inferior trunk of brachial plexus', 'Posterior cord of brachial plexus'),
                 'mems-creu-2': P('Axillary artery', 'Axillary vein'),
                 'mems-creu-3': P('Right subclavian artery', 'Right subclavian vein', 'Scalenus anterior muscle'),
                 'mems-creu-4': P('Pectoralis minor muscle')}),
    # ===== Coude / avant-bras
    'mem-sup-cou': dict(dir='membre-sup', az=0, el=0, focus=[('Humerus', ('u', 0, .4)), 'Radius', 'Ulna'],
        pills={'cou-cou': [('Humerus', ('u', 0, .08))], 'cou-bra': [('Radius', ('u', .3, .7)), ('Ulna', ('u', .3, .7))]}),
    # Vue de dos (bras droit) : olécrane et nerf ulnaire sont en arrière. Sans muscles ; os, ligaments et nerfs.
    'cou-cou': dict(dir='membre-sup', az=180, el=0, mus=0, nerves=True,
        # Épicondyle latéral vert d'eau, épitrochlée (médial) lavande, olécrane pêche, tête radiale + ligament annulaire rose.
        ptint=[(('Humerus', ('u', 0, .1), ('m', 0, .4)), '8FD9B6'), (('Humerus', ('u', 0, .14), ('m', .55, 1)), 'B9A6EA'),
               (('Ulna', ('u', .85, 1)), 'F3C9A8'), (('Radius', ('u', .92, 1)), 'F29DB4')],
        tint=[(r'^annular ligament of radius', 'F29DB4', .9)], focus=[('Humerus', ('u', 0, .25)), ('Ulna', ('u', .7, 1)), ('Radius', ('u', .75, 1))],
        targets={'mems-cou-1': [('Humerus', ('u', 0, .1), ('m', 0, .4))], 'mems-cou-2': [('Humerus', ('u', 0, .1), ('m', .6, 1))],
                 'mems-cou-3': [('Ulna', ('u', .88, 1)), ('Ulnar nerve', ('z', -.04, .04))],
                 'mems-cou-4': ['Annular ligament of radius', ('Radius', ('u', .9, 1))]}),
    'cou-bra': dict(dir='membre-sup', az=0, el=0, focus=['Radius', 'Ulna'], mus=.3,
        targets={'mems-bra-1': P('Flexor carpi radialis', 'Palmaris longus muscle', 'Humero-ulnar head of flexor digitorum superficialis', 'Humeral head of flexor carpi ulnaris'),
                 'mems-bra-2': P('Extensor digitorum', 'Extensor carpi radialis brevis', 'Extensor carpi radialis longus', 'Humeral head of extensor carpi ulnaris'),
                 'mems-bra-3': [('Radius', ('u', .25, .75)), ('Ulna', ('u', .25, .75))]}),
    # ===== Poignet-main
    'mem-sup-poi': dict(ligs=False, hide=r'retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-sup', az=0, el=0, focus=[('Radius', ('u', 0, .2)), 'Third metacarpal bone', 'Scaphoid bone', 'Hamate bone'],
        pills={'poi-poi': [('Radius', ('u', 0, .06)), ('Ulna', ('u', 0, .06))], 'poi-car': ['Capitate bone'], 'poi-met': ['Third metacarpal bone']}),
    'poi-poi': dict(hide=r'aponeurosis|tendon|sheath|digitorum|pollicis|indicis|carpi', dir='membre-sup', az=30, el=0,
        # Une teinte douce par choix : radius pêche, ulna + disque lavande, rétinaculum des extenseurs vert d'eau, des fléchisseurs rose.
        tint=[(r'^radius', 'F3C9A8', 1), (r'^ulna|articular disc of distal radio-ulnar', 'CDBDEB', 1),
              (r'extensor retinaculum', '8FD9B6', .55), (r'flexor retinaculum', 'F29DB4', .18)], focus=[('Radius', ('u', 0, .18)), ('Ulna', ('u', 0, .18)), 'Capitate bone', 'Scaphoid bone'],
        targets={'mems-poi-1': [('Radius', ('u', 0, .07))], 'mems-poi-2': [('Ulna', ('u', 0, .07)), 'Articular disc of distal radio-ulnar joint'],
                 'mems-poi-3': P('Extensor retinaculum of wrist'), 'mems-poi-4': ['Flexor retinaculum of wrist', ('Median nerve', ('z', -.03, .03))]}),
    'poi-car': dict(ligs=False, hide=r'retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-sup', az=180, el=0, pad=1.75, focus=['Scaphoid bone', 'Hamate bone', 'Lunate bone', 'Trapezium bone', 'Capitate bone', 'Flexor retinaculum of wrist'],
        targets={'mems-car-1': P('Scaphoid bone'), 'mems-car-2': P('Lunate bone', 'Triquetrum bone'),
                 'mems-car-3': P('Trapezium bone', 'Capitate bone', 'Hamate bone'), 'mems-car-4': P('Flexor retinaculum of wrist')}),
    'poi-met': dict(ligs=False, hide=r'retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-sup', az=180, el=0, focus=['%s metacarpal bone' % x for x in ['First', 'Second', 'Third', 'Fourth', 'Fifth']],
        targets={'mems-met-1': [('%s metacarpal bone' % x, ('u', .75, 1)) for x in ['Second', 'Third', 'Fourth', 'Fifth']],
                 'mems-met-2': [('%s metacarpal bone' % x, ('u', .3, .7)) for x in ['Second', 'Third', 'Fourth', 'Fifth']],
                 'mems-met-3': [('%s metacarpal bone' % x, ('u', 0, .25)) for x in ['Second', 'Third', 'Fourth', 'Fifth']],
                 'mems-met-4': P('First metacarpal bone')}),
    # ===== Doigts
    'mem-sup-doi': dict(ligs=False, hide=r'retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-sup', az=0, el=0, focus=['First metacarpal bone', 'Distal phalanx of third finger of hand', 'Distal phalanx of fifth finger of hand', 'Distal phalanx of first finger of hand'],
        pills={'doi-pou': ['Proximal phalanx of first finger of hand'], 'doi-lng': ['Middle phalanx of third finger of hand']}),
    'doi-pou': dict(ligs=False, hide=r'retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-sup', az=100, el=0, mus=0, bone=.22, samples=64,
        # Rayon du pouce plein, le reste de la main en transparence.
        tint=[(r'^trapezium bone|^first metacarpal|of first finger of hand', 'EDE3CF', 1)], focus=['Trapezium bone', 'First metacarpal bone', 'Distal phalanx of first finger of hand'],
        targets={'mems-pou-1': ['Trapezium bone', ('First metacarpal bone', ('u', .8, 1))],
                 'mems-pou-2': [('First metacarpal bone', ('u', 0, .2)), ('Proximal phalanx of first finger of hand', ('u', .8, 1))],
                 'mems-pou-3': [('Proximal phalanx of first finger of hand', ('u', 0, .2)), ('Distal phalanx of first finger of hand', ('u', .75, 1))],
                 'mems-pou-4': P('Proximal phalanx of first finger of hand', 'Distal phalanx of first finger of hand')},
        anchors={'mems-pou-4': [('Distal phalanx of first finger of hand', ('u', 0, .45))]}),
    'doi-lng': dict(ligs=False, hide=r'retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-sup', az=180, el=0, focus=[('%s metacarpal bone' % x, ('u', 0, .3)) for x in ['Second', 'Fifth']] + ['Distal phalanx of third finger of hand'],
        targets={'mems-lng-1': [('%s metacarpal bone' % x.capitalize(), ('u', 0, .2)) for x in fing] + [('Proximal phalanx of %s finger of hand' % x, ('u', .8, 1)) for x in fing],
                 'mems-lng-2': [('Proximal phalanx of %s finger of hand' % x, ('u', 0, .2)) for x in fing] + [('Middle phalanx of %s finger of hand' % x, ('u', .75, 1)) for x in fing],
                 'mems-lng-3': [('Middle phalanx of %s finger of hand' % x, ('u', 0, .25)) for x in fing] + [('Distal phalanx of %s finger of hand' % x, ('u', .7, 1)) for x in fing],
                 'mems-lng-4': ['%s phalanx of %s finger of hand' % (p, x) for p in ['Proximal', 'Middle', 'Distal'] for x in fing]},
        # Points posés chacun sur un doigt (pas entre les doigts) ; la zone surlignée reste sur les quatre.
        anchors={'mems-lng-1': [('Third metacarpal bone', ('u', 0, .08)), ('Proximal phalanx of third finger of hand', ('u', .92, 1))],
                 'mems-lng-2': [('Proximal phalanx of second finger of hand', ('u', 0, .08)), ('Middle phalanx of second finger of hand', ('u', .92, 1))],
                 'mems-lng-3': [('Middle phalanx of fourth finger of hand', ('u', 0, .08)), ('Distal phalanx of fourth finger of hand', ('u', .92, 1))],
                 'mems-lng-4': [('Middle phalanx of fifth finger of hand', ('u', .3, .7))]}),
    # ===== Cuisse
    'mem-inf-cui': dict(hide=HAND, dir='membre-inf', az=0, el=0, focus=['Femur'], mus=.3,
        pills={'cui-ant': [('Rectus femoris muscle', ('u', .3, .7))], 'cui-med': [('Adductor longus', ('u', .2, .6))],
               'cui-lat': [('Iliotibial tract', ('z', -.05, .05))], 'cui-pos': 'top'}),
    'cui-ant': dict(hide=HAND, dir='membre-inf', az=0, el=0, focus=['Femur'], mus=.3, nerves=True,
        targets={'memi-quad-1': P('Rectus femoris muscle'), 'memi-quad-2': P('Vastus lateralis muscle'),
                 'memi-quad-3': P('Vastus medialis muscle'), 'memi-quad-4': P('Vastus intermedius muscle', 'Femoral nerve')}),
    'cui-med': dict(hide=HAND, dir='membre-inf', az=-90, el=0, focus=['Femur', ('Hip bone', ('u', 0, .5))], mus=.3, nerves=True,
        targets={'memi-add-1': P('Adductor longus', 'Adductor brevis', 'Adductor magnus'), 'memi-add-2': P('Gracilis muscle'),
                 'memi-add-3': [('Iliacus muscle', ('u', 0, .5)), ('Psoas major', ('u', 0, .4))],
                 'memi-add-4': P('Obturator nerve', 'Anterior branch of obturator nerve', 'Posterior branch of obturator nerve')}),
    'cui-lat': dict(hide=HAND, dir='membre-inf', az=90, el=0, focus=['Femur', ('Hip bone', ('u', .3, 1))], mus=.3, nerves=True,
        tint=[(r'^iliotibial tract|^tensor fasciae latae', '8FD9B6', .85), (r'^vastus lateralis', 'F3B9A0', .6),
              (r'lateral femoral intermuscular septum', 'B9A6EA', .8)],
        # Points étagés le long de la cuisse.
        anchors={'memi-abd-1': [('Iliotibial tract', ('u', .55, .7))], 'memi-abd-2': [('Vastus lateralis muscle', ('u', .35, .5))],
                 'memi-abd-3': [('Lateral femoral cutaneous nerve', ('u', .75, .9))], 'memi-abd-4': [('Lateral femoral intermuscular septum', ('u', .1, .25))]},
        targets={'memi-abd-1': P('Iliotibial tract', 'Tensor fasciae latae'), 'memi-abd-2': P('Vastus lateralis muscle'),
                 'memi-abd-3': P('Lateral femoral cutaneous nerve'), 'memi-abd-4': P('Lateral femoral intermuscular septum')}),
    'cui-pos': dict(hide=HAND, dir='membre-inf', az=180, el=0, focus=['Femur', ('Hip bone', ('u', 0, .5))], mus=.3, nerves=True,
        targets={'memi-pos-1': P('Long head of biceps femoris', 'Short head of biceps femoris'),
                 'memi-pos-2': P('Semitendinosus muscle', 'Semimembranosus muscle'),
                 'memi-pos-3': [('Hip bone', ('u', 0, .22), ('f', 0, .45))], 'memi-pos-4': P('Sciatic nerve')}),
    # ===== Cheville - jambe
    'mem-inf-che': dict(dir='membre-inf', az=30, el=0, focus=['Tibia', 'Fibula', 'Talus', 'Calcaneus'],
        pills={'che-lat': [('Fibula', ('u', 0, .08))], 'che-med': [('Tibia', ('u', 0, .06))], 'che-glob': ['Talus'],
               'che-pos': ['Calcaneal tendon'], 'che-jam': [('Tibia', ('u', .4, .7))]}),
    'che-lat': dict(dir='membre-inf', az=90, el=0, focus=[('Fibula', ('u', 0, .2)), 'Talus', 'Calcaneus', 'Fifth metatarsal bone'],
        targets={'memi-chela-1': P('Lateral talocalcaneal ligament', 'Posterior tibiofibular ligament'),
                 'memi-chela-2': [('Fibula', ('u', 0, .07))],
                 'memi-chela-3': [('Fibularis longus muscle', ('z', -.08, .08)), ('Fibularis brevis muscle', ('z', -.08, .08))],
                 'memi-chela-4': [('Fifth metatarsal bone', ('f', 0, .3))]}),
    'che-med': dict(dir='membre-inf', az=-90, el=0, focus=[('Tibia', ('u', 0, .2)), 'Talus', 'Calcaneus', 'Navicular bone'], nerves=True,
        # LCM vert d'eau, tibia pêche, tibial postérieur lavande, rétinaculum des fléchisseurs rose (nerf tibial reste jaune).
        tint=[(r'^tibiocalcaneal ligament|^tibionavicular ligament|^anterior tibiotalar|^posterior tibiotalar', '8FD9B6', 1), (r'^tibia\.', 'F3C9A8', 1),
              (r'^tibialis posterior', 'B9A6EA', .8), (r'flexor retinaculum of ankle', 'F29DB4', .45)],
        targets={'memi-cheme-1': P('Tibiocalcaneal ligament', 'Tibionavicular ligament'),
                 'memi-cheme-2': [('Tibia', ('u', 0, .06))],
                 'memi-cheme-3': [('Tibialis posterior muscle', ('z', -.08, .06))],
                 'memi-cheme-4': ['Flexor retinaculum of ankle', ('Tibial nerve', ('z', -.05, .04))]}),
    'che-pos': dict(dir='membre-inf', az=180, el=0, focus=[('Tibia', ('u', 0, .25)), 'Talus', 'Calcaneus'],
        targets={'memi-chepo-1': P('Calcaneal tendon'), 'memi-chepo-2': P('Subtendinous calcaneal bursa', 'Subcutaneous calcaneal bursa'),
                 'memi-chepo-3': [('Talus', ('f', 0, .25))], 'memi-chepo-4': [('Flexor hallucis longus', ('z', -.08, .04))]}),
    'che-glob': dict(hide=r'tendon|retinaculum|extensor|flexor|fibularis|tibialis', dir='membre-inf', az=20, el=0, focus=[('Tibia', ('u', 0, .2)), ('Fibula', ('u', 0, .2)), 'Talus', 'Calcaneus'], bone=.35, mus=0,
        # Les os du choix en plein, chacun sa teinte ; le reste du pied reste transparent.
        tint=[(r'^tibia\.', 'F3C9A8', .95), (r'^talus', 'B9A6EA', 1), (r'^calcaneus', '8FD9B6', .9),
              (r'tibiofibular ligament', 'F29DB4', 1), (r'talocalcaneal interosseous', '8FD9B6', 1)], samples=48,
        # Talo-crurale sur l'interligne côté malléole médiale, dôme talien au sommet du talus : sinon les deux points se confondent.
        anchors={'memi-cheglo-1': [('Tibia', ('u', 0, .05), ('m', .7, 1))], 'memi-cheglo-4': [('Talus', ('u', .8, 1), ('m', 0, .5))]},
        targets={'memi-cheglo-1': [('Tibia', ('u', 0, .05)), ('Talus', ('u', .6, 1))],
                 'memi-cheglo-2': [('Talus', ('u', 0, .4)), ('Calcaneus', ('u', .6, 1)), 'Talocalcaneal interosseous ligament'],
                 'memi-cheglo-3': P('Anterior tibiofibular ligament', 'Posterior tibiofibular ligament'),
                 'memi-cheglo-4': [('Talus', ('u', .65, 1))]}),
    'che-jam': dict(dir='membre-inf', az=45, el=0, focus=['Tibia', 'Fibula'], mus=.3,
        targets={'memi-cheja-1': P('Tibialis anterior muscle', 'Extensor digitorum longus'),
                 'memi-cheja-2': P('Fibularis longus muscle', 'Fibularis brevis muscle'),
                 'memi-cheja-3': P('Soleus muscle', 'Medial head of gastrocnemius', 'Lateral head of gastrocnemius'),
                 'memi-cheja-4': [('Tibia', ('u', .2, .8)), ('Fibula', ('u', .2, .8))]}),
    # ===== Pied
    'mem-inf-pie': dict(hide=r'^tibia|^fibula|retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-inf', az=0, el=90, focus=['Calcaneus', 'Talus', 'Distal phalanx of first finger of foot', 'Fifth metatarsal bone'],
        pills={'pie-arr': ['Calcaneus'], 'pie-med': ['Navicular bone'], 'pie-hal': ['Proximal phalanx of first finger of foot'], 'pie-ort': ['Proximal phalanx of third finger of foot']}),
    'pie-arr': dict(dir='membre-inf', az=-90, el=0, focus=['Calcaneus', 'Talus'],
        targets={'memi-piar-1': P('Calcaneus'), 'memi-piar-2': [('Plantar aponeurosis', ('f', 0, .4))],
                 'memi-piar-3': [('Calcaneus', ('u', 0, .25))], 'memi-piar-4': P('Subtendinous calcaneal bursa')}),
    'pie-med': dict(hide=r'^tibia|^fibula|retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-inf', az=0, el=90, focus=['Talus', 'Navicular bone', 'Cuboid bone', '%s metatarsal bone' % 'First', '%s metatarsal bone' % 'Fifth'],
        targets={'memi-pime-1': ['Talonavicular ligament', 'Calcaneocuboid ligament', ('Navicular bone', ('f', 0, .4)), ('Cuboid bone', ('f', 0, .35))],
                 'memi-pime-2': ['Dorsal tarsometatarsal ligaments'] + [(c + ' cuneiform bone', ('f', .7, 1)) for c in ['Medial', 'Intermediate', 'Lateral']],
                 'memi-pime-3': ['Metatarsal interosseous ligaments', ('Third metatarsal bone', ('f', .3, .7))],
                 'memi-pime-4': P('Navicular bone')}),
    'pie-hal': dict(hide=r'retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens|(second|third|fourth|fifth) finger of foot|interphalangeal joints of foot|interphalangeal ligaments of foot|metatarsophalangeal joints', dir='membre-inf', az=-90, el=10,
        focus=[('First metatarsal bone', ('f', .3, 1)), 'Distal phalanx of first finger of foot', 'Sesamoid bones of foot'],
        # Points d'ancrage distincts : sinon IP et phalanges tombent au même endroit.
        anchors={'memi-piha-1': [('First metatarsal bone', ('f', .9, 1)), ('Proximal phalanx of first finger of foot', ('f', 0, .1))],
                 'memi-piha-2': ['Sesamoid bones of foot'],
                 'memi-piha-3': [('Proximal phalanx of first finger of foot', ('f', .9, 1)), ('Distal phalanx of first finger of foot', ('f', 0, .15))],
                 'memi-piha-4': [('Distal phalanx of first finger of foot', ('f', .5, 1))]},
        targets={'memi-piha-1': [('First metatarsal bone', ('f', .8, 1)), ('Proximal phalanx of first finger of foot', ('f', 0, .2))],
                 'memi-piha-2': P('Sesamoid bones of foot'),
                 'memi-piha-3': [('Proximal phalanx of first finger of foot', ('f', .8, 1)), ('Distal phalanx of first finger of foot', ('f', 0, .3)), 'Articular capsule of interphalangeal joint of great toe'],
                 'memi-piha-4': P('Proximal phalanx of first finger of foot', 'Distal phalanx of first finger of foot')}),
    'pie-ort': dict(hide=r'^tibia|^fibula|retinaculum|aponeurosis|tendon|extensor|flexor|lumbrical|interosse|abductor|adductor|opponens', dir='membre-inf', az=0, el=90, focus=[('%s metatarsal bone' % x.capitalize(), ('f', .6, 1)) for x in fing] + ['Distal phalanx of %s finger of foot' % x for x in fing],
        targets={'memi-pior-1': [('%s metatarsal bone' % x.capitalize(), ('f', .85, 1)) for x in fing] + [('Proximal phalanx of %s finger of foot' % x, ('f', 0, .2)) for x in fing],
                 'memi-pior-2': [('Proximal phalanx of %s finger of foot' % x, ('f', .8, 1)) for x in fing] + ['Middle phalanx of %s finger of foot' % x for x in fing],
                 'memi-pior-3': ['%s phalanx of %s finger of foot' % (p, x) for p in ['Proximal', 'Middle', 'Distal'] for x in fing],
                 'memi-pior-4': ['%s phalanx of %s finger of foot' % (p, x) for p in ['Middle', 'Distal'] for x in fing]}),
}

# ---------------------------------------------------------------- familles et matières
HEART = re.compile(r'atrium|ventric|valve|cusp|heart|coronary|papillary|chordae|trabecul|aorta|pulmonary|vena cava|brachiocephalic|carotid|jugular|cerebr|vertebral artery|vertebral vein', re.I)


def family(src, name):
    low = name.lower()
    if src == 'skeletal':
        return 'cart' if re.search(r'cartilage|disc|nucleus', low) else 'bone'
    if src == 'joints':
        if re.search(r'menisc|disc|nucleus|cartilage|labrum', low): return 'cart'
        if 'bursa' in low or 'sheath' in low: return 'bursa'
        if 'retinaculum' in low: return 'retina'
        if 'capsule' in low: return 'capsule'
        if 'fat pad' in low: return 'fat'
        return 'lig'
    if src == 'muscular':
        if re.search(r'fascia|sheath|septum|bursa', low): return 'hidden'
        if 'retinaculum' in low: return 'retina'
        if re.search(r'tendon|aponeurosis|tract|linea alba', low): return 'tendon'
        return 'mus'
    if src == 'nervous':
        return 'nerve'
    if src == 'cardiovascular':
        if HEART.search(name): return 'hidden'
        return 'vein' if 'vein' in low else 'artery'
    return 'hidden'


COLORS = {'bone': ('EDE3CF', .6, 1), 'cart': ('BFD8EE', .35, 1), 'lig': ('F1F1F4', .35, 1), 'tendon': ('EEEAE6', .4, 1), 'retina': ('F1F1F4', .4, .25),
          'mus': ('C8605A', .5, .12), 'nerve': ('F2C94C', .4, 1), 'artery': ('D2473F', .4, 1), 'vein': ('4F6FB8', .4, 1),
          'capsule': ('E8E6F0', .5, .2), 'bursa': ('F3D27A', .5, .35), 'fat': ('F3D27A', .5, .8), 'hidden': ('FFFFFF', .5, 0)}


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


# ---------------------------------------------------------------- chargement
def load():
    bpy.ops.wm.read_factory_settings(use_empty=True)
    for m in MODELS:
        before = set(bpy.data.objects)
        bpy.ops.import_scene.gltf(filepath=f'/home/claude/za-models/{m}.plain.glb')
        for o in set(bpy.data.objects) - before:
            o['src'] = m
    # Tout détacher en gardant la place : supprimer ou masquer un parent ne doit rien déplacer.
    for o in bpy.data.objects:
        if o.parent:
            mw = o.matrix_world.copy()
            o.parent = None
            o.matrix_world = mw
    for o in list(bpy.data.objects):
        if o.type != 'MESH':
            bpy.data.objects.remove(o, do_unlink=True)
            continue
        o['fam'] = family(o['src'], o.name)
        o['left'] = o.name.endswith('.l')
    VERTS.clear()


VERTS = {}


def obj(name):
    o = bpy.data.objects.get(name) or bpy.data.objects.get(name + '.r')
    if o is None:
        raise KeyError(name)
    return o


def wverts(o):
    if o.name not in VERTS:
        mw = o.matrix_world
        VERTS[o.name] = [mw @ v.co for v in o.data.vertices]
    return VERTS[o.name]


def spec(s):
    return (s, ()) if isinstance(s, str) else (s[0], s[1:])


def keep_mask(o, filters, center, axes):
    vs = wverts(o)
    ok = [True] * len(vs)
    for ax, a, b in filters:
        if ax == 'z':
            vals = [v.z - center.z for v in vs]
            lo, hi = a, b
        else:
            d = axes[ax]
            vals = [v.dot(d) for v in vs]
            mn, mx = min(vals), max(vals)
            lo, hi = mn + (mx - mn) * a, mn + (mx - mn) * b
        ok = [k and lo <= x <= hi for k, x in zip(ok, vals)]
    if not any(ok):
        print('EMPTY FILTER', o.name, filters)
        return [True] * len(vs)
    return ok


def points(specs, center, axes):
    pts = []
    for s in specs:
        name, filters = spec(s)
        o = obj(name)
        vs = wverts(o)
        mask = keep_mask(o, filters, center, axes) if filters else [True] * len(vs)
        pts += [v for v, k in zip(vs, mask) if k]
    return pts


def clipped(name, filters, center, axes):
    o = obj(name)
    if not filters:
        return o, False
    mask = keep_mask(o, filters, center, axes)
    me = o.data.copy()
    bm = bmesh.new()
    bm.from_mesh(me)
    bm.verts.ensure_lookup_table()
    kill = [bm.verts[i] for i, k in enumerate(mask) if not k]
    bmesh.ops.delete(bm, geom=kill, context='VERTS')
    bm.to_mesh(me)
    bm.free()
    c = bpy.data.objects.new(o.name + '.clip', me)
    c.matrix_world = o.matrix_world
    bpy.context.scene.collection.objects.link(c)
    return c, True


# ---------------------------------------------------------------- caméra et rendu
def world_axes():
    pat = sum(wverts(obj('Patella')), mathutils.Vector()) / len(wverts(obj('Patella')))
    fem = sum(wverts(obj('Femur')), mathutils.Vector()) / len(wverts(obj('Femur')))
    front = mathutils.Vector((0, 1 if pat.y > fem.y else -1, 0))
    medial = mathutils.Vector((1 if fem.x < 0 else -1, 0, 0))  # côté droit : la ligne médiane est vers x = 0
    return {'u': mathutils.Vector((0, 0, 1)), 'f': front, 'm': medial}


def camera(sc, axes, pts):
    az, el = math.radians(sc.get('az', 0)), math.radians(sc.get('el', 0))
    lateral = -axes['m']
    d = (axes['f'] * math.cos(az) + lateral * math.sin(az)) * math.cos(el) + axes['u'] * math.sin(el)
    d.normalize()
    up = axes['f'] if abs(sc.get('el', 0)) > 60 else axes['u']
    right = up.cross(d).normalized()
    upv = d.cross(right).normalized()
    xs = [p.dot(right) for p in pts]
    ys = [p.dot(upv) for p in pts]
    zs = [p.dot(d) for p in pts]
    cx, cy, cz = (min(xs) + max(xs)) / 2, (min(ys) + max(ys)) / 2, (min(zs) + max(zs)) / 2
    center = right * cx + upv * cy + d * cz
    span = max(max(xs) - min(xs), max(ys) - min(ys)) * sc.get('pad', 1.35)
    cam = bpy.data.cameras.new('cam')
    cam.type = 'ORTHO'
    cam.ortho_scale = max(span, .06)
    cam.clip_end = 20
    co = bpy.data.objects.new('cam', cam)
    bpy.context.scene.collection.objects.link(co)
    co.location = center + d * 4
    co.rotation_euler = mathutils.Matrix((right, upv, d)).transposed().to_euler()
    bpy.context.scene.camera = co
    sun = bpy.data.lights.new('sun', 'SUN')
    sun.energy = 3.4
    so = bpy.data.objects.new('sun', sun)
    bpy.context.scene.collection.objects.link(so)
    so.parent = co
    so.rotation_euler = (math.radians(-35), math.radians(-30), 0)
    return co, center


def scene_setup():
    s = bpy.context.scene
    w = bpy.data.worlds.new('w')
    w.use_nodes = True
    bg = w.node_tree.nodes['Background']
    bg.inputs['Strength'].default_value = .9
    bg.inputs['Color'].default_value = (1, 1, 1, 1)
    s.world = w
    s.render.film_transparent = True
    s.render.resolution_x = RES
    s.render.resolution_y = RES
    s.view_settings.view_transform = 'Standard'


def render_cycles(path):
    s = bpy.context.scene
    s.render.engine = 'CYCLES'
    s.cycles.device = 'CPU'
    # Peu de rebonds : surfaces mates, éclairage direct ; le débruitage compense le petit nombre d'échantillons.
    s.cycles.samples = SAMPLES
    s.cycles.use_denoising = True
    s.cycles.max_bounces = 4
    s.cycles.diffuse_bounces = 2
    s.cycles.glossy_bounces = 1
    s.cycles.transmission_bounces = 2
    s.cycles.transparent_max_bounces = 24
    s.render.filepath = path
    bpy.ops.render.render(write_still=True)


def render_flat(path):
    s = bpy.context.scene
    s.render.engine = 'BLENDER_WORKBENCH'
    sh = s.display.shading
    sh.light = 'STUDIO'
    sh.color_type = 'SINGLE'
    sh.single_color = hx('3F6FD8')
    sh.show_specular_highlight = True
    s.render.filepath = path
    bpy.ops.render.render(write_still=True)


# ---------------------------------------------------------------- boucle
args = [a for a in sys.argv[1:] if not a.startswith('--')]
if '--all' in sys.argv:
    args = list(SCENES)
load()
scene_setup()
axes = world_axes()
for sid in args:
    sc = SCENES[sid]
    out = f"{ROOT}/{sc['dir']}"
    os.makedirs(out, exist_ok=True)
    if '--skip-done' in sys.argv and os.path.exists(f'{out}/{sid}.json'):
        continue
    for o in [o for o in bpy.data.objects if o.type in ('CAMERA', 'LIGHT') or o.name.endswith('.clip')]:
        bpy.data.objects.remove(o, do_unlink=True)
    try:
        fpts = points(sc['focus'], mathutils.Vector(), axes)
        cam, center = camera(sc, axes, fpts)
        targets = sc.get('targets') or {k: v for k, v in sc['pills'].items() if isinstance(v, list)}
        tnames = {obj(spec(s)[0]).name for parts in targets.values() for s in parts}
    except KeyError as e:
        print('MISSING', sid, e)
        continue

    col = dict(COLORS)
    if 'mus' in sc: col['mus'] = (COLORS['mus'][0], .5, sc['mus'])
    if 'bone' in sc: col['bone'] = (COLORS['bone'][0], .6, sc['bone'])
    mats = {f: material(f'{sid}-{f}', *c) for f, c in col.items()}
    # tint : [(regex, couleur, opacité)] — couleur propre à certaines structures (la première règle qui correspond l'emporte).
    tints = [(re.compile(rx, re.I), material(f'{sid}-tint{i}', hexc, .45, al)) for i, (rx, hexc, al) in enumerate(sc.get('tint', []))]
    # Ne garder que ce qui touche la boîte autour de la zone visée : rien ne s'interpose devant (vue de dessus du pied…)
    # et le rendu ne traverse pas tout le corps.
    lo = mathutils.Vector([min(p[i] for p in fpts) for i in range(3)])
    hi = mathutils.Vector([max(p[i] for p in fpts) for i in range(3)])
    margin = max(hi - lo) * sc.get('margin', .3)
    lo -= mathutils.Vector((margin,) * 3)
    hi += mathutils.Vector((margin,) * 3)
    hide_re = re.compile(sc['hide'], re.I) if sc.get('hide') else None
    cut = []
    if sc.get('hide') == HAND:
        for spec_ in HAND_CUT:
            name_ = spec_ if isinstance(spec_, str) else spec_[0]
            if bpy.data.objects.get(name_) is None:
                continue
            cp = points([spec_], mathutils.Vector(), axes)
            cut.append((mathutils.Vector([min(p[i] for p in cp) for i in range(3)]) - mathutils.Vector((.015,) * 3),
                        mathutils.Vector([max(p[i] for p in cp) for i in range(3)]) + mathutils.Vector((.015,) * 3)))
        # Une seule boîte par côté : de l'avant-bras au bout des doigts.
        boxes = {}
        for lo_, hi_ in cut:
            k = 'r' if lo_.x + hi_.x < 0 else 'l'
            if k in boxes:
                boxes[k] = (mathutils.Vector([min(boxes[k][0][i], lo_[i]) for i in range(3)]), mathutils.Vector([max(boxes[k][1][i], hi_[i]) for i in range(3)]))
            else:
                boxes[k] = (lo_, hi_)
        cut = list(boxes.values())
    for o in bpy.data.objects:
        if o.type != 'MESH':
            continue
        f = o['fam']
        bb = [o.matrix_world @ mathutils.Vector(c) for c in o.bound_box]
        outside = any(max(b[i] for b in bb) < lo[i] or min(b[i] for b in bb) > hi[i] for i in range(3))
        ctr = sum(bb, mathutils.Vector()) / 8
        in_hand = any(all(lo_[i] <= ctr[i] <= hi_[i] for i in range(3)) for lo_, hi_ in cut)
        hide = outside or in_hand or f == 'hidden' or (o['left'] and not sc.get('both')) or (f == 'mus' and col['mus'][2] == 0) or bool(hide_re and hide_re.search(o.name))
        if f in ('artery', 'vein') and not sc.get('vessels'): hide = True
        if f == 'nerve' and not sc.get('nerves'): hide = True
        if f in ('lig', 'capsule') and sc.get('ligs') is False: hide = True
        if o.name in tnames: hide = False
        o.hide_render = hide
        o.data.materials.clear()
        o.data.materials.append(next((m for rx, m in tints if rx.search(o.name)), mats[f]))
    # ptint : [(partie, couleur)] — teinte une partie d'une structure (épicondyle latéral / médial…) par couleur de sommets :
    # pas de découpe, la teinte se fond sur un ou deux millimètres au bord de la zone.
    if sc.get('ptint'):
        by_obj = {}
        for part, hexc in sc['ptint']:
            name, filters = spec(part)
            by_obj.setdefault(obj(name).name, []).append((filters, hexc))
        for oname, lst in by_obj.items():
            o = bpy.data.objects[oname]
            base = COLORS[o['fam']][0]
            cols = [hx(base)] * len(o.data.vertices)
            for filters, hexc in lst:
                c = hx(hexc)
                cols = [c if k else old for k, old in zip(keep_mask(o, filters, center, axes), cols)]
            o.data = o.data.copy()
            attr = o.data.color_attributes.new('tint', 'FLOAT_COLOR', 'POINT')
            for k, c in enumerate(cols):
                attr.data[k].color = (*c, 1)
            m = material(f'{sid}-pt-{oname}', base, .55, 1)
            nt = m.node_tree
            at = nt.nodes.new('ShaderNodeAttribute')
            at.attribute_name = 'tint'
            nt.links.new(at.outputs['Color'], nt.nodes['Principled BSDF'].inputs['Base Color'])
            o.data.materials.clear()
            o.data.materials.append(m)
    SAMPLES = sc.get('samples', 20)  # plus d'échantillons quand beaucoup d'os sont transparents (sinon grain)
    render_cycles(f'{out}/{sid}.png')

    meta = {'pills': {}, 'overlays': []}
    for cid, parts in targets.items():
        pts = points((sc.get('anchors') or {}).get(cid, parts), center, axes)
        c = sum(pts, mathutils.Vector()) / len(pts)
        p = world_to_camera_view(bpy.context.scene, cam, c)
        meta['pills'][cid] = [round(min(.97, max(.03, p.x)), 4), round(min(.97, max(.03, 1 - p.y)), 4)]
    for cid, v in (sc.get('pills') or {}).items():
        if v == 'top': meta['pills'][cid] = [.5, .1]
        elif v == 'bottom': meta['pills'][cid] = [.5, .9]
    meta['free'] = [cid for cid, v in (sc.get('pills') or {}).items() if isinstance(v, str)]

    if sc.get('targets'):
        hidden_state = {o.name: o.hide_render for o in bpy.data.objects if o.type == 'MESH'}
        for cid, parts in sc['targets'].items():
            for o in bpy.data.objects:
                if o.type == 'MESH': o.hide_render = True
            made = []
            for s in parts:
                name, filters = spec(s)
                t, is_copy = clipped(name, filters, center, axes)
                t.hide_render = False
                if is_copy: made.append(t)
            render_flat(f'{out}/{sid}__{cid}.png')
            meta['overlays'].append(cid)
            for t in made:
                bpy.data.objects.remove(t, do_unlink=True)
        for n, h in hidden_state.items():
            if n in bpy.data.objects: bpy.data.objects[n].hide_render = h
    json.dump(meta, open(f'{out}/{sid}.json', 'w'))
    print('SCENE', sid, meta['pills'], flush=True)
