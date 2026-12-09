<x-layouts.app title="Medios">
    <div class="d-flex justify-content-between mb-3">
        <h1 class="h3">{{ auth()->user()->role?->code === 'CLIENTE' ? 'Mis medios' : 'Medios' }}</h1>
        @can('create', App\Models\MediaOutlet::class)
            <a class="btn btn-primary" href="{{ route('admin.medios.create') }}">Nuevo medio</a>
        @endcan
    </div>

    <form class="row g-2 mb-3">
        <div class="col-lg-4"><input class="form-control" name="search" value="{{ request('search') }}" placeholder="Buscar por nombre"></div>
        <div class="col-lg-3">
            <select class="form-select" name="organization_id">
                <option value="">Todas las organizaciones</option>
                @foreach($organizations as $organization)
                    <option value="{{ $organization->id }}" @selected(request('organization_id') == $organization->id)>{{ $organization->name }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2">
            <select class="form-select" name="status">
                <option value="">Todos los estados</option>
                @foreach(['ACTIVO', 'SUSPENDIDO'] as $status)
                    <option @selected(request('status') === $status)>{{ $status }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2"><button class="btn btn-outline-primary">Filtrar</button></div>
    </form>

    <div class="table-responsive">
        <table class="table table-hover bg-white">
            <thead><tr><th>Medio</th><th>Organización</th><th>Estado</th><th>Canales</th><th>Acciones</th></tr></thead>
            <tbody>
                @forelse($mediaOutlets as $media)
                    <tr>
                        <td>{{ $media->name }}<br><small>{{ $media->main_url }}</small></td>
                        <td>{{ $media->organization->name }}</td>
                        <td><span class="badge text-bg-{{ $media->status === 'ACTIVO' ? 'success' : 'warning' }}">{{ $media->status }}</span></td>
                        <td>{{ $media->channels_count }}</td>
                        <td>
                            <div class="d-flex gap-1">
                                <a class="btn btn-sm btn-outline-primary" href="{{ route('admin.medios.show', $media) }}">Administrar</a>
                                @can('update', $media)
                                    <form method="POST" action="{{ route('admin.medios.toggle-status', $media) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="btn btn-sm btn-outline-{{ $media->status === 'ACTIVO' ? 'warning' : 'success' }}" type="submit" title="{{ $media->status === 'ACTIVO' ? 'Suspender medio' : 'Activar medio' }}" aria-label="{{ $media->status === 'ACTIVO' ? 'Suspender medio' : 'Activar medio' }}">{{ $media->status === 'ACTIVO' ? '⏸' : '▶' }}</button>
                                    </form>
                                @endcan
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5">No hay medios registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $mediaOutlets->links() }}
</x-layouts.app>
