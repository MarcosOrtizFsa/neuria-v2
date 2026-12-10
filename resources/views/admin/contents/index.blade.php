<x-layouts.app title="Contenidos">
    <div class="mb-4"><h1 class="h3 mb-1">Contenidos generados</h1><p class="text-secondary mb-0">Administración técnica de noticias generadas para los medios clientes.</p></div>
    <div class="alert alert-info"><strong>Contenido generado mediante IA.</strong> Solo los registros con estado Disponible pueden ser consumidos por la API del medio cliente.</div>
    <form class="card card-body mb-4" method="GET"><div class="row g-3 align-items-end">
        <div class="col-lg-4"><label class="form-label" for="q">Buscar</label><input class="form-control" id="q" name="q" value="{{ $filters['q'] ?? '' }}" placeholder="Título o resumen"></div>
        <div class="col-md-3 col-lg-2"><label class="form-label" for="status">Estado</label><select class="form-select" id="status" name="status"><option value="">Todos</option>@foreach(['GENERANDO','PENDIENTE_REVISION','DISPONIBLE','ERROR','SUSPENDIDO','RETIRADO'] as $status)<option value="{{ $status }}" @selected(($filters['status'] ?? '') === $status)>{{ str_replace('_', ' ', $status) }}</option>@endforeach</select></div>
        <div class="col-md-5 col-lg-3"><label class="form-label" for="media_outlet_id">Medio</label><select class="form-select" id="media_outlet_id" name="media_outlet_id"><option value="">Todos</option>@foreach($media as $outlet)<option value="{{ $outlet->id }}" @selected((string)($filters['media_outlet_id'] ?? '') === (string)$outlet->id)>{{ $outlet->name }}</option>@endforeach</select></div>
        <div class="col-md-4 col-lg-2"><label class="form-label" for="sort">Orden</label><select class="form-select" id="sort" name="sort"><option value="newest" @selected(($filters['sort'] ?? 'newest')==='newest')>Más recientes</option><option value="oldest" @selected(($filters['sort'] ?? '')==='oldest')>Más antiguos</option><option value="title" @selected(($filters['sort'] ?? '')==='title')>Título</option></select></div>
        <div class="col-md-2 col-lg-1"><button class="btn btn-outline-primary w-100">Filtrar</button></div>
    </div></form>
    <div class="card"><div class="table-responsive"><table class="table table-hover align-middle mb-0"><thead><tr><th>ID</th><th>Título</th><th>Medio y canal</th><th>Origen</th><th>Generado</th><th>Disponible</th><th>Estado</th><th></th></tr></thead><tbody>
        @forelse($contents as $content)
            @php($destinationMedia = $content->mediaOutlet ?? $content->destination?->mediaOutlet)
            <tr>
                <td><code>{{ \Illuminate\Support\Str::limit($content->public_id, 8, '') }}</code></td>
                <td><strong>{{ $content->title }}</strong><div class="small text-secondary">{{ \Illuminate\Support\Str::limit($content->summary, 90) }}</div></td>
                <td>{{ $destinationMedia?->name ?? '—' }}<br><small>{{ $content->destination?->mediaChannel ? $content->destination->mediaChannel->name.' · '.$content->destination->mediaChannel->type : 'Sin canal específico' }}</small></td>
                <td>{{ $content->origin === 'REDACCION' ? 'Redacción' : '#'.$content->destination?->newsRequest?->id.' · '.\Illuminate\Support\Str::limit($content->destination?->newsRequest?->title, 35) }}</td>
                <td>{{ $content->generated_at?->format('d/m/Y H:i') ?? '—' }}</td>
                <td>{{ $content->available_at?->format('d/m/Y H:i') ?? '—' }}</td>
                <td><span class="badge text-bg-{{ $content->status === 'DISPONIBLE' ? 'success' : ($content->status === 'ERROR' ? 'danger' : 'secondary') }}">{{ $content->status }}</span></td>
                <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.contenidos.show', $content) }}">Ver</a></td>
            </tr>
        @empty
            <tr><td colspan="8" class="text-center text-secondary py-5">No se encontraron contenidos.</td></tr>
        @endforelse
    </tbody></table></div></div><div class="mt-3">{{ $contents->links() }}</div>
</x-layouts.app>
