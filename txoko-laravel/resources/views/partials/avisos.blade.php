<div aria-live="polite" role="status">
    @if (session('ok'))
        <p class="aviso aviso-ok">✔ Hecho: {{ session('ok') }}</p>
    @endif
</div>
@if ($errors->any())
    <div class="aviso aviso-error" role="alert">
        <p style="margin:0">✖ Error: revisa los campos.</p>
        <ul style="margin:0.25rem 0 0">
            @foreach ($errors->all() as $e)
                <li>{{ $e }}</li>
            @endforeach
        </ul>
    </div>
@endif
