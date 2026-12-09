<?php

namespace App\Jobs;

use App\Models\AuditLog;
use App\Models\EditorialBrief;
use App\Services\OpenAIEditorialWritingService;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Str;
use Throwable;

class GenerateEditorialBrief implements ShouldQueue
{
    use Queueable;

    public int $tries = 3;

    public int $timeout = 300;

    /**
     * Create a new job instance.
     */
    public function __construct(public int $editorialBriefId) {}

    public function backoff(): array
    {
        return [10, 30, 90];
    }

    /**
     * Execute the job.
     */
    public function handle(OpenAIEditorialWritingService $openAI): void
    {
        $brief = EditorialBrief::findOrFail($this->editorialBriefId);
        if ($brief->status === 'COMPLETADA') {
            return;
        }

        $brief->update(['status' => 'PROCESANDO', 'started_at' => now(), 'error_message' => null]);
        $result = $openAI->generate($brief);
        $brief->update([
            'status' => 'COMPLETADA',
            'body' => strip_tags($result['data']['body']),
            'model' => $result['model'],
            'openai_response_id' => $result['id'],
            'input_tokens' => $result['usage']['input_tokens'] ?? null,
            'output_tokens' => $result['usage']['output_tokens'] ?? null,
            'total_tokens' => $result['usage']['total_tokens'] ?? null,
            'generated_at' => now(),
        ]);
        AuditLog::create(['user_id' => $brief->requested_by, 'action' => 'GENERAR_BAJADA_REDACCION', 'module' => 'REDACCION', 'auditable_type' => $brief->getMorphClass(), 'auditable_id' => $brief->id, 'result' => 'SUCCESS']);
    }

    public function failed(?Throwable $exception): void
    {
        $brief = EditorialBrief::find($this->editorialBriefId);
        if (! $brief) {
            return;
        }

        $brief->update(['status' => 'ERROR', 'error_message' => Str::limit($exception?->getMessage() ?? 'Error desconocido', 2000)]);
        AuditLog::create(['user_id' => $brief->requested_by, 'action' => 'GENERAR_BAJADA_REDACCION', 'module' => 'REDACCION', 'auditable_type' => $brief->getMorphClass(), 'auditable_id' => $brief->id, 'result' => 'ERROR', 'metadata' => ['message' => Str::limit($exception?->getMessage() ?? 'Error desconocido', 500)]]);
    }
}
