<?php

namespace Tests\Unit;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Tests\Concerns\CreatesMovies;
use Tests\TestCase;

class UserTest extends TestCase
{
    use RefreshDatabase, CreatesMovies;

    public function test_un_usuario_nuevo_no_es_administrador(): void
    {
        $user = User::factory()->create();

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_is_admin_se_convierte_a_booleano(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['is_admin' => 1])->save();

        $this->assertTrue($user->fresh()->is_admin);
    }

    public function test_is_admin_no_se_puede_asignar_en_masa(): void
    {
        $user = User::create([
            'name' => 'Intruso', 'email' => 'intruso@example.com',
            'password' => 'secreta123', 'is_admin' => true,
        ]);

        $this->assertFalse($user->fresh()->is_admin);
    }

    public function test_la_contrasena_se_guarda_cifrada(): void
    {
        $user = User::create(['name' => 'Ana', 'email' => 'ana@test.com', 'password' => 'secreta123']);

        $this->assertNotSame('secreta123', $user->fresh()->password);
        $this->assertTrue(Hash::check('secreta123', $user->fresh()->password));
    }

    public function test_la_contrasena_no_aparece_al_serializar_el_usuario(): void
    {
        $this->assertArrayNotHasKey('password', User::factory()->create()->toArray());
    }

    public function test_un_usuario_tiene_muchas_valoraciones(): void
    {
        $user = User::factory()->create();
        $this->rate($this->movie(), 4, $user);
        $this->rate($this->movie(), 5, $user);

        $this->assertCount(2, $user->ratings);
    }

    public function test_el_permiso_admin_solo_se_concede_a_administradores(): void
    {
        $admin = User::factory()->create();
        $admin->forceFill(['is_admin' => true])->save();
        $normal = User::factory()->create();

        $this->assertTrue(Gate::forUser($admin->fresh())->allows('admin'));
        $this->assertFalse(Gate::forUser($normal)->allows('admin'));
    }
}
