@php($values = $configuration ?? [])
<div class="card card-body mb-4">
    <h2 class="h5">Configuración de la tarea</h2>
    <div class="row g-3">
        <div class="col-12"><label class="form-label" for="media_channel_id">Medio y canal de destino * <x-form-help text="Elegí dónde se entregará la nota. Ejemplo: ISFD · ISFD.COM.AR (WEB). El contenido quedará disponible únicamente para ese medio mediante su API." /></label><select class="form-select" id="media_channel_id" name="media_channel_id" required><option value="">Seleccionar destino</option>@foreach($mediaChannels as $channel)<option value="{{ $channel->id }}" @selected((int) old('media_channel_id', $values['media_channel_id'] ?? 0) === $channel->id)>{{ $channel->mediaOutlet->name }} · {{ $channel->name }} ({{ $channel->type }})</option>@endforeach</select><div class="form-text">Cada resultado válido ingresará al circuito editorial y quedará disponible para este cliente por API.</div></div>
        <div class="col-md-8"><label class="form-label" for="name">Nombre * <x-form-help text="Nombre interno para reconocer la tarea. Ejemplo: Novedades educativas de lunes, miércoles y viernes." /></label><input class="form-control" id="name" name="name" required maxlength="150" value="{{ old('name', $values['name'] ?? '') }}"></div>
        <div class="col-md-4"><label class="form-label" for="language">Idioma <x-form-help text="Código de idioma y región usado para redactar. Para español de Argentina utilizá es-AR." /></label><input class="form-control" id="language" name="language" value="{{ old('language', $values['language'] ?? 'es-AR') }}"></div>
        <div class="col-12"><label class="form-label" for="topic">Tema a investigar * <x-form-help text="Define qué debe buscar la IA en cada ejecución. Ejemplo: Tecnología, innovación y novedades educativas de Argentina." /></label><textarea class="form-control" id="topic" name="topic" rows="3" required>{{ old('topic', $values['topic'] ?? '') }}</textarea></div>
        <div class="col-md-6"><label class="form-label" for="instructions">Instrucciones <x-form-help text="Indicaciones operativas para la búsqueda y la nota. Ejemplo: priorizar novedades de las últimas 24 horas, explicar antecedentes y evitar repetir noticias anteriores." /></label><textarea class="form-control" id="instructions" name="instructions" rows="4">{{ old('instructions', $values['instructions'] ?? '') }}</textarea></div>
        <div class="col-md-6"><label class="form-label" for="editorial_approach">Enfoque editorial <x-form-help text="Define la perspectiva particular de esta tarea. Complementa la línea editorial del medio. Ejemplo: enfoque didáctico, claro y útil para docentes." /></label><textarea class="form-control" id="editorial_approach" name="editorial_approach" rows="4">{{ old('editorial_approach', $values['editorial_approach'] ?? '') }}</textarea></div>
        <div class="col-12"><label class="form-label" for="domains_text">Dominios permitidos, uno por línea * <x-form-help text="Sitios concretos donde OpenAI puede investigar. Escribí solo dominios, uno por línea; por ejemplo argentina.gob.ar o unesco.org. No agregues rutas completas." /></label><textarea class="form-control" id="domains_text" name="domains_text" rows="3" required placeholder="argentina.gob.ar&#10;indec.gob.ar">{{ old('domains_text', isset($values['domains']) ? implode("\n", $values['domains']) : '') }}</textarea><div class="form-text">La IA solo podrá buscar dentro de estos dominios. No escribas una fuente genérica como “tal medio”.</div></div>
    </div>
</div>
<div class="card card-body mb-4">
    <h2 class="h5">Imágenes</h2>
    <p class="text-secondary">Definí cómo debe acompañarse visualmente cada nota. NEURIA conservará el origen, la licencia, la autoría y la atribución cuando utilice una imagen externa.</p>
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label" for="image_strategy">Estrategia de imagen * <x-form-help text="Híbrida prioriza imágenes autorizadas para hechos reales, genera una ilustración con IA para temas conceptuales y utiliza la imagen institucional como respaldo." /></label>
            <select class="form-select" id="image_strategy" name="image_strategy" required>
                @foreach(['AUTO_HYBRID' => 'Automática híbrida (recomendada)', 'AI_GENERATED' => 'Generar una ilustración con IA', 'LICENSED_SEARCH' => 'Buscar una imagen con licencia', 'MEDIA_DEFAULT' => 'Usar la imagen predeterminada del medio', 'NONE' => 'No adjuntar imagen'] as $key => $label)
                    <option value="{{ $key }}" @selected(old('image_strategy', $values['image_strategy'] ?? 'AUTO_HYBRID') === $key)>{{ $label }}</option>
                @endforeach
            </select>
            <div class="form-text">Las imágenes de IA se tratarán como ilustrativas, no como fotografías documentales.</div>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="image_orientation">Orientación * <x-form-help text="Horizontal funciona mejor para portales de noticias; cuadrada para redes sociales; vertical para historias o piezas móviles." /></label>
            <select class="form-select" id="image_orientation" name="image_orientation" required>
                @foreach(['LANDSCAPE' => 'Horizontal', 'SQUARE' => 'Cuadrada', 'PORTRAIT' => 'Vertical'] as $key => $label)
                    <option value="{{ $key }}" @selected(old('image_orientation', $values['image_orientation'] ?? 'LANDSCAPE') === $key)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-3">
            <label class="form-label" for="image_review_policy">Revisión * <x-form-help text="La revisión obligatoria evita que una imagen inadecuada se entregue automáticamente. Seguir publicación aplica la misma política elegida para la nota." /></label>
            <select class="form-select" id="image_review_policy" name="image_review_policy" required>
                <option value="REQUIRED" @selected(old('image_review_policy', $values['image_review_policy'] ?? 'REQUIRED') === 'REQUIRED')>Revisión humana obligatoria</option>
                <option value="FOLLOW_PUBLICATION" @selected(old('image_review_policy', $values['image_review_policy'] ?? 'REQUIRED') === 'FOLLOW_PUBLICATION')>Seguir política de publicación</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="image_fallback_policy">Si no se obtiene una imagen válida * <x-form-help text="La opción recomendada intenta usar la imagen institucional del medio y, si tampoco existe, deja el contenido pendiente para revisión." /></label>
            <select class="form-select" id="image_fallback_policy" name="image_fallback_policy" required>
                <option value="MEDIA_DEFAULT_THEN_REVIEW" @selected(old('image_fallback_policy', $values['image_fallback_policy'] ?? 'MEDIA_DEFAULT_THEN_REVIEW') === 'MEDIA_DEFAULT_THEN_REVIEW')>Imagen del medio; luego revisión (recomendada)</option>
                <option value="PENDING_REVIEW" @selected(old('image_fallback_policy', $values['image_fallback_policy'] ?? 'MEDIA_DEFAULT_THEN_REVIEW') === 'PENDING_REVIEW')>Dejar pendiente para revisión</option>
                <option value="NO_IMAGE" @selected(old('image_fallback_policy', $values['image_fallback_policy'] ?? 'MEDIA_DEFAULT_THEN_REVIEW') === 'NO_IMAGE')>Continuar sin imagen</option>
            </select>
        </div>
        <div class="col-md-6">
            <label class="form-label" for="image_style">Estilo e instrucciones visuales <x-form-help text="Indicaciones para la búsqueda o generación. Ejemplo: estilo institucional, colores sobrios, sin texto incrustado y sin representar personas identificables." /></label>
            <textarea class="form-control" id="image_style" name="image_style" rows="3" maxlength="1000" placeholder="Estilo institucional, claro, sin texto incrustado...">{{ old('image_style', $values['image_style'] ?? '') }}</textarea>
        </div>
    </div>
    <div class="alert alert-info mt-3 mb-0"><strong>Metadatos automáticos:</strong> la imagen se preparará con texto alternativo y epígrafe. Si proviene de Internet, también conservará URL, proveedor, autor, licencia, atribución y fecha de consulta.</div>
</div>
<div class="card card-body mb-4">
    <h2 class="h5">Programación</h2>
    <div class="row g-3">
        <div class="col-md-4"><label class="form-label" for="frequency">Frecuencia * <x-form-help text="Indica cada cuánto se evalúa la tarea. Días elegidos permite seleccionar varios días; Semanal utiliza el día seleccionado." /></label><select class="form-select" id="frequency" name="frequency" required>@foreach(['DAILY'=>'Todos los días','SELECTED_DAYS'=>'Días elegidos','WEEKLY'=>'Semanal'] as $key=>$label)<option value="{{ $key }}" @selected(old('frequency', $values['frequency'] ?? 'SELECTED_DAYS') === $key)>{{ $label }}</option>@endforeach</select></div>
        <div class="col-md-4"><label class="form-label" for="time">Hora local * <x-form-help text="Hora en que NEURIA incorporará la tarea a la cola. Se interpreta usando la zona horaria indicada a la derecha." /></label><input class="form-control" type="time" id="time" name="time" required value="{{ old('time', $values['time'] ?? '12:00') }}"></div>
        <div class="col-md-4"><label class="form-label" for="timezone">Zona horaria * <x-form-help text="Zona IANA usada para calcular el horario, incluso con cambios estacionales. Para Argentina utilizá America/Argentina/Buenos_Aires." /></label><input class="form-control" id="timezone" name="timezone" required value="{{ old('timezone', $values['timezone'] ?? 'America/Argentina/Buenos_Aires') }}"></div>
        <div class="col-12"><span class="form-label d-block">Días <x-form-help text="Seleccioná los días en los que debe ejecutarse. Con Todos los días, NEURIA contempla los siete días aunque estas casillas no modifiquen el cálculo." /></span>@foreach([1=>'Lunes',2=>'Martes',3=>'Miércoles',4=>'Jueves',5=>'Viernes',6=>'Sábado',7=>'Domingo'] as $day=>$label)<label class="form-check form-check-inline"><input class="form-check-input" type="checkbox" name="days[]" value="{{ $day }}" @checked(in_array($day, old('days', $values['days'] ?? [1,2,3,4,5])))><span class="form-check-label">{{ $label }}</span></label>@endforeach</div>
        <div class="col-md-3"><label class="form-label" for="min_characters">Mínimo de caracteres <x-form-help text="Extensión mínima aceptada para el cuerpo. Si la IA entrega menos, NEURIA intenta corregir la longitud y puede marcar el resultado como inválido." /></label><input class="form-control" type="number" id="min_characters" name="min_characters" min="200" value="{{ old('min_characters', $values['min_characters'] ?? 700) }}"></div>
        <div class="col-md-3"><label class="form-label" for="max_characters">Máximo de caracteres <x-form-help text="Extensión máxima del cuerpo, incluyendo espacios. No incluye el título ni la lista de fuentes." /></label><input class="form-control" type="number" id="max_characters" name="max_characters" min="200" value="{{ old('max_characters', $values['max_characters'] ?? 1000) }}"></div>
        <div class="col-md-3"><label class="form-label">Distribución <x-form-help text="Un resultado válido entra en Agencia de Noticias y queda disponible en la API privada del medio seleccionado." /></label><input class="form-control" value="Agencia + API del medio" disabled><div class="form-text">El cliente podrá sincronizar y editar el contenido.</div></div>
        <div class="col-md-3"><label class="form-label" for="no_news_policy">Sin novedades <x-form-help text="Si no existen fuentes recientes y suficientes, NEURIA registra Sin novedades. No inventa una nota y no aplica el cargo comercial de una producción válida." /></label><select class="form-select" id="no_news_policy" name="no_news_policy"><option value="NO_CONTENT">Registrar sin novedades, sin inventar nota</option></select></div>
        <div class="col-md-6"><label class="form-label" for="publication_policy">Estado de publicación * <x-form-help text="Publicar automáticamente expone la nota por API al cliente apenas supera la validación técnica. Pendiente de revisión exige que un administrador la apruebe desde Contenidos." /></label><select class="form-select" id="publication_policy" name="publication_policy" required><option value="AUTOMATIC" @selected(old('publication_policy', $values['publication_policy'] ?? 'AUTOMATIC') === 'AUTOMATIC')>Publicar automáticamente</option><option value="PENDING_REVIEW" @selected(old('publication_policy', $values['publication_policy'] ?? 'AUTOMATIC') === 'PENDING_REVIEW')>Dejar pendiente de revisión</option></select></div>
        <div class="col-md-6"><label class="form-label" for="notification_email">Correo de notificación <x-form-help text="Si completás este campo, NEURIA enviará por correo la nota generada, su estado y las fuentes. Dejalo vacío para no enviar notificaciones." /></label><input class="form-control" type="email" id="notification_email" name="notification_email" maxlength="254" value="{{ old('notification_email', $values['notification_email'] ?? '') }}" placeholder="redaccion@medio.com"><div class="form-text">El mensaje se enviará cuando finalice correctamente la producción.</div></div>
    </div>
</div>
