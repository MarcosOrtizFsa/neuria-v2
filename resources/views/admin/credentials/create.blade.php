<x-layouts.app title="Nueva credencial">
    <h1 class="h3">Generar credencial para {{ $mediaOutlet->name }}</h1>
    <div class="alert alert-warning">El token completo se mostrará una sola vez. Guardalo en la configuración privada del servidor del cliente.</div>
    <form class="card card-body" method="POST" action="{{ route('admin.medios.credenciales.store', $mediaOutlet) }}">
        @csrf
        <label class="form-label">Nombre identificador</label>
        <input class="form-control mb-3" name="name" placeholder="Ejemplo: Sitio web PJ Formosa" required>

        <label class="form-label">Alcances</label>
        <input type="hidden" name="scopes[]" value="content:read">
        <div class="form-check">
            <input class="form-check-input" type="checkbox" checked disabled id="read">
            <label class="form-check-label" for="read">Leer contenidos de Redacción y Agencia IA</label>
        </div>
        <div class="form-check mb-3">
            <input class="form-check-input" type="checkbox" name="scopes[]" value="requests:write" id="requests">
            <label class="form-check-label" for="requests">Crear solicitudes y consultar su estado (opcional)</label>
        </div>

        <label class="form-label">Vencimiento opcional</label>
        <input class="form-control mb-3" type="datetime-local" name="expires_at">
        <button class="btn btn-primary">Generar token</button>
    </form>
</x-layouts.app>
