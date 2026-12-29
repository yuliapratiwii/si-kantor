<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class UserManagementTest extends TestCase
{
    use RefreshDatabase;

    public function test_pegawai_cannot_access_user_management(): void
    {
        $pegawai = User::factory()->create(['role' => 'PEGAWAI']);

        $this->actingAs($pegawai)->get(route('users.index'))->assertForbidden();
        $this->actingAs($pegawai)->get(route('users.create'))->assertForbidden();
    }

    public function test_admin_can_crud_users_and_cannot_delete_self(): void
    {
        $admin = User::factory()->create(['role' => 'ADMIN']);

        // List
        $this->actingAs($admin)->get(route('users.index'))->assertOk();

        // Create
        $this->actingAs($admin)->post(route('users.store'), [
            'name' => 'Pegawai Baru',
            'email' => 'baru@bps16740.go.id',
            'nip' => '199901012025011001',
            'jabatan' => 'Statistisi Ahli Pertama',
            'golongan' => 'III/a',
            'role' => 'PEGAWAI',
            'status' => 'Aktif',
            'password' => 'secret123',
        ])->assertRedirect(route('users.index'));

        $created = User::where('email', 'baru@bps16740.go.id')->firstOrFail();
        $this->assertEquals('Pegawai Baru', $created->name);

        // Update
        $this->actingAs($admin)->put(route('users.update', $created), [
            'name' => 'Pegawai Baru Diedit',
            'email' => 'baru@bps16740.go.id',
            'nip' => '199901012025011001',
            'jabatan' => 'Statistisi Ahli Muda',
            'golongan' => 'III/b',
            'role' => 'ADMIN_TU',
            'status' => 'Aktif',
            'password' => '',
        ])->assertRedirect(route('users.index'));

        $this->assertEquals('ADMIN_TU', $created->fresh()->role);

        // Cannot delete self
        $this->actingAs($admin)->delete(route('users.destroy', $admin))->assertSessionHasErrors('user');
        $this->assertNotNull(User::find($admin->id));

        // Delete other user
        $this->actingAs($admin)->delete(route('users.destroy', $created))->assertRedirect(route('users.index'));
        $this->assertNull(User::find($created->id));
    }
}
