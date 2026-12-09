<?php

namespace Tests\Feature;

use App\Models\EditorialProfile;
use App\Models\MediaOutlet;
use App\Models\Role;
use App\Models\User;
use App\Support\EditorialProfileOptions;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialProfileConfigurationTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_saves_location_choices_and_research_policy_in_a_version(): void
    {
        $root = User::factory()->for(Role::factory()->create(['code' => 'ROOT']))->create();
        $mediaOutlet = MediaOutlet::factory()->create();
        EditorialProfile::create([
            'media_outlet_id' => $mediaOutlet->id,
            'name' => 'Perfil anterior',
            'language' => 'es-AR',
            'identity' => [],
            'production' => [],
            'sources_config' => ['preferred' => 'argentina.gob.ar'],
            'restrictions' => ['writing_rules' => 'Verificar fechas'],
            'current_version' => 1,
        ]);

        $response = $this->actingAs($root)->put(route('admin.medios.editorial.update', $mediaOutlet), $this->validData());

        $profile = $mediaOutlet->editorialProfile()->with('versions')->firstOrFail();
        $response->assertRedirect(route('admin.medios.show', $mediaOutlet));
        $this->assertSame('Argentina', $profile->identity['country']);
        $this->assertSame(['CLARO', 'PROFESIONAL'], $profile->identity['tones']);
        $this->assertSame(EditorialProfileOptions::RESEARCH_AUTOMATIC, $profile->production['research_policy']);
        $this->assertTrue($profile->production['fallback_to_general_content']);
        $this->assertSame('argentina.gob.ar', $profile->sources_config['preferred']);
        $this->assertSame('Verificar fechas', $profile->restrictions['writing_rules']);
        $this->assertSame(2, $profile->current_version);
        $this->assertSame('Formosa', $profile->versions->last()->configuration['identity']['province']);
    }

    public function test_form_only_shows_identity_and_content_production_sections(): void
    {
        $root = User::factory()->for(Role::factory()->create(['code' => 'ROOT']))->create();
        $mediaOutlet = MediaOutlet::factory()->create();

        $response = $this->actingAs($root)->get(route('admin.medios.editorial.edit', $mediaOutlet));

        $response->assertOk()
            ->assertSee('Identidad editorial')
            ->assertSee('Producción de contenidos')
            ->assertSee('Política de investigación')
            ->assertDontSee('Fuentes y restricciones');
    }

    /** @return array<string, mixed> */
    private function validData(): array
    {
        return [
            'name' => 'Perfil Formosa',
            'language' => 'es-AR',
            'identity' => [
                'country' => 'Argentina',
                'province' => 'Formosa',
                'locality' => 'Formosa Capital',
                'audience' => 'Comunidad formoseña',
                'focus' => 'Información local',
                'tones' => ['CLARO', 'PROFESIONAL'],
                'styles' => ['INFORMATIVO', 'OPINION'],
            ],
            'production' => [
                'content_types' => ['NOTICIA', 'OPINION', 'SERVICIO'],
                'research_policy' => EditorialProfileOptions::RESEARCH_AUTOMATIC,
                'prioritize_official_sources' => true,
                'allow_reliable_non_official_sources' => true,
                'fallback_to_general_content' => true,
                'use_subtitles' => true,
                'output_format' => 'Texto plano sin HTML',
            ],
            'additional_instructions' => 'Diferenciar hechos y opinión.',
            'change_note' => 'Nueva política editorial general.',
        ];
    }
}
