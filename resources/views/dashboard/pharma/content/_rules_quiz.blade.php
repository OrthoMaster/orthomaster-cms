{{-- Règles du JSON de quiz, et consigne prête à coller dans un outil d'IA. $symptomTitle --}}
<div class="pc-rules">
    <strong>Format du JSON</strong> : une liste de questions (ou <code>{ "questions": [ … ] }</code>).
    <ul>
        <li><code>question</code> : texte de la question (idéalement moins de 110 caractères : 2 lignes à l'écran).</li>
        <li><code>answers</code> : exactement <strong>4</strong> réponses courtes (moins de 60 caractères chacune).</li>
        <li><code>correct</code> : position de la bonne réponse, <strong>0 à 3</strong> (0 = la première).</li>
        <li><code>explanation</code> : 1 ou 2 phrases affichées après la réponse (moins de 200 caractères).</li>
        <li><code>image</code> : facultatif, adresse complète d'une image (https://…). Sinon, ajoutez l'image ensuite en modifiant la question.</li>
    </ul>
    <pre class="pc-code">[
  {
    "question": "Pour soulever une charge lourde, on plie…",
    "answers": ["Le dos", "Les genoux", "Les coudes", "Rien : on tire d'un coup"],
    "correct": 1,
    "explanation": "Genoux pliés, dos droit, charge près du corps : ce sont les cuisses qui font l'effort."
  }
]</pre>
    <div style="margin-top: 10px">
        <strong>Consigne pour une IA</strong>
        <button type="button" class="btn btn-xs btn-default" data-copy="#prompt-quiz" style="margin-left: 6px">Copier</button>
    </div>
    <pre class="pc-code" id="prompt-quiz">Tu es pharmacien et tu rédiges un quiz grand public, en français, sur « {{ $symptomTitle }} », affiché sur un écran tactile en pharmacie.
Écris 6 questions variées (idées reçues, bons gestes, signes qui doivent faire consulter), avec un ton simple et bienveillant.
Réponds UNIQUEMENT par un JSON valide, sans texte autour, au format :
[{ "question": "...", "answers": ["...", "...", "...", "..."], "correct": 0, "explanation": "..." }]
Règles :
- exactement 4 réponses par question, une seule bonne ; "correct" = position de la bonne réponse (0 à 3), varie-la d'une question à l'autre ;
- question de moins de 110 caractères, réponses de moins de 60 caractères, explication de 1 à 2 phrases (moins de 200 caractères) ;
- pas de nom de marque ni de médicament, pas de dosage, pas de diagnostic ; l'explication apporte un conseil utile ou rappelle quand consulter ;
- informations exactes et prudentes, conformes aux recommandations françaises actuelles.</pre>
</div>
