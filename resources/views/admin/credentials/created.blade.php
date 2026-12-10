<x-layouts.app title="Credencial generada">
    <h1 class="h3">Credencial generada</h1>
    <div class="alert alert-danger"><strong>Copiá estos datos ahora.</strong> El token no podrá volver a consultarse.</div>

    <div class="card card-body">
        <label class="form-label">URL base de NEURIA</label>
        <input class="form-control font-monospace mb-3" readonly value="{{ rtrim(config('app.url'), '/') }}">

        <label class="form-label">Identificador del cliente</label>
        <input class="form-control font-monospace mb-3" readonly value="{{ $mediaOutlet->public_identifier }}">

        <label class="form-label">Token Bearer</label>
        <div class="input-group mb-3">
            <input id="token" class="form-control font-monospace" readonly value="{{ $plainTextToken }}">
            <button class="btn btn-outline-primary" type="button" onclick="navigator.clipboard.writeText(document.getElementById('token').value)">Copiar token</button>
        </div>

        <p class="mb-1"><strong>Listado de contenidos:</strong> <code>GET /api/v1/contents</code></p>
        <p class="mb-0"><strong>Cambios incrementales:</strong> <code>GET /api/v1/changes</code></p>
    </div>

    <a class="btn btn-primary mt-3" href="{{ route('admin.medios.show', $mediaOutlet) }}">Volver al medio</a>
</x-layouts.app>
