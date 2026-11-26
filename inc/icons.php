<?php
/** Ícones vetoriais incorporados: dispensam fontes e bibliotecas externas. */
function icon(string $name, string $class = ''): string
{
    $known = ['paw','home','users','user-plus','dog','eye','pencil','trash','check','alert','arrow-left','save','search','heart','calendar','phone','map','plus','close','arrow-right','shield','info','menu'];
    $name = in_array($name, $known, true) ? $name : 'paw';
    $class = preg_replace('/[^a-zA-Z0-9\s_-]/', '', $class);
    return '<svg class="ico ' . $class . '" aria-hidden="true"><use href="#ico-' . $name . '"></use></svg>';
}
?>
<svg xmlns="http://www.w3.org/2000/svg" class="svg-icons" aria-hidden="true" focusable="false">
    <symbol id="ico-paw" viewBox="0 0 24 24"><circle cx="5.5" cy="8.5" r="1.5"/><circle cx="10" cy="5.5" r="1.5"/><circle cx="15.5" cy="5.5" r="1.5"/><circle cx="20" cy="9" r="1.5"/><path d="M12 12c-2.4 0-3.4 2.3-5.5 4.4-.9.9-1.1 2.3-.3 3.3.6.9 1.8 1.3 3 .9 1.9-.6 3.7-.6 5.6 0 1.3.4 2.5 0 3.1-.9.7-1 .6-2.2-.3-3.1C15.4 14.3 14.4 12 12 12Z"/></symbol>
    <symbol id="ico-home" viewBox="0 0 24 24"><path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1h-5v-7H9v7H4a1 1 0 0 1-1-1z"/></symbol>
    <symbol id="ico-users" viewBox="0 0 24 24"><circle cx="9" cy="8" r="3"/><path d="M3 20v-2a6 6 0 0 1 12 0v2z"/><path d="M17 5a3 3 0 0 1 0 6M18 14a5 5 0 0 1 3 5v1"/></symbol>
    <symbol id="ico-user-plus" viewBox="0 0 24 24"><circle cx="9" cy="8" r="4"/><path d="M2 21v-2a7 7 0 0 1 14 0v2M19 8v8M15 12h8"/></symbol>
    <symbol id="ico-dog" viewBox="0 0 24 24"><path d="m7 5-4 2 1 7 4-1M17 5l4 2-1 7-4-1M7 5c1.4-1 2.5-1.5 5-1.5S15.6 4 17 5v10c0 4-2.5 6-5 6s-5-2-5-6z"/><circle cx="9.5" cy="12" r=".5"/><circle cx="14.5" cy="12" r=".5"/><path d="m11 16 1 1 1-1"/></symbol>
    <symbol id="ico-eye" viewBox="0 0 24 24"><path d="M2 12s3.8-7 10-7 10 7 10 7-3.8 7-10 7-10-7-10-7z"/><circle cx="12" cy="12" r="3"/></symbol>
    <symbol id="ico-pencil" viewBox="0 0 24 24"><path d="m16 4 4 4M3 21l5-1 12-12a3 3 0 0 0-4-4L4 16z"/></symbol>
    <symbol id="ico-trash" viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 14h10l1-14M10 11v6M14 11v6"/></symbol>
    <symbol id="ico-check" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="m8 12 3 3 5-6"/></symbol>
    <symbol id="ico-alert" viewBox="0 0 24 24"><path d="m12 3 10 18H2zM12 10v4M12 18h.01"/></symbol>
    <symbol id="ico-arrow-left" viewBox="0 0 24 24"><path d="m12 19-7-7 7-7M5 12h14"/></symbol>
    <symbol id="ico-arrow-right" viewBox="0 0 24 24"><path d="m12 5 7 7-7 7M19 12H5"/></symbol>
    <symbol id="ico-save" viewBox="0 0 24 24"><path d="M4 3h13l4 4v14H3V3zM7 3v7h10V3M7 21v-8h10v8"/></symbol>
    <symbol id="ico-search" viewBox="0 0 24 24"><circle cx="11" cy="11" r="7"/><path d="m16 16 5 5"/></symbol>
    <symbol id="ico-heart" viewBox="0 0 24 24"><path d="M20.8 5.5a5 5 0 0 0-7.1 0L12 7.3l-1.7-1.8a5 5 0 0 0-7.1 7.1L12 21l8.8-8.4a5 5 0 0 0 0-7.1z"/></symbol>
    <symbol id="ico-calendar" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 3v4M17 3v4M3 10h18M8 15h3"/></symbol>
    <symbol id="ico-phone" viewBox="0 0 24 24"><path d="M6 3h4l1 5-2 2a15 15 0 0 0 5 5l2-2 5 1v4c0 2-2 3-4 3A18 18 0 0 1 3 7c0-2 1-4 3-4z"/></symbol>
    <symbol id="ico-map" viewBox="0 0 24 24"><path d="M12 21s7-6.4 7-12a7 7 0 0 0-14 0c0 5.6 7 12 7 12z"/><circle cx="12" cy="9" r="2.5"/></symbol>
    <symbol id="ico-plus" viewBox="0 0 24 24"><path d="M12 5v14M5 12h14"/></symbol>
    <symbol id="ico-close" viewBox="0 0 24 24"><path d="M5 5 19 19M19 5 5 19"/></symbol>
    <symbol id="ico-shield" viewBox="0 0 24 24"><path d="m12 2 9 4v6c0 5-3.5 8-9 10-5.5-2-9-5-9-10V6zM8 12l3 3 5-6"/></symbol>
    <symbol id="ico-info" viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 11v6M12 7h.01"/></symbol>
    <symbol id="ico-menu" viewBox="0 0 24 24"><path d="M4 7h16M4 12h16M4 17h16"/></symbol>
</svg>
