<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEditorialBriefMediaRequest;
use App\Models\EditorialBrief;
use App\Models\EditorialBriefMedia;
use App\Services\AuditService;
use App\Services\EditorialBriefPublicationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class EditorialBriefMediaController extends Controller
{
    public function index(EditorialBrief $editorialBrief): View
    {
        $editorialBrief->load(['mediaCopies.mediaOutlet.organization', 'mediaCopies.apiContent', 'mediaCopies.assets']);

        return view('admin.editorial-office.media-index', compact('editorialBrief'));
    }

    public function edit(EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia): View
    {
        abort_unless($editorialBriefMedia->editorial_brief_id === $editorialBrief->id, 404);
        $editorialBriefMedia->load(['mediaOutlet.organization', 'assets']);

        return view('admin.editorial-office.media-edit', compact('editorialBrief', 'editorialBriefMedia'));
    }

    public function update(UpdateEditorialBriefMediaRequest $request, EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia, AuditService $audit, EditorialBriefPublicationService $publications): RedirectResponse
    {
        abort_unless($editorialBriefMedia->editorial_brief_id === $editorialBrief->id, 404);
        $data = $request->validated();
        $assets = $data['assets'] ?? [];
        unset($data['assets']);

        DB::transaction(function () use ($editorialBriefMedia, $data, $assets, $publications, $request): void {
            $editorialBriefMedia->update([...$data, 'body' => strip_tags($data['body']), 'status' => 'PERSONALIZADA', 'personalized_at' => now()]);
            $editorialBriefMedia->assets()->delete();
            foreach ($assets as $position => $asset) {
                $editorialBriefMedia->assets()->create([
                    ...$asset,
                    'sort_order' => $position,
                    'is_active' => (bool) ($asset['is_active'] ?? false),
                ]);
            }
            $publications->publish($editorialBriefMedia, $request->user());
        });
        $audit->record($request, 'PERSONALIZAR_COPIA_REDACCION', 'REDACCION', $editorialBriefMedia, ['media_outlet_id' => $editorialBriefMedia->media_outlet_id, 'assets_count' => count($assets)]);

        return redirect()->route('admin.redaccion.media.index', $editorialBrief)->with('success', 'Copia personalizada guardada.');
    }
}
