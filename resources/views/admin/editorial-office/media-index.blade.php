<x-layouts.app title="Copias por medio">
    <a href="{{ route('admin.redaccion.show', $editorialBrief) }}">← Volver al texto general</a>
    <h1 class="h3 mt-3">Administración por medio</h1>
    <p class="text-secondary">{{ $editorialBrief->title }}</p>
    <div class="alert alert-info">Los cambios de texto, recursos y visibilidad se comunican al sitio cliente mediante la API de NEURIA.</div>

    <div class="card"><div class="table-responsive"><table class="table align-middle mb-0">
        <thead><tr><th>Medio</th><th>Título</th><th>Recursos</th><th>Visibilidad API</th><th>Actualizada</th><th class="text-end">Acciones</th></tr></thead>
        <tbody>
            @forelse($editorialBrief->mediaCopies as $copy)
                @php($apiStatus = $copy->apiContent?->status ?? 'NO_PUBLICADA')
                <tr>
                    <td><strong>{{ $copy->mediaOutlet->name }}</strong><div class="small text-secondary">{{ $copy->mediaOutlet->organization->name }}</div></td>
                    <td>{{ $copy->title }}<div class="small text-secondary">{{ $copy->status }}</div></td>
                    <td>{{ $copy->assets->where('is_active', true)->count() }} activos</td>
                    <td><span class="badge text-bg-{{ $apiStatus === 'DISPONIBLE' ? 'success' : ($apiStatus === 'SUSPENDIDO' ? 'warning' : 'secondary') }}">{{ $apiStatus }}</span></td>
                    <td>{{ $copy->updated_at->format('d/m/Y H:i') }}</td>
                    <td>
                        <div class="d-flex flex-wrap justify-content-end gap-1">
                            <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.redaccion.media.edit', [$editorialBrief, $copy]) }}">Editar contenido</a>
                            @if($apiStatus === 'DISPONIBLE')
                                <form method="POST" action="{{ route('admin.redaccion.media.suspend', [$editorialBrief, $copy]) }}">@csrf<button class="btn btn-sm btn-outline-warning" title="Ocultar en el sitio cliente">Desactivar</button></form>
                            @elseif($apiStatus === 'SUSPENDIDO')
                                <form method="POST" action="{{ route('admin.redaccion.media.reactivate', [$editorialBrief, $copy]) }}">@csrf<button class="btn btn-sm btn-outline-success" title="Volver a mostrar en el sitio cliente">Activar</button></form>
                            @endif
                            @if(in_array($apiStatus, ['DISPONIBLE', 'SUSPENDIDO'], true))
                                <form method="POST" action="{{ route('admin.redaccion.media.retire', [$editorialBrief, $copy]) }}" onsubmit="return confirm('¿Retirar definitivamente este contenido del sitio cliente?')">@csrf<button class="btn btn-sm btn-outline-danger">Retirar</button></form>
                            @endif
                        </div>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="text-center text-secondary py-4">No hay medios relacionados.</td></tr>
            @endforelse
        </tbody>
    </table></div></div>
</x-layouts.app>
