<x-layouts.app :title="$content->title">
    @php($destinationMedia = $content->mediaOutlet ?? $content->destination?->mediaOutlet)
    <div class="d-flex flex-wrap justify-content-between gap-3 mb-4">
        <div><a href="{{ route('admin.contenidos.index') }}" class="text-decoration-none">← Contenidos</a><h1 class="h3 mt-2">{{ $content->title }}</h1><p class="lead mb-1">{{ $content->summary }}</p><code>{{ $content->public_id }}</code></div>
        <div><span class="badge fs-6 text-bg-{{ $content->status === 'DISPONIBLE' ? 'success' : ($content->status === 'ERROR' ? 'danger' : 'secondary') }}">{{ $content->status }}</span></div>
    </div>
    @if($content->status === 'PENDIENTE_REVISION')
        <div class="alert alert-warning"><strong>Contenido generado mediante IA — Pendiente de revisión.</strong><br>Todavía no está expuesto por API al medio cliente.</div>
    @else
        <div class="alert alert-info"><strong>Contenido generado mediante IA — {{ $content->status === 'DISPONIBLE' ? 'Disponible para el medio cliente.' : 'Administrado por NEURIA.' }}</strong><br>La revisión, corrección, aprobación y publicación final corresponde al medio dentro de su propio CMS.</div>
    @endif
    @if($content->technical_error)<div class="alert alert-danger"><strong>Bloqueo técnico:</strong> {{ $content->technical_error }}</div>@endif

    <div class="row g-4 mb-4">
        <div class="col-lg-8"><article class="card"><div class="card-body">@if($content->overline)<div class="text-uppercase text-secondary mb-2">{{ $content->overline }}</div>@endif<div class="mb-4">{!! nl2br(e($content->body)) !!}</div>@if($content->tags)<div class="d-flex flex-wrap gap-2">@foreach($content->tags as $tag)<span class="badge text-bg-light">{{ $tag }}</span>@endforeach</div>@endif</div></article></div>
        <div class="col-lg-4">
            <div class="card mb-4"><div class="card-header"><strong>Destino y origen</strong></div><div class="card-body"><dl>
                <dt>Medio</dt><dd>{{ $destinationMedia?->name ?? '—' }}</dd>
                <dt>Origen</dt><dd>{{ $content->origin === 'REDACCION' ? 'Módulo Redacción' : 'Agencia IA' }}</dd>
                @if($content->origin === 'REDACCION')
                    <dt>Bajada de línea</dt><dd>{{ $content->editorialBriefMedia?->editorialBrief?->public_id ?? '—' }}</dd>
                @else
                    <dt>Canal</dt><dd>{{ $content->destination?->mediaChannel?->name }} · {{ $content->destination?->mediaChannel?->type }}</dd>
                    <dt>Solicitud</dt><dd><a href="{{ route('admin.agencia.show', $content->destination->newsRequest) }}">#{{ $content->destination->newsRequest->id }} {{ $content->destination->newsRequest->title }}</a></dd>
                    <dt>Investigación</dt><dd>Versión {{ $content->research?->version }}</dd>
                    <dt>Perfil editorial</dt><dd>Versión {{ $content->editorialProfileVersion?->version ?? '—' }}</dd>
                @endif
                <dt>Generación</dt><dd>{{ $content->generated_at?->format('d/m/Y H:i:s') ?? '—' }}</dd><dt>Disponibilidad</dt><dd>{{ $content->available_at?->format('d/m/Y H:i:s') ?? '—' }}</dd>
            </dl></div></div>
            @canany(['publish','suspend','reactivate','retire'], $content)
                <div class="card"><div class="card-header"><strong>Disponibilidad técnica</strong></div><div class="card-body">
                    <label class="form-label" for="reason">Motivo opcional</label><input class="form-control mb-3" id="reason" name="reason" form="content-action" maxlength="1000">
                    @can('publish', $content)<form id="content-action" method="POST" action="{{ route('admin.contenidos.publish', $content) }}">@csrf<button class="btn btn-success w-100">Aprobar y publicar por API</button></form>@endcan
                    @can('suspend', $content)<form id="content-action" method="POST" action="{{ route('admin.contenidos.suspend', $content) }}">@csrf<button class="btn btn-warning w-100">Suspender</button></form>@endcan
                    @can('reactivate', $content)<form id="content-action" method="POST" action="{{ route('admin.contenidos.reactivate', $content) }}">@csrf<button class="btn btn-success w-100">Reactivar</button></form>@endcan
                    @can('retire', $content)<form method="POST" action="{{ route('admin.contenidos.retire', $content) }}" class="mt-2" onsubmit="return confirm('¿Retirar este contenido? No podrá reactivarse.')">@csrf<input type="hidden" name="reason" value="Retiro administrativo"><button class="btn btn-outline-danger w-100">Retirar definitivamente</button></form>@endcan
                </div></div>
            @endcanany
        </div>
    </div>
    <div class="row g-4">
        <div class="col-lg-7"><div class="card h-100"><div class="card-header"><strong>Fuentes de investigación</strong></div><div class="list-group list-group-flush">
            @forelse($content->research?->sources ?? collect() as $source)<a class="list-group-item list-group-item-action" href="{{ $source->url }}" target="_blank" rel="noopener noreferrer"><strong>{{ $source->title }}</strong><br><small>{{ $source->publisher }}</small><div>{{ $source->relevant_summary }}</div></a>@empty<div class="p-3 text-secondary">Sin fuentes registradas.</div>@endforelse
        </div></div></div>
        <div class="col-lg-5"><div class="card h-100"><div class="card-header"><strong>Historial de disponibilidad</strong></div><div class="list-group list-group-flush">
            @forelse($content->statusHistory->sortByDesc('id') as $history)<div class="list-group-item"><strong>{{ $history->from_status ?? 'INICIAL' }} → {{ $history->to_status }}</strong><br><small>{{ $history->created_at->format('d/m/Y H:i:s') }} · {{ $history->user?->name ?? 'Sistema' }}</small>@if($history->reason)<div>{{ $history->reason }}</div>@endif</div>@empty<div class="p-3 text-secondary">Sin cambios registrados.</div>@endforelse
        </div></div></div>
    </div>
</x-layouts.app>
