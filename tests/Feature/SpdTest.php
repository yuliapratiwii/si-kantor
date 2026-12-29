<?php

namespace Tests\Feature;

use App\Models\SuratTugasPeserta;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SpdTest extends TestCase
{
    use RefreshDatabase;

    public function test_authenticated_user_can_create_surat_tugas_and_print_spd(): void
    {
        Role::firstOrCreate(['name' => 'PEGAWAI', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'KEPALA', 'guard_name' => 'web']);

        $pemohon = User::factory()->create(['name' => 'Dian Apriyani, S.Si.', 'nip' => '198512092010032002', 'role' => 'PEGAWAI']);
        $pemohon->assignRole('PEGAWAI');

        $pegawai = User::factory()->create([
            'name' => 'Uray Naviandi, SST, M.Si.',
            'golongan' => 'IV/b',
            'jabatan' => 'Kepala BPS Kabupaten/Kota',
            'role' => 'KEPALA',
        ]);
        $pegawai->assignRole('KEPALA');

        $response = $this->actingAs($pemohon)->post(route('persuratan.surat-tugas.store'), [
            'tanggal_surat' => '2026-12-14',
            'kode_arsip' => 'KU.340',
            'penandatangan_nama' => 'Uray Naviandi',
            'penandatangan_jabatan' => 'Kepala BPS Kota Lubuk Linggau',
            'menimbang' => 'a. Dalam rangka koordinasi teknis.',
            'tugas' => 'Konsultasi Teknis ke BPS Kota Palembang',
            'sumber_anggaran' => 'DIPA',
            'mak' => '054.01.GG.2899.BMA.006.005.A.524113',
            'tanggal_mulai' => '2026-12-14',
            'tanggal_selesai' => '2026-12-18',
            'tujuan' => 'Kota Palembang',
            'tempat_berangkat' => 'BPS Kota Lubuklinggau',
            'tempat_kembali' => 'BPS Kota Lubuklinggau',
            'angkutan' => 'Kendaraan Umum',
            'peserta' => [
                [
                    'tipe_peserta' => 'PEGAWAI',
                    'user_id' => $pegawai->id,
                ],
            ],
        ]);

        $peserta = SuratTugasPeserta::firstOrFail();
        $this->assertNotEmpty($peserta->nomor_spd);
        $response->assertRedirect(route('persuratan.surat-tugas.show', $peserta));

        $this->actingAs($pemohon)
            ->get(route('spd.cetak', $peserta))
            ->assertOk()
            ->assertSee('Uray Naviandi, SST, M.Si.');
    }
}
