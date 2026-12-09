<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateEditorialBriefMediaRequest;
use App\Models\EditorialBrief;
use App\Models\EditorialBriefMedia;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class EditorialBriefMediaController extends Controller
{
    public function index(EditorialBrief $editorialBrief): View
    {
        $editorialBrief->load(['mediaCopies.mediaOutlet.organization']);

        return view('admin.editorial-office.media-index', compact('editorialBrief'));
    }

    public function edit(EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia): View
    {
        abort_unless($editorialBriefMedia->editorial_brief_id === $editorialBrief->id, 404);
        $editorialBriefMedia->load('mediaOutlet.organization');

        return view('admin.editorial-office.media-edit', compact('editorialBrief', 'editorialBriefMedia'));
    }

    public function update(UpdateEditorialBriefMediaRequest $request, EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia, AuditService $audit): RedirectResponse
    {
        abort_unless($editorialBriefMedia->editorial_brief_id === $editorialBrief->id, 404);
        $editorialBriefMedia->update([...$request->validated(), 'body' => strip_tags($request->validated('body')), 'status' => 'PERSONALIZADA', 'personalized_at' => now()]);
        $audit->record($request, 'PERSONALIZAR_COPIA_REDACCION', 'REDACCION', $editorialBriefMedia, ['media_outlet_id' => $editorialBriefMedia->media_outlet_id]);

        return redirect()->route('admin.redaccion.media.index', $editorialBrief)->with('success', 'Copia personalizada guardada.');
    }
}
