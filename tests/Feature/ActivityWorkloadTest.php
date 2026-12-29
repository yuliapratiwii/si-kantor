<?php

namespace Tests\Feature;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ActivityWorkloadTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login(): void
    {
        $this->get('/kegiatan')->assertRedirect('/login');
        $this->get('/beban-kerja')->assertRedirect('/login');
        $this->get('/profil')->assertRedirect('/login');
    }

    public function test_only_running_activities_count_toward_workload_and_expired_activities_auto_complete_with_log(): void
    {
        $budi = User::factory()->create(['name' => 'Budi', 'role' => 'PEGAWAI', 'jabatan' => 'Ketua Tim PES']);
        $dila = User::factory()->create(['name' => 'Dila', 'role' => 'PEGAWAI']);

        // Create 1 active activity (berjalan)
        $this->actingAs($budi)->post(route('activities.store'), [
            'nama_kegiatan' => 'Kegiatan PES',
            'tim_kerja' => 'Tim Statistik Sosial',
            'rincian_kegiatan' => 'Pencacahan PES',
            'tanggal_mulai' => now()->subDays(2)->format('Y-m-d'),
            'tanggal_selesai' => now()->addDays(10)->format('Y-m-d'),
            'status' => 'berjalan',
            'ketua_tim_id' => $budi->id,
            'members' => [
                ['user_id' => $dila->id, 'peran' => 'Pencacah'],
            ],
        ])->assertRedirect();

        // Create 1 expired activity (tanggal_selesai in the past, still marked berjalan)
        $expired = Activity::create([
            'nama_kegiatan' => 'Kegiatan Lama',
            'tanggal_mulai' => now()->subDays(20)->format('Y-m-d'),
            'tanggal_selesai' => now()->subDays(2)->format('Y-m-d'),
            'status' => 'berjalan',
            'ketua_tim_id' => $budi->id,
            'created_by' => $budi->id,
        ]);
        $expired->members()->attach($dila->id, ['peran' => 'Pencacah']);

        // Visiting /beban-kerja triggers syncExpiredStatuses()
        $this->actingAs($budi)
            ->get(route('workload.index'))
            ->assertOk()
            ->assertSee('Dila')
            ->assertSee('1 kegiatan');

        // Filter by status=normal shows Dila, status=tinggi hides Dila
        $this->actingAs($budi)
            ->get(route('workload.index', ['status' => 'normal']))
            ->assertOk()
            ->assertSee('Dila');

        $this->actingAs($budi)
            ->get(route('workload.index', ['status' => 'tinggi']))
            ->assertOk()
            ->assertDontSee('Dila');

        // Expired activity is now 'selesai' and has an automatic log entry
        $this->assertEquals('selesai', $expired->fresh()->status);
        $this->assertDatabaseHas('activity_logs', [
            'activity_id' => $expired->id,
            'action' => 'Status Berubah Otomatis',
        ]);

        // Future-dated activity created with status 'berjalan' automatically gets 'persiapan'
        $this->actingAs($budi)->post(route('activities.store'), [
            'nama_kegiatan' => 'Kegiatan Masa Depan',
            'tanggal_mulai' => now()->addDays(5)->format('Y-m-d'),
            'tanggal_selesai' => now()->addDays(15)->format('Y-m-d'),
            'status' => 'berjalan',
            'ketua_tim_id' => $budi->id,
        ])->assertRedirect();

        $future = Activity::where('nama_kegiatan', 'Kegiatan Masa Depan')->firstOrFail();
        $this->assertEquals('persiapan', $future->status);
    }

    public function test_only_ketua_tim_or_admin_can_edit_or_delete_activity(): void
    {
        $budi = User::factory()->create(['name' => 'Budi', 'role' => 'PEGAWAI']);
        $dila = User::factory()->create(['name' => 'Dila', 'role' => 'PEGAWAI']);
        $admin = User::factory()->create(['name' => 'Admin Sistem', 'role' => 'ADMIN']);
        $adminTu = User::factory()->create(['name' => 'Admin TU', 'role' => 'ADMIN_TU']);

        $activity = Activity::create([
            'nama_kegiatan' => 'Kegiatan PES',
            'tanggal_mulai' => '2027-01-05',
            'tanggal_selesai' => '2027-01-25',
            'status' => 'berjalan',
            'ketua_tim_id' => $budi->id,
            'created_by' => $budi->id,
        ]);

        // Dila (not Ketua Tim and not Admin) cannot edit or delete
        $this->actingAs($dila)->get(route('activities.edit', $activity))->assertForbidden();
        $this->actingAs($dila)->delete(route('activities.destroy', $activity))->assertForbidden();

        // Budi (Ketua Tim), Admin Sistem, and Admin TU can edit
        $this->actingAs($budi)->get(route('activities.edit', $activity))->assertOk();
        $this->actingAs($admin)->get(route('activities.edit', $activity))->assertOk();
        $this->actingAs($adminTu)->get(route('activities.edit', $activity))->assertOk();

        // Admin can delete activity
        $this->actingAs($admin)->delete(route('activities.destroy', $activity))->assertRedirect(route('activities.index'));
        $this->assertNull(Activity::find($activity->id));
    }

    public function test_pegawai_can_update_own_profile_and_password(): void
    {
        $pegawai = User::factory()->create([
            'name' => 'Dila',
            'email' => 'dila@bps16740.go.id',
            'role' => 'PEGAWAI',
            'password' => Hash::make('password'),
        ]);

        $this->actingAs($pegawai)->put(route('profile.update'), [
            'name' => 'Dila Updated',
            'email' => 'dila@bps16740.go.id',
            'nip' => '199501012020012001',
            'jabatan' => 'Statistisi Muda',
            'golongan' => 'III/c',
            'current_password' => 'password',
            'new_password' => 'newpass123',
            'new_password_confirmation' => 'newpass123',
        ])->assertRedirect(route('profile.edit'));

        $fresh = $pegawai->fresh();
        $this->assertEquals('Dila Updated', $fresh->name);
        $this->assertTrue(Hash::check('newpass123', $fresh->password));
    }

    public function test_agenda_saya_shows_only_logged_in_users_activities_in_calendar(): void
    {
        $canggih = User::factory()->create(['name' => 'Canggih', 'role' => 'PEGAWAI']);
        $dila = User::factory()->create(['name' => 'Dila', 'role' => 'PEGAWAI']);

        $myActivity = Activity::create([
            'nama_kegiatan' => 'Kegiatan Canggih',
            'tanggal_mulai' => '2027-01-05',
            'tanggal_selesai' => '2027-01-15',
            'status' => 'berjalan',
            'ketua_tim_id' => $canggih->id,
            'created_by' => $canggih->id,
        ]);
        $myActivity->members()->attach($canggih->id, ['peran' => 'Ketua Tim']);

        $otherActivity = Activity::create([
            'nama_kegiatan' => 'Kegiatan Khusus Dila',
            'tanggal_mulai' => '2027-01-05',
            'tanggal_selesai' => '2027-01-15',
            'status' => 'berjalan',
            'ketua_tim_id' => $dila->id,
            'created_by' => $dila->id,
        ]);
        $otherActivity->members()->attach($dila->id, ['peran' => 'Ketua Tim']);

        $this->actingAs($canggih)
            ->get(route('agenda.index', ['month' => '2027-01']))
            ->assertOk()
            ->assertSee('Mulai: Kegiatan Canggih')
            ->assertSee('Selesai: Kegiatan Canggih')
            ->assertDontSee('Kegiatan Khusus Dila');
    }

    public function test_duplicate_members_in_same_activity_are_rejected(): void
    {
        $budi = User::factory()->create(['name' => 'Budi', 'role' => 'PEGAWAI']);
        $dila = User::factory()->create(['name' => 'Dila', 'role' => 'PEGAWAI']);

        $this->actingAs($budi)->post(route('activities.store'), [
            'nama_kegiatan' => 'Kegiatan Duplikat Test',
            'tanggal_mulai' => '2027-01-05',
            'tanggal_selesai' => '2027-01-15',
            'status' => 'berjalan',
            'ketua_tim_id' => $budi->id,
            'members' => [
                ['user_id' => $dila->id, 'peran' => 'Pencacah'],
                ['user_id' => $dila->id, 'peran' => 'Pemeriksa'],
            ],
        ])->assertSessionHasErrors('members.1.user_id');
    }

    public function test_ketua_and_members_can_add_multiple_tasks_and_update_workload(): void
    {
        $budi = User::factory()->create(['name' => 'Budi', 'role' => 'PEGAWAI']);
        $dila = User::factory()->create(['name' => 'Dila', 'role' => 'PEGAWAI']);
        $outsider = User::factory()->create(['name' => 'Outsider', 'role' => 'PEGAWAI']);

        $activity = Activity::create([
            'nama_kegiatan' => 'Kegiatan PES',
            'tanggal_mulai' => now()->subDays(1)->format('Y-m-d'),
            'tanggal_selesai' => now()->addDays(10)->format('Y-m-d'),
            'status' => 'berjalan',
            'ketua_tim_id' => $budi->id,
            'created_by' => $budi->id,
        ]);
        $activity->members()->attach([
            $budi->id => ['peran' => 'Ketua Tim'],
            $dila->id => ['peran' => 'Pencacah'],
        ]);

        // Ketua Tim assigns task 1 to Dila
        $this->actingAs($budi)->post(route('activities.tasks.store', $activity), [
            'user_id' => $dila->id,
            'judul_tugas' => 'Pencacahan BS 01',
            'target' => '24 ruta',
        ])->assertRedirect();

        // Dila reports her own task 2
        $this->actingAs($dila)->post(route('activities.tasks.store', $activity), [
            'judul_tugas' => 'Rekap Anomali Lapangan',
            'target' => '1 laporan',
        ])->assertRedirect();

        // Outsider cannot add task
        $this->actingAs($outsider)->post(route('activities.tasks.store', $activity), [
            'judul_tugas' => 'Tugas Ilegal',
        ])->assertForbidden();

        // Workload page shows Dila has 2 tugas aktif
        $this->actingAs($dila)
            ->get(route('workload.index'))
            ->assertOk()
            ->assertSee('2 tugas aktif');

        // Dila marks task 1 as selesai via Tugas Saya
        $task1 = $activity->tasks()->where('judul_tugas', 'Pencacahan BS 01')->firstOrFail();
        $this->actingAs($dila)->put(route('activities.tasks.update', [$activity, $task1]), [
            'progres' => 100,
            'status' => 'selesai',
        ])->assertRedirect();

        $this->actingAs($dila)
            ->get(route('tasks.my'))
            ->assertOk()
            ->assertSee('Rekap Anomali Lapangan');

        $this->actingAs($dila)
            ->get(route('workload.index'))
            ->assertOk()
            ->assertSee('1 tugas aktif');
    }

    public function test_activity_and_team_names_are_title_cased_and_initial_member_task_syncs_to_active_tasks(): void
    {
        $budi = User::factory()->create(['name' => 'Budi', 'role' => 'PEGAWAI']);
        $dila = User::factory()->create(['name' => 'Dila', 'role' => 'PEGAWAI']);

        $this->actingAs($budi)->post(route('activities.store'), [
            'nama_kegiatan' => 'kegiatan pes lanjutan',
            'tim_kerja' => 'tim statistik sosial',
            'tanggal_mulai' => now()->subDay()->format('Y-m-d'),
            'tanggal_selesai' => now()->addDays(10)->format('Y-m-d'),
            'status' => 'berjalan',
            'ketua_tim_id' => $budi->id,
            'members' => [
                ['user_id' => $budi->id, 'peran' => 'Ketua Tim', 'catatan_tugas' => ''],
                ['user_id' => $dila->id, 'peran' => 'Pencacah', 'catatan_tugas' => 'Pencacahan 48 ruta Barat'],
            ],
        ])->assertRedirect();

        $activity = Activity::latest('id')->firstOrFail();
        $this->assertEquals('Kegiatan Pes Lanjutan', $activity->nama_kegiatan);
        $this->assertEquals('Tim Statistik Sosial', $activity->tim_kerja);

        // Initial member task note automatically created an active task for Dila
        $this->assertDatabaseHas('activity_tasks', [
            'activity_id' => $activity->id,
            'user_id' => $dila->id,
            'judul_tugas' => 'Pencacahan 48 ruta Barat',
            'status' => 'berjalan',
        ]);

        $this->actingAs($dila)
            ->get(route('workload.show', $dila))
            ->assertOk()
            ->assertSee('Pencacahan 48 ruta Barat');
    }
}
