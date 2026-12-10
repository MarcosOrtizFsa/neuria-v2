<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEditorialBriefRequest;
use App\Http\Requests\UpdateEditorialBriefResultRequest;
use App\Jobs\GenerateEditorialBrief;
use App\Models\EditorialBrief;
use App\Models\MediaOutlet;
use App\Models\WritingStyle;
use App\Services\AuditService;
use App\Services\EditorialBriefPublicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EditorialBriefController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {
        $filters = $request->validate(['q' => ['nullable', 'string', 'max:100'], 'status' => ['nullable', 'string', 'max:40']]);
        $briefs = EditorialBrief::query()
            ->with(['requester:id,name,last_name', 'writingStyle:id,name'])
            ->withCount('mediaCopies')
            ->when($filters['q'] ?? null, fn ($query, string $search) => $query->where(fn ($nested) => $nested->where('context_task', 'like', "%{$search}%")->orWhere('title', 'like', "%{$search}%")))
            ->when($filters['status'] ?? null, fn ($query, string $status) => $query->where('status', $status))
            ->latest('id')
            ->paginate(15)
            ->withQueryString();

        return view('admin.editorial-office.index', compact('briefs', 'filters'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $styles = WritingStyle::query()->where('is_active', true)->orderBy('name')->get();

        return view('admin.editorial-office.create', compact('styles'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(StoreEditorialBriefRequest $request, AuditService $audit): RedirectResponse
    {
        $brief = EditorialBrief::create([...$request->validated(), 'requested_by' => $request->user()->id, 'status' => 'PENDIENTE']);
        $audit->record($request, 'CREAR_BAJADA_REDACCION', 'REDACCION', $brief);
        GenerateEditorialBrief::dispatch($brief->id);

        return redirect()->route('admin.redaccion.show', $brief)->with('success', 'La bajada fue enviada a OpenAI.');
    }

    /**
     * Display the specified resource.
     */
    public function show(EditorialBrief $editorialBrief): View
    {
        $editorialBrief->load(['writingStyle', 'mediaCopies']);
        $mediaOutlets = MediaOutlet::query()->with('organization:id,name')->where('status', 'ACTIVO')->orderBy('name')->get();

        return view('admin.editorial-office.show', compact('editorialBrief', 'mediaOutlets'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(EditorialBrief $editorialBrief): RedirectResponse
    {
        return redirect()->route('admin.redaccion.show', $editorialBrief);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(UpdateEditorialBriefResultRequest $request, EditorialBrief $editorialBrief, AuditService $audit, EditorialBriefPublicationService $publications): RedirectResponse
    {
        abort_unless($editorialBrief->status === 'COMPLETADA' || $editorialBrief->status === 'DISTRIBUIDA', 409);
        $data = $request->validated();
        DB::transaction(function () use ($editorialBrief, $data, $request, $publications): void {
            $editorialBrief->update([
                'overline' => $data['overline'] ?? null,
                'title' => $data['title'],
                'summary' => $data['summary'],
                'body' => strip_tags($data['body']),
                'status' => 'DISTRIBUIDA',
            ]);
            foreach ($data['media_ids'] as $mediaOutletId) {
                $copy = $editorialBrief->mediaCopies()->firstOrCreate(
                    ['media_outlet_id' => $mediaOutletId],
                    ['overline' => $data['overline'] ?? null, 'title' => $data['title'], 'summary' => $data['summary'], 'body' => strip_tags($data['body']), 'status' => 'BORRADOR'],
                );
                $publications->publish($copy, $request->user());
            }
        });
        $audit->record($request, 'DISTRIBUIR_BAJADA_REDACCION', 'REDACCION', $editorialBrief, ['media_ids' => $data['media_ids']]);

        return redirect()->route('admin.redaccion.media.index', $editorialBrief)->with('success', 'Se crearon las copias editoriales para los medios seleccionados.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Request $request, EditorialBrief $editorialBrief, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('REDACCION.BAJA'), 403);
        $audit->record($request, 'ELIMINAR_BAJADA_REDACCION', 'REDACCION', $editorialBrief);
        $editorialBrief->delete();

        return redirect()->route('admin.redaccion.index')->with('success', 'Bajada de línea eliminada.');
    }

    public function retry(Request $request, EditorialBrief $editorialBrief, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('REDACCION.MODIFICAR'), 403);
        abort_unless(in_array($editorialBrief->status, ['COMPLETADA', 'ERROR'], true), 409);
        $editorialBrief->update(['status' => 'PENDIENTE', 'body' => null, 'model' => null, 'openai_response_id' => null, 'error_message' => null, 'started_at' => null, 'generated_at' => null]);
        GenerateEditorialBrief::dispatch($editorialBrief->id);
        $audit->record($request, 'REPROCESAR_BAJADA_REDACCION', 'REDACCION', $editorialBrief);

        return redirect()->route('admin.redaccion.show', $editorialBrief)->with('success', 'La bajada fue enviada nuevamente a OpenAI.');
    }
}
