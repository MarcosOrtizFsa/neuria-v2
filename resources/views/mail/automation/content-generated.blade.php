<x-mail::message>
# Nueva nota generada por NEURIA

**{{ $draft->title }}**

Medio: {{ $draft->destination->mediaOutlet->name }}<br>
Canal: {{ $draft->destination->mediaChannel->name }}<br>
Estado: {{ $draft->status === 'DISPONIBLE' ? 'Disponible para sincronizar por API' : 'Pendiente de revisión en NEURIA' }}

{{ $draft->summary }}

---

{!! nl2br(e($draft->body)) !!}

@if($draft->research->sources->isNotEmpty())
## Fuentes

@foreach($draft->research->sources as $source)
- [{{ $source->title }}]({{ $source->url }})@if($source->publisher) — {{ $source->publisher }}@endif
@endforeach
@endif

<x-mail::button :url="route('admin.contenidos.show', $draft)">
Ver contenido en NEURIA
</x-mail::button>

Saludos,<br>
{{ config('app.name') }}
</x-mail::message>
