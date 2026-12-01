@props(['nombre'])
<svg class="icono" viewBox="0 0 24 24" aria-hidden="true" focusable="false">
    @switch($nombre)
        @case('inicio') <path d="M3 11l9-8 9 8"/><path d="M5 10v10h14V10"/> @break
        @case('mensajes') <path d="M21 12a8 8 0 0 1-11.6 7.1L4 20l1-4.6A8 8 0 1 1 21 12z"/> @break
        @case('crear') <rect x="3" y="3" width="18" height="18" rx="4"/><path d="M12 8v8M8 12h8"/> @break
        @case('campana') <path d="M6 16V11a6 6 0 0 1 12 0v5l2 2H4z"/><path d="M10 21h4"/> @break
        @case('perfil') <circle cx="12" cy="8" r="4"/><path d="M4 21a8 8 0 0 1 16 0"/> @break
        @case('ajustes') <circle cx="12" cy="12" r="3"/><path d="M12 2v3M12 19v3M2 12h3M19 12h3M4.9 4.9l2.1 2.1M17 17l2.1 2.1M4.9 19.1L7 17M17 7l2.1-2.1"/> @break
        @case('corazon') <path d="M12 21s-8-5-8-11a4.5 4.5 0 0 1 8-2.8A4.5 4.5 0 0 1 20 10c0 6-8 11-8 11z"/> @break
        @case('comentario') <path d="M4 5h16v11H9l-5 4z"/> @break
        @case('libro') <path d="M4 4h6a2 2 0 0 1 2 2v14a2 2 0 0 0-2-2H4z"/><path d="M20 4h-6a2 2 0 0 0-2 2v14a2 2 0 0 1 2-2h6z"/> @break
        @case('salir') <path d="M10 4H5v16h5"/><path d="M15 8l4 4-4 4M19 12H9"/> @break
        @case('admin') <path d="M12 3l8 3v6c0 5-3.5 8-8 9-4.5-1-8-4-8-9V6z"/> @break
        @case('enviar') <path d="M3 11l18-8-8 18-2-8z"/> @break
        @case('buscar') <circle cx="11" cy="11" r="7"/><path d="M20 20l-4-4"/> @break
        @case('atras') <path d="M15 5l-7 7 7 7"/> @break
    @endswitch
</svg>
