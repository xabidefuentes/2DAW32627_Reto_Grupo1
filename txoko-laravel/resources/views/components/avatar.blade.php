@props(['usuario', 'tam' => ''])
<span class="avatar {{ $tam }}">
    @if ($usuario->fotoUrl())
        <img src="{{ $usuario->fotoUrl() }}" alt="Foto de perfil de {{ $usuario->username }}" width="96" height="96" loading="lazy">
    @else
        <span aria-hidden="true">{{ $usuario->iniciales() }}</span>
    @endif
</span>
