<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\EditorialBrief;
use App\Models\EditorialBriefMedia;
use App\Models\GeneratedDraft;
use App\Services\AuditService;
use App\Services\ContentAvailabilityService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class EditorialBriefMediaVisibilityController extends Controller
{
    public function suspend(Request $request, EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia, ContentAvailabilityService $availability, AuditService $audit): RedirectResponse
    {
        $content = $this->content($request, $editorialBrief, $editorialBriefMedia, 'DISPONIBLE');
        $availability->suspend($content, $request->user(), 'Suspendido desde el módulo Redacción.');
        $audit->record($request, 'SUSPENDER_COPIA_REDACCION', 'REDACCION', $editorialBriefMedia, ['content_public_id' => $content->public_id]);

        return back()->with('success', 'La copia dejó de estar visible para el sitio cliente.');
    }

    public function reactivate(Request $request, EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia, ContentAvailabilityService $availability, AuditService $audit): RedirectResponse
    {
        $content = $this->content($request, $editorialBrief, $editorialBriefMedia, 'SUSPENDIDO');
        $availability->reactivate($content, $request->user(), 'Reactivado desde el módulo Redacción.');
        $audit->record($request, 'REACTIVAR_COPIA_REDACCION', 'REDACCION', $editorialBriefMedia, ['content_public_id' => $content->public_id]);

        return back()->with('success', 'La copia volvió a estar visible para el sitio cliente.');
    }

    public function retire(Request $request, EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia, ContentAvailabilityService $availability, AuditService $audit): RedirectResponse
    {
        $content = $this->content($request, $editorialBrief, $editorialBriefMedia);
        abort_unless(in_array($content->status, ['DISPONIBLE', 'SUSPENDIDO'], true), 409);
        $availability->retire($content, $request->user(), 'Retirado desde el módulo Redacción.');
        $audit->record($request, 'RETIRAR_COPIA_REDACCION', 'REDACCION', $editorialBriefMedia, ['content_public_id' => $content->public_id]);

        return back()->with('success', 'La copia fue retirada del sitio cliente.');
    }

    private function content(Request $request, EditorialBrief $editorialBrief, EditorialBriefMedia $editorialBriefMedia, ?string $requiredStatus = null): GeneratedDraft
    {
        abort_unless($request->user()?->hasPermission('REDACCION.MODIFICAR'), 403);
        abort_unless($editorialBriefMedia->editorial_brief_id === $editorialBrief->id, 404);
        $content = $editorialBriefMedia->apiContent()->firstOrFail();
        if ($requiredStatus !== null) {
            abort_unless($content->status === $requiredStatus, 409);
        }

        return $content;
    }
}
