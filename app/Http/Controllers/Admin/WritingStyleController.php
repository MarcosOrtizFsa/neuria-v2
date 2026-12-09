<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreWritingStyleRequest;
use App\Models\WritingStyle;
use App\Services\AuditService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class WritingStyleController extends Controller
{
    public function index(): View
    {
        $styles = WritingStyle::query()->with('creator:id,name,last_name')->orderBy('name')->get();

        return view('admin.editorial-office.styles', compact('styles'));
    }

    public function store(StoreWritingStyleRequest $request, AuditService $audit): RedirectResponse
    {
        $style = WritingStyle::create([...$request->validated(), 'created_by' => $request->user()->id, 'is_active' => true]);
        $audit->record($request, 'CREAR_ESTILO_REDACCION', 'REDACCION', $style);

        return back()->with('success', 'Referencia de estilo agregada.');
    }

    public function destroy(Request $request, WritingStyle $writingStyle, AuditService $audit): RedirectResponse
    {
        abort_unless($request->user()->hasPermission('REDACCION.CONFIGURAR'), 403);
        $writingStyle->update(['is_active' => false]);
        $audit->record($request, 'DESACTIVAR_ESTILO_REDACCION', 'REDACCION', $writingStyle);

        return back()->with('success', 'Referencia de estilo desactivada.');
    }
}
