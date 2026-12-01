<div class="toasts" aria-live="polite" role="status">
    @if (session('ok'))
        <div class="toast toast-ok">
            <span class="toast-icono" aria-hidden="true">✔</span>
            <p><span class="solo-lectores">Hecho: </span>{{ session('ok') }}</p>
            <button type="button" data-cerrar-toast aria-label="Cerrar aviso">✕</button>
        </div>
    @endif
    @if ($errors->any())
        <div class="toast toast-error" role="alert">
            <span class="toast-icono" aria-hidden="true">✖</span>
            <p><span class="solo-lectores">Error: </span>{{ $errors->first() }}@if ($errors->count() > 1) (y {{ $errors->count() - 1 }} más)@endif</p>
            <button type="button" data-cerrar-toast aria-label="Cerrar aviso">✕</button>
        </div>
    @endif
</div>
