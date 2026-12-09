@php
    $selectedTones = old('identity.tones', is_array($profile->identity['tones'] ?? null) ? $profile->identity['tones'] : []);
    $selectedStyles = old('identity.styles', is_array($profile->identity['styles'] ?? null) ? $profile->identity['styles'] : []);
    if ($selectedTones === [] && filled($profile->identity['tone'] ?? null)) {
        $legacyTone = \Illuminate\Support\Str::lower($profile->identity['tone']);
        $selectedTones = collect(\App\Support\EditorialProfileOptions::TONES)->filter(fn ($label) => str_contains($legacyTone, \Illuminate\Support\Str::lower($label)))->keys()->all();
    }
    if ($selectedStyles === [] && filled($profile->identity['style'] ?? null)) {
        $legacyStyle = \Illuminate\Support\Str::lower($profile->identity['style']);
        $selectedStyles = collect(\App\Support\EditorialProfileOptions::STYLES)->filter(fn ($label) => str_contains($legacyStyle, \Illuminate\Support\Str::lower($label)))->keys()->all();
    }
    $selectedContentTypes = old('production.content_types', is_array($profile->production['content_types'] ?? null) ? $profile->production['content_types'] : []);
    $researchPolicy = old('production.research_policy', $profile->production['research_policy'] ?? \App\Support\EditorialProfileOptions::RESEARCH_AUTOMATIC);
@endphp

<x-layouts.app title="Línea editorial">
    <div class="d-flex flex-wrap justify-content-between align-items-start gap-3">
        <h1 class="h3">Línea editorial de {{ $mediaOutlet->name }}</h1>
        @if($profile->exists)<a class="btn btn-outline-primary" href="{{ route('admin.medios.editorial.report', $mediaOutlet) }}">Descargar informe Word</a>@endif
    </div>
    <p class="text-secondary">Configurá una sola vez la ubicación, identidad y forma de trabajo que NEURIA aplicará a las producciones de este medio.</p>
    @if($errors->any())<div class="alert alert-danger"><strong>Revisá los datos:</strong><ul class="mb-0">@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>@endif

    <form method="POST" action="{{ route('admin.medios.editorial.update', $mediaOutlet) }}">
        @csrf @method('PUT')
        <div class="accordion" id="editor">
            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#identity">Identidad editorial</button></h2>
                <div id="identity" class="accordion-collapse collapse show"><div class="accordion-body">
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label" for="name">Nombre del perfil <x-form-help text="Nombre interno para reconocer esta configuración editorial." /></label><input class="form-control" id="name" name="name" value="{{ old('name', $profile->name) }}" required></div>
                        <div class="col-md-6"><label class="form-label" for="language">Idioma <x-form-help text="Código de idioma y región. Ejemplo: es-AR." /></label><input class="form-control" id="language" name="language" value="{{ old('language', $profile->language) }}" required></div>
                        <div class="col-md-4"><label class="form-label" for="country">País <x-form-help text="Marco nacional para contextualizar e investigar. Ejemplo: Argentina." /></label><input class="form-control" id="country" name="identity[country]" value="{{ old('identity.country', $profile->identity['country'] ?? '') }}"></div>
                        <div class="col-md-4"><label class="form-label" for="province">Provincia o región <x-form-help text="Ámbito regional que NEURIA debe priorizar. Ejemplo: Formosa." /></label><input class="form-control" id="province" name="identity[province]" value="{{ old('identity.province', $profile->identity['province'] ?? '') }}"></div>
                        <div class="col-md-4"><label class="form-label" for="locality">Ciudad o localidad <x-form-help text="Lugar principal desde el cual buscar contexto local." /></label><input class="form-control" id="locality" name="identity[locality]" value="{{ old('identity.locality', $profile->identity['locality'] ?? '') }}"></div>
                        <div class="col-md-6"><label class="form-label" for="audience">Público destinatario</label><textarea class="form-control" id="audience" name="identity[audience]" rows="3">{{ old('identity.audience', $profile->identity['audience'] ?? '') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label" for="focus">Enfoque editorial</label><textarea class="form-control" id="focus" name="identity[focus]" rows="3">{{ old('identity.focus', $profile->identity['focus'] ?? '') }}</textarea></div>
                    </div>
                    <fieldset class="mt-4"><legend class="h6">Tono de comunicación <x-form-help text="Podés seleccionar varios; NEURIA los combinará según el pedido." /></legend><div class="row g-2">
                        @foreach(\App\Support\EditorialProfileOptions::TONES as $value => $label)<div class="col-sm-6 col-lg-3"><div class="form-check border rounded p-2 ps-5 h-100"><input class="form-check-input" id="tone_{{ strtolower($value) }}" type="checkbox" name="identity[tones][]" value="{{ $value }}" @checked(in_array($value, $selectedTones, true))><label class="form-check-label" for="tone_{{ strtolower($value) }}">{{ $label }}</label></div></div>@endforeach
                    </div></fieldset>
                    <fieldset class="mt-4"><legend class="h6">Estilo periodístico</legend><div class="row g-2">
                        @foreach(\App\Support\EditorialProfileOptions::STYLES as $value => $label)<div class="col-sm-6 col-lg-4"><div class="form-check border rounded p-2 ps-5 h-100"><input class="form-check-input" id="style_{{ strtolower($value) }}" type="checkbox" name="identity[styles][]" value="{{ $value }}" @checked(in_array($value, $selectedStyles, true))><label class="form-check-label" for="style_{{ strtolower($value) }}">{{ $label }}</label></div></div>@endforeach
                    </div></fieldset>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><label class="form-label" for="preferred_vocabulary">Vocabulario preferido</label><textarea class="form-control" id="preferred_vocabulary" name="identity[preferred_vocabulary]" rows="2">{{ old('identity.preferred_vocabulary', $profile->identity['preferred_vocabulary'] ?? '') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label" for="avoid_expressions">Expresiones a evitar</label><textarea class="form-control" id="avoid_expressions" name="identity[avoid_expressions]" rows="2">{{ old('identity.avoid_expressions', $profile->identity['avoid_expressions'] ?? '') }}</textarea></div>
                    </div>
                </div></div>
            </div>

            <div class="accordion-item">
                <h2 class="accordion-header"><button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#production">Producción de contenidos</button></h2>
                <div id="production" class="accordion-collapse collapse"><div class="accordion-body">
                    <fieldset><legend class="h6">Contenidos que puede producir</legend><div class="row g-2">
                        @foreach(\App\Support\EditorialProfileOptions::CONTENT_TYPES as $value => $label)<div class="col-sm-6 col-lg-4"><div class="form-check border rounded p-2 ps-5 h-100"><input class="form-check-input" id="content_{{ strtolower($value) }}" type="checkbox" name="production[content_types][]" value="{{ $value }}" @checked(in_array($value, $selectedContentTypes, true))><label class="form-check-label" for="content_{{ strtolower($value) }}">{{ $label }}</label></div></div>@endforeach
                    </div></fieldset>
                    <fieldset class="mt-4"><legend class="h6">Política de investigación <x-form-help text="Elegí una sola política general. La opción automática busca información y permite crear una nota útil cuando no hay una novedad puntual." /></legend><div class="vstack gap-2">
                        @foreach(\App\Support\EditorialProfileOptions::RESEARCH_POLICIES as $value => $label)<div class="form-check border rounded p-3 ps-5"><input class="form-check-input" id="research_{{ strtolower($value) }}" type="radio" name="production[research_policy]" value="{{ $value }}" @checked($researchPolicy === $value) required><label class="form-check-label fw-semibold" for="research_{{ strtolower($value) }}">{{ $label }}</label></div>@endforeach
                    </div></fieldset>
                    <div class="row g-2 mt-3">
                        @foreach(['prioritize_official_sources' => ['Priorizar fuentes oficiales', 'Primero organismos locales, provinciales y nacionales.'], 'allow_reliable_non_official_sources' => ['Permitir fuentes periodísticas confiables', 'Amplía la investigación cuando las fuentes oficiales no alcanzan.'], 'fallback_to_general_content' => ['Crear contenido general si no hay novedades', 'Permite notas explicativas, preventivas, históricas o de servicio.']] as $key => [$label, $help])
                            @php($checked = old('production.'.$key, $profile->production[$key] ?? true))
                            <div class="col-lg-4"><div class="form-check form-switch border rounded p-3 ps-5 h-100"><input type="hidden" name="production[{{ $key }}]" value="0"><input class="form-check-input" id="{{ $key }}" type="checkbox" name="production[{{ $key }}]" value="1" @checked($checked)><label class="form-check-label fw-semibold" for="{{ $key }}">{{ $label }}</label><div class="small text-secondary">{{ $help }}</div></div></div>
                        @endforeach
                    </div>
                    <div class="row g-3 mt-1">
                        <div class="col-md-6"><label class="form-label" for="preferred_length">Extensión preferida</label><input class="form-control" id="preferred_length" name="production[preferred_length]" value="{{ old('production.preferred_length', $profile->production['preferred_length'] ?? '') }}" placeholder="Ejemplo: entre 700 y 1.000 palabras"></div>
                        <div class="col-md-6"><label class="form-label" for="title_structure">Estructura del título</label><input class="form-control" id="title_structure" name="production[title_structure]" value="{{ old('production.title_structure', $profile->production['title_structure'] ?? '') }}" placeholder="Ejemplo: directo e informativo"></div>
                        <div class="col-md-6"><label class="form-label" for="summary_style">Estilo de bajada</label><textarea class="form-control" id="summary_style" name="production[summary_style]" rows="2">{{ old('production.summary_style', $profile->production['summary_style'] ?? '') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label" for="body_structure">Organización del cuerpo</label><textarea class="form-control" id="body_structure" name="production[body_structure]" rows="2">{{ old('production.body_structure', $profile->production['body_structure'] ?? '') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label" for="quote_preferences">Preferencias de citas</label><textarea class="form-control" id="quote_preferences" name="production[quote_preferences]" rows="2">{{ old('production.quote_preferences', $profile->production['quote_preferences'] ?? '') }}</textarea></div>
                        <div class="col-md-6"><label class="form-label" for="output_format">Formato de salida</label><input class="form-control" id="output_format" name="production[output_format]" value="{{ old('production.output_format', $profile->production['output_format'] ?? 'Texto plano sin etiquetas HTML') }}"></div>
                        <div class="col-12"><input type="hidden" name="production[use_subtitles]" value="0"><div class="form-check form-switch"><input class="form-check-input" id="use_subtitles" type="checkbox" name="production[use_subtitles]" value="1" @checked(old('production.use_subtitles', $profile->production['use_subtitles'] ?? true))><label class="form-check-label" for="use_subtitles">Usar subtítulos cuando ayuden a organizar la nota</label></div></div>
                        <div class="col-12"><label class="form-label" for="additional_instructions">Instrucciones adicionales autorizadas <x-form-help text="Indicaciones permanentes para este medio. No incluyas contraseñas, tokens ni datos sensibles." /></label><textarea class="form-control" id="additional_instructions" name="additional_instructions" rows="3">{{ old('additional_instructions', $profile->additional_instructions) }}</textarea></div>
                    </div>
                </div></div>
            </div>
        </div>
        <div class="card card-body mt-3"><label class="form-label" for="change_note">Motivo del cambio <x-form-help text="Breve explicación para el historial de versiones." /></label><input class="form-control" id="change_note" name="change_note" value="{{ old('change_note') }}"></div>
        <button class="btn btn-primary mt-3">Guardar y crear versión</button>
    </form>
</x-layouts.app>
