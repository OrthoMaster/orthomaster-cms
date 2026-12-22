{{-- Styles communs des pages « Contenu des écrans » (CMS Pharma). --}}
<style>
    .pc-icon { display: inline-flex; align-items: center; justify-content: center; flex: none; border-radius: 50%; vertical-align: middle; }
    .pc-icon img { width: 78%; height: 78%; display: block; }
    .pc-hidden td { opacity: .55; }
    .pc-hidden td:nth-child(3) { opacity: 1; }
    .pc-icons { display: grid; grid-template-columns: repeat(auto-fill, minmax(64px, 1fr)); gap: 8px; }
    .pc-icons label { display: flex; flex-direction: column; align-items: center; gap: 4px; margin: 0; padding: 6px 2px; border: 2px solid transparent; border-radius: 10px; cursor: pointer; font-size: 10px; font-weight: 500; text-align: center; color: #5B6270; }
    .pc-icons input { position: absolute; opacity: 0; pointer-events: none; }
    .pc-icons input:checked + label { border-color: #2563D9; background: #F0F5FF; }
    .pc-dot { display: inline-block; width: 14px; height: 14px; border-radius: 50%; vertical-align: -2px; margin-right: 8px; box-shadow: inset 0 0 0 1px rgba(0,0,0,.08); }
    .pc-muted { color: #5B6270; }
    .pc-help { color: #5B6270; font-size: 12px; margin-top: 4px; }
    .pc-crumbs { margin: 0 0 14px; color: #5B6270; font-size: 13px; }
    .pc-crumbs a { color: #2563D9; }
    .pc-table td, .pc-table th { vertical-align: middle !important; }
    .pc-thumb { width: 96px; height: 54px; border-radius: 6px; object-fit: cover; background: #E9EDF3; display: block; }
    .pc-thumb.none { display: flex; align-items: center; justify-content: center; color: #9AA3B2; font-size: 11px; }
    .pc-badge { display: inline-block; padding: 2px 8px; border-radius: 999px; background: #EEF2F7; color: #3B4556; font-size: 12px; margin: 2px 4px 2px 0; }
    .pc-badge.ok { background: #E6F6EC; color: #1F7A3E; }
    .pc-badge.warn { background: #FFF2DE; color: #A15C00; }
    .pc-actions { white-space: nowrap; text-align: right; }
    .pc-actions form { display: inline; }
    .pc-actions .btn { margin: 0 0 0 4px; }
    .pc-rubrics { display: grid; grid-template-columns: repeat(auto-fill, minmax(260px, 1fr)); gap: 16px; }
    .pc-rubric { border: 1px solid #E3E6EC; border-radius: 12px; padding: 16px 18px; background: #fff; display: flex; flex-direction: column; gap: 6px; }
    .pc-rubric h4 { margin: 0; font-size: 16px; font-weight: 700; }
    .pc-rubric .slot { font-size: 11px; font-weight: 700; letter-spacing: .06em; text-transform: uppercase; color: #8A93A3; }
    .pc-rubric .btn { margin-top: auto; align-self: flex-start; }
    .pc-code { font-family: SFMono-Regular, Menlo, Consolas, monospace; font-size: 12px; line-height: 1.5; }
    .pc-rules { background: #F7F9FC; border: 1px solid #E3E6EC; border-radius: 8px; padding: 12px 14px; font-size: 13px; }
    .pc-rules pre { margin: 8px 0 0; max-height: 360px; overflow: auto; font-size: 12px; white-space: pre-wrap; }
    .pc-rules ul { margin: 6px 0 0 18px; padding: 0; }
    .pc-preview { margin-top: 10px; }
    .pc-preview ol { margin: 0; padding-left: 20px; }
    .pc-preview li { margin-bottom: 6px; }
    .pc-flag { display: inline-block; padding: 0 6px; border-radius: 4px; font-size: 11px; font-weight: 700; color: #fff; }
    .pc-flag.warn { background: #E8862F; } .pc-flag.doctor { background: #D94B4C; } .pc-flag.urgent { background: #A61D24; }
    .pc-answer { display: flex; align-items: center; gap: 8px; margin-bottom: 8px; }
    .pc-answer input[type=radio] { flex: none; width: 18px; height: 18px; margin: 0; }
    .pc-answer .letter { flex: none; width: 26px; height: 26px; border-radius: 50%; background: #EEF2F7; display: flex; align-items: center; justify-content: center; font-weight: 700; font-size: 12px; }
    .pc-video { display: block; width: 100%; max-width: 480px; border-radius: 8px; background: #000; margin-top: 8px; }
    .pc-img { display: block; max-width: 320px; max-height: 180px; border-radius: 8px; margin-bottom: 8px; background: #E9EDF3; }
</style>
