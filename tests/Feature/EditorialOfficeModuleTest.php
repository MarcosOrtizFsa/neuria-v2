<?php

namespace Tests\Feature;

use App\Models\Module;
use App\Models\Permission;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class EditorialOfficeModuleTest extends TestCase
{
    use RefreshDatabase;

    public function test_root_sees_and_opens_editorial_office_module(): void
    {
        $root = User::factory()->for(Role::factory()->create(['code' => 'ROOT']))->create();

        $response = $this->actingAs($root)->get(route('admin.redaccion.index'));

        $response->assertOk()
            ->assertSee('Redacción')
            ->assertSee(route('admin.redaccion.index'))
            ->assertSee('Agregar nueva bajada de línea');
    }

    public function test_authorized_administrator_opens_editorial_office_module(): void
    {
        $role = Role::factory()->create(['code' => 'ADMINISTRADOR']);
        $role->permissions()->attach($this->viewPermission());
        $administrator = User::factory()->for($role)->create();

        $this->actingAs($administrator)
            ->get(route('admin.redaccion.index'))
            ->assertOk();
    }

    public function test_user_without_permission_cannot_open_editorial_office_module(): void
    {
        $client = User::factory()->for(Role::factory()->create(['code' => 'CLIENTE']))->create();

        $this->actingAs($client)
            ->get(route('admin.redaccion.index'))
            ->assertForbidden();
    }

    private function viewPermission(): Permission
    {
        $module = Module::create(['code' => 'REDACCION', 'name' => 'Redacción', 'sort_order' => 6]);

        return Permission::create([
            'module_id' => $module->id,
            'code' => 'REDACCION.VER',
            'operation' => 'VER',
            'name' => 'VER Redacción',
        ]);
    }
}
