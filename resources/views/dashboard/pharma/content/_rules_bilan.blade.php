{{-- Règles du JSON de bilan personnel, et consigne prête à coller dans un outil d'IA. $symptomTitle --}}
<div class="pc-rules">
    <strong>Format du JSON</strong> : <code>{ "questions": [ … ] }</code>, une question par écran, dans l'ordre.
    <ul>
        <li><code>id</code> : identifiant court et unique (lettres, chiffres, - ou _).</li>
        <li><code>type</code> : <code>single</code> (une réponse, passage automatique), <code>multi</code> (plusieurs réponses + Valider),
            <code>scale</code> (échelle 0 à 10), <code>body</code> (silhouette de dos à toucher : exactement 3 options, dans l'ordre nuque, haut du dos, bas du dos).</li>
        <li><code>q</code> : la question ; <code>sub</code> : précision facultative sous la question ; <code>short</code> : libellé court du récapitulatif (« Depuis », « Âge »…).</li>
        <li><code>options</code> (sauf <code>scale</code>) : <code>{ "label": "…" }</code>, avec si besoin un signal :
            <code>"flag"</code> = <code>warn</code> (à signaler au pharmacien), <code>doctor</code> (avis médical rapide), <code>urgent</code> (avis médical sans attendre),
            et <code>"note"</code> = la phrase affichée dans les points à signaler. Pour <code>multi</code>, <code>"none": true</code> marque « Aucun de ces signes » (exclusif).</li>
        <li><code>scale</code> : <code>"flagFrom": 7, "flag": "warn", "note": "Douleur intense ({n}/10)"</code> signale à partir de 7 ({n} = la valeur choisie).</li>
    </ul>
    <p style="margin: 8px 0 0">L'écran n'affiche jamais de diagnostic ni de message rassurant : seulement le récapitulatif et les points à signaler.
        Le contenu doit être validé par un professionnel de santé.</p>
    <div style="margin-top: 10px">
        <strong>Consigne pour une IA</strong>
        <button type="button" class="btn btn-xs btn-default" data-copy="#prompt-bilan" style="margin-left: 6px">Copier</button>
    </div>
    <pre class="pc-code" id="prompt-bilan">Tu es pharmacien. Rédige, en français, un court questionnaire grand public sur « {{ $symptomTitle }} », que le patient remplit seul sur un écran tactile en attendant son tour à la pharmacie.
But : préparer l'échange avec le pharmacien et repérer les signes d'alerte (« drapeaux rouges »), SANS jamais poser de diagnostic.
5 à 8 questions au plus, réponses à toucher (pas de texte libre), formulation simple.
Réponds UNIQUEMENT par un JSON valide, sans texte autour, au format :
{ "questions": [
  { "id": "since", "type": "single", "q": "Depuis quand … ?", "short": "Depuis",
    "options": [ { "label": "..." }, { "label": "...", "flag": "warn", "note": "..." } ] },
  { "id": "pain", "type": "scale", "q": "Quelle est l'intensité de la douleur ?", "sub": "0 : pas de douleur · 10 : la pire douleur imaginable",
    "short": "Intensité", "flagFrom": 7, "flag": "warn", "note": "Douleur intense ({n}/10)" },
  { "id": "signs", "type": "multi", "q": "Avez-vous aussi l'un de ces signes ?", "sub": "Plusieurs réponses possibles.", "short": "Autres signes",
    "options": [ { "label": "...", "flag": "doctor", "note": "..." }, { "label": "Aucun de ces signes", "none": true } ] }
] }
Règles :
- "type" : single, multi ou scale ; "id" unique ; "short" = libellé court pour le récapitulatif ;
- "flag" : warn = à signaler au pharmacien, doctor = avis médical rapide conseillé, urgent = avis médical sans attendre ; "note" = phrase neutre décrivant ce que le patient a indiqué (pas d'interprétation) ;
- une question "multi" sur les signes associés se termine par l'option { "label": "Aucun de ces signes", "none": true } ;
- labels de moins de 60 caractères ; signaux conformes aux recommandations françaises actuelles ; aucun nom de médicament.</pre>
</div>
