<x-layouts.app title="Editar copia editorial">
    @php
        $assetRows = old('assets', $editorialBriefMedia->assets->map(fn ($asset) => [
            'type' => $asset->type,
            'url' => $asset->url,
            'title' => $asset->title,
            'caption' => $asset->caption,
            'is_active' => $asset->is_active ? 1 : 0,
        ])->all());
    @endphp
    <a href="{{ route('admin.redaccion.media.index', $editorialBrief) }}">← Volver a medios</a>
    <h1 class="h3 mt-3">{{ $editorialBriefMedia->mediaOutlet->name }}</h1>
    <p class="text-secondary">Administración centralizada para {{ $editorialBriefMedia->mediaOutlet->organization->name }}. Al guardar, el sitio cliente recibirá el cambio mediante API.</p>

    @if($errors->any())<div class="alert alert-danger"><strong>Revisá los datos:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form method="POST" action="{{ route('admin.redaccion.media.update', [$editorialBrief, $editorialBriefMedia]) }}">
        @csrf
        @method('PUT')
        <div class="card card-body mb-4"><h2 class="h5">Contenido editorial</h2><div class="row g-3">
            <div class="col-md-4"><label class="form-label" for="overline">Volanta</label><input class="form-control" id="overline" name="overline" value="{{ old('overline', $editorialBriefMedia->overline) }}"></div>
            <div class="col-md-8"><label class="form-label" for="title">Título *</label><input class="form-control" id="title" name="title" value="{{ old('title', $editorialBriefMedia->title) }}" required></div>
            <div class="col-12"><label class="form-label" for="summary">Bajada *</label><textarea class="form-control" id="summary" name="summary" rows="3" required>{{ old('summary', $editorialBriefMedia->summary) }}</textarea></div>
            <div class="col-12"><label class="form-label" for="body">Texto *</label><textarea class="form-control" id="body" name="body" rows="20" required>{{ old('body', $editorialBriefMedia->body) }}</textarea></div>
        </div></div>

        <div class="card card-body">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-2 mb-3"><div><h2 class="h5 mb-1">Recursos multimedia y documentación</h2><p class="text-secondary mb-0">Agregá enlaces HTTPS a imágenes, audios, videos o documentos.</p></div><button class="btn btn-outline-primary" id="add-asset" type="button">Agregar recurso</button></div>
            <div id="asset-list" class="d-grid gap-3">
                @foreach($assetRows as $index => $asset)
                    <div class="border rounded p-3 asset-row"><div class="row g-3">
                        <div class="col-md-3"><label class="form-label">Tipo</label><select class="form-select" name="assets[{{ $index }}][type]" required>@foreach(['IMAGE' => 'Imagen', 'AUDIO' => 'Audio', 'VIDEO' => 'Video', 'DOCUMENT' => 'Documento'] as $value => $label)<option value="{{ $value }}" @selected(($asset['type'] ?? '') === $value)>{{ $label }}</option>@endforeach</select></div>
                        <div class="col-md-7"><label class="form-label">URL</label><input class="form-control" type="url" name="assets[{{ $index }}][url]" value="{{ $asset['url'] ?? '' }}" required></div>
                        <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-danger w-100 remove-asset" type="button">Quitar</button></div>
                        <div class="col-md-5"><label class="form-label">Título o nombre</label><input class="form-control" name="assets[{{ $index }}][title]" value="{{ $asset['title'] ?? '' }}"></div>
                        <div class="col-md-5"><label class="form-label">Descripción o epígrafe</label><input class="form-control" name="assets[{{ $index }}][caption]" value="{{ $asset['caption'] ?? '' }}"></div>
                        <div class="col-md-2 d-flex align-items-end"><div class="form-check mb-2"><input type="hidden" name="assets[{{ $index }}][is_active]" value="0"><input class="form-check-input" type="checkbox" name="assets[{{ $index }}][is_active]" value="1" id="asset-active-{{ $index }}" @checked((bool)($asset['is_active'] ?? true))><label class="form-check-label" for="asset-active-{{ $index }}">Visible</label></div></div>
                    </div></div>
                @endforeach
            </div>
        </div>

        <button class="btn btn-primary mt-3">Guardar y sincronizar</button>
    </form>

    <template id="asset-template">
        <div class="border rounded p-3 asset-row"><div class="row g-3">
            <div class="col-md-3"><label class="form-label">Tipo</label><select class="form-select" name="assets[__INDEX__][type]" required><option value="IMAGE">Imagen</option><option value="AUDIO">Audio</option><option value="VIDEO">Video</option><option value="DOCUMENT">Documento</option></select></div>
            <div class="col-md-7"><label class="form-label">URL</label><input class="form-control" type="url" name="assets[__INDEX__][url]" required></div>
            <div class="col-md-2 d-flex align-items-end"><button class="btn btn-outline-danger w-100 remove-asset" type="button">Quitar</button></div>
            <div class="col-md-5"><label class="form-label">Título o nombre</label><input class="form-control" name="assets[__INDEX__][title]"></div>
            <div class="col-md-5"><label class="form-label">Descripción o epígrafe</label><input class="form-control" name="assets[__INDEX__][caption]"></div>
            <div class="col-md-2 d-flex align-items-end"><div class="form-check mb-2"><input type="hidden" name="assets[__INDEX__][is_active]" value="0"><input class="form-check-input" type="checkbox" name="assets[__INDEX__][is_active]" value="1" id="asset-active-__INDEX__" checked><label class="form-check-label" for="asset-active-__INDEX__">Visible</label></div></div>
        </div></div>
    </template>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            const list = document.getElementById('asset-list');
            const template = document.getElementById('asset-template');
            let nextIndex = {{ count($assetRows) }};
            document.getElementById('add-asset').addEventListener('click', () => {
                list.insertAdjacentHTML('beforeend', template.innerHTML.replaceAll('__INDEX__', nextIndex++));
            });
            list.addEventListener('click', (event) => {
                if (event.target.classList.contains('remove-asset')) {
                    event.target.closest('.asset-row').remove();
                }
            });
        });
    </script>
</x-layouts.app>
