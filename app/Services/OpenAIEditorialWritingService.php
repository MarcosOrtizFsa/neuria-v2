<?php

namespace App\Services;

use App\Models\EditorialBrief;
use App\Support\EditorialBriefOptions;

class OpenAIEditorialWritingService
{
    public function __construct(private readonly OpenAIResponsesClient $client) {}

    /** @return array<string, mixed> */
    public function generate(EditorialBrief $brief): array
    {
        $brief->loadMissing('writingStyle');
        $payload = [
            'model' => config('services.openai.writing_model'),
            'instructions' => $this->instructions($brief),
            'input' => json_encode([
                'bajada_de_linea' => $brief->context_task,
                'tipo' => EditorialBriefOptions::TEXT_TYPES[$brief->text_type],
                'tonos' => collect($brief->tones)->map(fn (string $tone): string => EditorialBriefOptions::TONES[$tone])->all(),
                'nivel_de_lenguaje' => EditorialBriefOptions::LANGUAGE_LEVELS[$brief->language_level],
                'extension' => EditorialBriefOptions::LENGTHS[$brief->length_format],
                'formato' => EditorialBriefOptions::PARAGRAPH_FORMATS[$brief->paragraph_format],
                'citas' => EditorialBriefOptions::CITATION_STYLES[$brief->citation_style],
                'nombre_de_referencia_profesional' => $brief->writingStyle?->name,
                'referencia_de_estilo' => $brief->writingStyle?->traits,
            ], JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR),
            'max_output_tokens' => config('services.openai.max_output_tokens'),
            'text' => ['format' => ['type' => 'json_schema', 'name' => 'editorial_brief_result', 'strict' => true, 'schema' => $this->schema()]],
        ];

        if ($brief->citation_style !== 'NONE' && config('services.openai.web_search')) {
            $payload['tools'] = [['type' => 'web_search']];
            $payload['tool_choice'] = 'required';
        }

        return $this->client->create($payload);
    }

    private function instructions(EditorialBrief $brief): string
    {
        $role = $brief->writingStyle
            ? "Actuá como periodista profesional tomando como referencia editorial el estilo denominado {$brief->writingStyle->name} y aplicando exclusivamente los rasgos descriptivos proporcionados."
            : 'Actuá como periodista profesional.';

        return implode(' ', [
            $role,
            'Trabajás como redactor periodístico de NEURIA.',
            'Interpretá la bajada de línea como contexto y tarea editorial, y entregá únicamente el cuerpo del texto solicitado.',
            'No agregues título, volanta ni bajada: serán completados por una persona.',
            'Respetá el tipo, tonos, nivel, extensión, formato y política de citas indicados.',
            'Los rasgos de estilo son referencias abstractas: aplicalos sin copiar frases, imitar de manera identificable ni atribuir el texto a otra persona.',
            'Diferenciá hechos, inferencias y opinión. No inventes datos, citas, acusaciones ni fuentes.',
            $brief->citation_style === 'NONE' ? 'No incluyas enlaces, bibliografía ni menciones de fuentes.' : 'Usá únicamente fuentes realmente consultadas y atribuibles.',
            'No incluyas explicaciones del proceso, avisos de borrador ni etiquetas HTML.',
        ]);
    }

    /** @return array<string, mixed> */
    private function schema(): array
    {
        return [
            'type' => 'object',
            'properties' => ['body' => ['type' => 'string']],
            'required' => ['body'],
            'additionalProperties' => false,
        ];
    }
}
