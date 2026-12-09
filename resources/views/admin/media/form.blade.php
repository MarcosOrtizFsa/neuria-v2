<x-layouts.app :title="$mediaOutlet->exists ? 'Editar medio' : 'Nuevo medio'">
    <h1 class="h3">{{ $mediaOutlet->exists ? 'Editar' : 'Nuevo' }} medio</h1>

    @if($errors->any())
        <div class="alert alert-danger">{{ $errors->first() }}</div>
    @endif

    <form class="card card-body" method="POST" action="{{ $mediaOutlet->exists ? route('admin.medios.update', $mediaOutlet) : route('admin.medios.store') }}">
        @csrf
        @if($mediaOutlet->exists)
            @method('PUT')
        @endif

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">Organización <x-form-help text="Entidad propietaria o responsable del medio." /></label>
                <select class="form-select" name="organization_id" required>
                    @foreach($organizations as $organization)
                        <option value="{{ $organization->id }}" @selected(old('organization_id', $mediaOutlet->organization_id) == $organization->id)>{{ $organization->name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-6">
                <label class="form-label">Nombre del medio <x-form-help text="Nombre con el que NEURIA identificará al medio. Ejemplo: ISFD Noticias." /></label>
                <input class="form-control" name="name" value="{{ old('name', $mediaOutlet->name) }}" required>
            </div>
            <div class="col-12">
                <label class="form-label">URL <x-form-help text="Dirección pública del sitio web del medio. Ejemplo: https://isfd.com.ar." /></label>
                <input class="form-control" type="url" name="main_url" value="{{ old('main_url', $mediaOutlet->main_url) }}" required>
            </div>
        </div>

        <button class="btn btn-primary mt-3">Guardar</button>
    </form>
</x-layouts.app>
