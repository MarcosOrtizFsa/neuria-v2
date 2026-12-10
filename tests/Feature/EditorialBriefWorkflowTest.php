<?php

namespace Tests\Feature;

use App\Jobs\GenerateEditorialBrief;
use App\Models\EditorialBrief;
use App\Models\MediaOutlet;
use App\Models\Role;
use App\Models\User;
use App\Models\WritingStyle;
use App\Services\MediaCredentialService;
use App\Services\OpenAIEditorialWritingService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\Client\Request;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class EditorialBriefWorkflowTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_creates_brief_and_dispatches_openai_job(): void
    {
        Queue::fake([GenerateEditorialBrief::class]);
        $root = $this->root();

        $response = $this->actingAs($root)->post(route('admin.redaccion.store'), $this->briefData());

        $brief = EditorialBrief::firstOrFail();
        $response->assertRedirect(route('admin.redaccion.show', $brief));
        $this->assertSame('PENDIENTE', $brief->status);
        $this->assertSame(['SEVERO', 'PROVOCADOR'], $brief->tones);
        Queue::assertPushed(GenerateEditorialBrief::class, fn (GenerateEditorialBrief $job): bool => $job->editorialBriefId === $brief->id);
        $this->assertDatabaseHas('audit_logs', ['action' => 'CREAR_BAJADA_REDACCION', 'auditable_id' => $brief->id]);
    }

    public function test_job_generates_body_and_records_usage_without_html(): void
    {
        config(['services.openai.key' => 'test-key', 'services.openai.web_search' => true]);
        Http::preventStrayRequests();
        Http::fake(['https://api.openai.com/v1/responses' => Http::response($this->openAIResponse('<p>Texto periodístico generado.</p>'))]);
        $brief = EditorialBrief::factory()->for($this->root(), 'requester')->create(['citation_style' => 'FOOTER']);

        (new GenerateEditorialBrief($brief->id))->handle(app(OpenAIEditorialWritingService::class));

        $brief->refresh();
        $this->assertSame('COMPLETADA', $brief->status);
        $this->assertSame('Texto periodístico generado.', $brief->body);
        $this->assertSame(150, $brief->total_tokens);
        Http::assertSent(function (Request $request): bool {
            return $request->url() === 'https://api.openai.com/v1/responses'
                && $request->data()['tools'][0]['type'] === 'web_search'
                && str_contains($request->data()['instructions'], 'Actuá como periodista profesional.')
                && ! str_contains($request->body(), 'nria_');
        });
    }

    public function test_selected_reference_is_explicit_in_professional_role_prompt(): void
    {
        config(['services.openai.key' => 'test-key']);
        Http::preventStrayRequests();
        Http::fake(['https://api.openai.com/v1/responses' => Http::response($this->openAIResponse('Texto generado.'))]);
        $root = $this->root();
        $style = WritingStyle::factory()->for($root, 'creator')->create(['name' => 'Referencia argumentativa', 'traits' => 'Argumentación lógica, frases breves y cierre contundente.']);
        $brief = EditorialBrief::factory()->for($root, 'requester')->for($style, 'writingStyle')->create(['citation_style' => 'NONE']);

        app(OpenAIEditorialWritingService::class)->generate($brief);

        Http::assertSent(function (Request $request): bool {
            $input = json_decode($request->data()['input'], true, flags: JSON_THROW_ON_ERROR);

            return str_contains($request->data()['instructions'], 'Actuá como periodista profesional tomando como referencia editorial el estilo denominado Referencia argumentativa')
                && $input['nombre_de_referencia_profesional'] === 'Referencia argumentativa'
                && $input['referencia_de_estilo'] === 'Argumentación lógica, frases breves y cierre contundente.';
        });
    }

    public function test_human_review_creates_independent_copies_for_selected_media(): void
    {
        $root = $this->root();
        $brief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'COMPLETADA', 'body' => 'Texto general']);
        $firstMedia = MediaOutlet::factory()->create(['name' => 'Medio Uno']);
        $secondMedia = MediaOutlet::factory()->create(['name' => 'Medio Dos']);

        $response = $this->actingAs($root)->put(route('admin.redaccion.update', $brief), [
            'overline' => 'Debate provincial',
            'title' => 'Título humano',
            'summary' => 'Bajada completada por la redacción.',
            'body' => 'Texto general revisado.',
            'media_ids' => [$firstMedia->id, $secondMedia->id],
        ]);

        $response->assertRedirect(route('admin.redaccion.media.index', $brief));
        $this->assertSame('DISTRIBUIDA', $brief->fresh()->status);
        $this->assertSame(2, $brief->mediaCopies()->count());
        $this->assertDatabaseHas('generated_drafts', ['media_outlet_id' => $firstMedia->id, 'origin' => 'REDACCION', 'status' => 'DISPONIBLE']);
        $this->assertDatabaseHas('generated_drafts', ['media_outlet_id' => $secondMedia->id, 'origin' => 'REDACCION', 'status' => 'DISPONIBLE']);
        $this->assertDatabaseHas('editorial_brief_media', ['media_outlet_id' => $firstMedia->id, 'title' => 'Título humano', 'body' => 'Texto general revisado.']);
        $this->assertDatabaseHas('editorial_brief_media', ['media_outlet_id' => $secondMedia->id, 'title' => 'Título humano', 'body' => 'Texto general revisado.']);
    }

    public function test_media_credential_reads_only_its_redaction_content_through_api(): void
    {
        $root = $this->root();
        $brief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'COMPLETADA', 'body' => 'Texto general']);
        $firstMedia = MediaOutlet::factory()->create(['name' => 'Medio Uno', 'status' => 'ACTIVO']);
        $secondMedia = MediaOutlet::factory()->create(['name' => 'Medio Dos', 'status' => 'ACTIVO']);
        $credential = app(MediaCredentialService::class)->create($firstMedia, $root, 'Sitio web', ['content:read']);

        $this->actingAs($root)->put(route('admin.redaccion.update', $brief), [
            'overline' => 'Panorama local',
            'title' => 'Título para distribuir',
            'summary' => 'Resumen revisado por la redacción.',
            'body' => 'Contenido listo para el sitio cliente.',
            'media_ids' => [$firstMedia->id, $secondMedia->id],
        ])->assertRedirect(route('admin.redaccion.media.index', $brief));

        $response = $this->withToken($credential['plain_text_token'])->getJson('/api/v1/contents');

        $response->assertOk()
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.overline', 'Panorama local')
            ->assertJsonPath('data.0.title', 'Título para distribuir')
            ->assertJsonPath('data.0.channel_id', null)
            ->assertJsonPath('data.0.metadata.origin', 'REDACCION')
            ->assertJsonPath('data.0.metadata.editorial_reviewed_by_neuria', true)
            ->assertJsonCount(0, 'data.0.sources');
    }

    public function test_personalized_copy_updates_api_content_and_incremental_changes(): void
    {
        $root = $this->root();
        $brief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'COMPLETADA', 'body' => 'Texto general']);
        $media = MediaOutlet::factory()->create(['status' => 'ACTIVO']);
        $credential = app(MediaCredentialService::class)->create($media, $root, 'Sitio web', ['content:read']);
        $this->actingAs($root)->put(route('admin.redaccion.update', $brief), [
            'title' => 'Título inicial',
            'summary' => 'Resumen inicial',
            'body' => 'Contenido inicial.',
            'media_ids' => [$media->id],
        ]);
        $copy = $brief->mediaCopies()->firstOrFail();
        $contentUuid = $copy->apiContent()->firstOrFail()->public_id;

        $this->actingAs($root)->put(route('admin.redaccion.media.update', [$brief, $copy]), [
            'overline' => 'Edición local',
            'title' => 'Título personalizado',
            'summary' => 'Resumen personalizado',
            'body' => 'Texto personalizado para el medio.',
            'assets' => [
                ['type' => 'IMAGE', 'url' => 'https://cdn.example.com/portada.jpg', 'title' => 'Imagen principal', 'caption' => 'Epígrafe', 'is_active' => true],
                ['type' => 'DOCUMENT', 'url' => 'https://cdn.example.com/informe.pdf', 'title' => 'Informe', 'is_active' => false],
            ],
        ])->assertRedirect(route('admin.redaccion.media.index', $brief));

        $this->withToken($credential['plain_text_token'])->getJson('/api/v1/contents/'.$contentUuid)
            ->assertOk()
            ->assertJsonPath('data.title', 'Título personalizado')
            ->assertJsonPath('data.body', 'Texto personalizado para el medio.')
            ->assertJsonCount(1, 'data.assets')
            ->assertJsonPath('data.assets.0.type', 'IMAGE')
            ->assertJsonPath('data.assets.0.url', 'https://cdn.example.com/portada.jpg');
        $this->withToken($credential['plain_text_token'])->getJson('/api/v1/changes')
            ->assertOk()
            ->assertJsonPath('data.0.type', 'CONTENT_AVAILABLE')
            ->assertJsonPath('data.1.type', 'CONTENT_UPDATED');
    }

    public function test_redaction_controls_visibility_for_client_site(): void
    {
        $root = $this->root();
        $brief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'COMPLETADA', 'body' => 'Texto general']);
        $media = MediaOutlet::factory()->create(['status' => 'ACTIVO']);
        $credential = app(MediaCredentialService::class)->create($media, $root, 'Sitio web', ['content:read']);
        $this->actingAs($root)->put(route('admin.redaccion.update', $brief), [
            'title' => 'Contenido administrado',
            'summary' => 'Resumen',
            'body' => 'Contenido visible.',
            'media_ids' => [$media->id],
        ]);
        $copy = $brief->mediaCopies()->firstOrFail();

        $this->actingAs($root)->post(route('admin.redaccion.media.suspend', [$brief, $copy]))->assertRedirect();
        $this->withToken($credential['plain_text_token'])->getJson('/api/v1/contents')->assertOk()->assertJsonCount(0, 'data');
        $this->assertSame('SUSPENDIDO', $copy->apiContent()->firstOrFail()->status);

        $this->actingAs($root)->post(route('admin.redaccion.media.reactivate', [$brief, $copy]))->assertRedirect();
        $this->withToken($credential['plain_text_token'])->getJson('/api/v1/contents')->assertOk()->assertJsonCount(1, 'data');
        $this->assertSame('DISPONIBLE', $copy->apiContent()->firstOrFail()->status);

        $this->actingAs($root)->post(route('admin.redaccion.media.retire', [$brief, $copy]))->assertRedirect();
        $this->withToken($credential['plain_text_token'])->getJson('/api/v1/contents')->assertOk()->assertJsonCount(0, 'data');
        $this->assertSame('RETIRADO', $copy->apiContent()->firstOrFail()->status);
    }

    public function test_rejects_unsafe_asset_url_without_modifying_copy(): void
    {
        $root = $this->root();
        $brief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'DISTRIBUIDA']);
        $copy = $brief->mediaCopies()->create(['media_outlet_id' => MediaOutlet::factory()->create()->id, 'title' => 'Original', 'summary' => 'Resumen', 'body' => 'Texto original']);

        $response = $this->actingAs($root)->put(route('admin.redaccion.media.update', [$brief, $copy]), [
            'title' => 'Alterado',
            'summary' => 'Resumen',
            'body' => 'Texto',
            'assets' => [['type' => 'IMAGE', 'url' => 'javascript:alert(1)', 'is_active' => true]],
        ]);

        $response->assertSessionHasErrors('assets.0.url');
        $this->assertSame('Original', $copy->fresh()->title);
        $this->assertDatabaseCount('editorial_brief_media_assets', 0);
    }

    public function test_cannot_change_visibility_using_copy_from_another_brief(): void
    {
        $root = $this->root();
        $firstBrief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'COMPLETADA']);
        $secondBrief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'COMPLETADA']);
        $media = MediaOutlet::factory()->create();
        $this->actingAs($root)->put(route('admin.redaccion.update', $secondBrief), [
            'title' => 'Contenido',
            'summary' => 'Resumen',
            'body' => 'Texto',
            'media_ids' => [$media->id],
        ]);
        $foreignCopy = $secondBrief->mediaCopies()->firstOrFail();

        $this->actingAs($root)
            ->post(route('admin.redaccion.media.suspend', [$firstBrief, $foreignCopy]))
            ->assertNotFound();

        $this->assertSame('DISPONIBLE', $foreignCopy->apiContent()->firstOrFail()->status);
    }

    public function test_copy_can_be_personalized_without_modifying_other_media(): void
    {
        $root = $this->root();
        $brief = EditorialBrief::factory()->for($root, 'requester')->create(['status' => 'DISTRIBUIDA', 'title' => 'Original', 'summary' => 'Resumen', 'body' => 'Texto original']);
        $firstCopy = $brief->mediaCopies()->create(['media_outlet_id' => MediaOutlet::factory()->create()->id, 'title' => 'Original', 'summary' => 'Resumen', 'body' => 'Texto original']);
        $secondCopy = $brief->mediaCopies()->create(['media_outlet_id' => MediaOutlet::factory()->create()->id, 'title' => 'Original', 'summary' => 'Resumen', 'body' => 'Texto original']);

        $response = $this->actingAs($root)->put(route('admin.redaccion.media.update', [$brief, $firstCopy]), [
            'overline' => 'Edición local',
            'title' => 'Título personalizado',
            'summary' => 'Resumen personalizado',
            'body' => 'Texto personalizado para el primer medio.',
        ]);

        $response->assertRedirect(route('admin.redaccion.media.index', $brief));
        $this->assertSame('PERSONALIZADA', $firstCopy->fresh()->status);
        $this->assertSame('Título personalizado', $firstCopy->fresh()->title);
        $this->assertSame('Original', $secondCopy->fresh()->title);
        $this->assertSame('Original', $brief->fresh()->title);
    }

    private function root(): User
    {
        return User::factory()->for(Role::factory()->create(['code' => 'ROOT']))->create();
    }

    /** @return array<string, mixed> */
    private function briefData(): array
    {
        return [
            'context_task' => 'Analizar una cláusula transitoria provincial y desarrollar argumentos sólidos sobre su legalidad constitucional.',
            'text_type' => 'ANALISIS',
            'tones' => ['SEVERO', 'PROVOCADOR'],
            'language_level' => 'CULTO',
            'length_format' => 'LONG',
            'paragraph_format' => 'SHORT_PARAGRAPHS',
            'citation_style' => 'FOOTER',
        ];
    }

    /** @return array<string, mixed> */
    private function openAIResponse(string $body): array
    {
        return [
            'id' => 'resp_editorial_test',
            'model' => 'gpt-test',
            'output' => [['type' => 'message', 'content' => [['type' => 'output_text', 'text' => json_encode(['body' => $body], JSON_THROW_ON_ERROR)]]]],
            'usage' => ['input_tokens' => 100, 'output_tokens' => 50, 'total_tokens' => 150],
        ];
    }
}
