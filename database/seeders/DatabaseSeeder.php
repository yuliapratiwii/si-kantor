<?php

namespace Database\Seeders;

use App\Models\Activity;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $password = Hash::make('password');

        $employees = [
            ['name' => 'Ade Suteja', 'nip' => '198312232014061001', 'email' => 'ade.suteja@bps16740.go.id', 'jabatan' => 'Pengolah Data dan Informasi', 'golongan' => 'II/d', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Admin Tata Usaha', 'nip' => '199001012015031001', 'email' => 'admin@bps16740.go.id', 'jabatan' => 'Admin Tata Usaha', 'golongan' => 'III/d', 'role' => 'ADMIN_TU', 'status' => 'Aktif'],
            ['name' => 'Al Maratul Sholihah, SST, M.Si.', 'nip' => '198408242008012009', 'email' => 'al.maratul@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Muda', 'golongan' => 'III/d', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Antarini, S.P', 'nip' => '198109242005022001', 'email' => 'antarini@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Muda', 'golongan' => 'III/d', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Canggih Iman Sudrajat, SST, M.M', 'nip' => '198801262010121003', 'email' => 'canggih.sudrajat@bps16740.go.id', 'jabatan' => 'Pranata Komputer Ahli Muda', 'golongan' => 'III/d', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Dian Apriyani, S.Si', 'nip' => '198512092010032002', 'email' => 'dian.apriyani@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Muda', 'golongan' => 'III/d', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Elvira Nurilia, SST, M.M.', 'nip' => '198901212010122002', 'email' => 'elvira.nurilia@bps16740.go.id', 'jabatan' => 'Kasubbag Umum', 'golongan' => 'IV/a', 'role' => 'ADMIN_TU', 'status' => 'Aktif'],
            ['name' => 'Farid Octavianus, S.E., M.M', 'nip' => '197810182011011002', 'email' => 'farid.octavianus@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Muda', 'golongan' => 'III/c', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Heryani, SST', 'nip' => '198409192007012004', 'email' => 'heryani@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Madya', 'golongan' => 'IV/a', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Kepala BPS Kota Lubuklinggau', 'nip' => '197805152002121002', 'email' => 'kepala@bps16740.go.id', 'jabatan' => 'Kepala BPS Kabupaten/Kota', 'golongan' => 'IV/b', 'role' => 'KEPALA', 'status' => 'Aktif'],
            ['name' => 'Luluk Indryas Mufida, S.Tr.Stat.', 'nip' => '199502232019122001', 'email' => 'luluk.mufida@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Pertama', 'golongan' => 'III/b', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Muhammad Arif Hidayatullah, A.Md.T.', 'nip' => '199812062024211003', 'email' => 'arif.hidayatullah@bps16740.go.id', 'jabatan' => 'Pranata Komputer Terampil', 'golongan' => 'VII', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Muhammad Arya Septa Kovitra, S.Tr.Stat.', 'nip' => '200109072023101003', 'email' => 'arya.kovitra@bps16740.go.id', 'jabatan' => 'Pranata Komputer Ahli Pertama', 'golongan' => 'III/a', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Muhammad Fathu Rahman, S.Tr.Stat.', 'nip' => '200105042023101001', 'email' => 'fathu.rahman@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Pertama', 'golongan' => 'III/a', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Niasari Sastro Putri', 'nip' => '198412022008012005', 'email' => 'niasari.putri@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Muda', 'golongan' => 'III/d', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Novi Marlina, S.Si', 'nip' => '198811082012122001', 'email' => 'novi.marlina@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Pertama', 'golongan' => 'III/b', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Raden Mulia, S.Tr.Stat.', 'nip' => '199811052021041001', 'email' => 'raden.mulia@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Pertama', 'golongan' => 'III/b', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Resa Nurohman, S.Tr.Stat.', 'nip' => '199807052022012001', 'email' => 'pegawai@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Pertama', 'golongan' => 'III/a', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Rian Adi Nugraha', 'nip' => '199106022025211047', 'email' => 'rian.nugraha@bps16740.go.id', 'jabatan' => 'Operator Layanan Operasional', 'golongan' => 'V', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Rinisti Ekaningrum, A.Md.Kb.N.', 'nip' => '200004172022012007', 'email' => 'rinisti.ekaningrum@bps16740.go.id', 'jabatan' => 'Pranata Keuangan APBN Terampil', 'golongan' => 'II/c', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Rissa Erviana, S.Tr.Stat.', 'nip' => '200209232026032002', 'email' => 'rissa.erviana@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Pertama', 'golongan' => 'III/a', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Tamara Bernadeta Saragih', 'nip' => '199410062017012001', 'email' => 'tamara.saragih@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Muda', 'golongan' => 'III/c', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Uray Naviandi, SST, M.Si.', 'nip' => '198509112008011002', 'email' => 'uray.naviandi@bps16740.go.id', 'jabatan' => 'Kepala BPS Kota Lubuklinggau', 'golongan' => 'IV/b', 'role' => 'KEPALA', 'status' => 'Aktif'],
            ['name' => 'Winda Aprilia, S.Tr.Stat.', 'nip' => '199804042021042001', 'email' => 'winda.aprilia@bps16740.go.id', 'jabatan' => 'Statistisi Ahli Pertama', 'golongan' => 'III/b', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            ['name' => 'Yessy Zaliah Purnama Sari, A.Md.', 'nip' => '198805102010032001', 'email' => 'yessy.sari@bps16740.go.id', 'jabatan' => 'Statistisi Pelaksana Lanjutan', 'golongan' => 'III/a', 'role' => 'PEGAWAI', 'status' => 'Aktif'],
            // Tambahan 1 role ADMIN sistem
            ['name' => 'Admin Sistem', 'nip' => null, 'email' => 'superadmin@bps16740.go.id', 'jabatan' => 'Administrator Sistem', 'golongan' => null, 'role' => 'ADMIN', 'status' => 'Aktif'],
        ];

        $userMap = [];
        foreach ($employees as $emp) {
            $userMap[$emp['email']] = User::create([
                ...$emp,
                'password' => $password,
            ]);
        }

        $adminTu = $userMap['admin@bps16740.go.id'];
        $elvira = $userMap['elvira.nurilia@bps16740.go.id'];
        $canggih = $userMap['canggih.sudrajat@bps16740.go.id'];
        $dian = $userMap['dian.apriyani@bps16740.go.id'];
        $luluk = $userMap['luluk.mufida@bps16740.go.id'];
        $raden = $userMap['raden.mulia@bps16740.go.id'];
        $winda = $userMap['winda.aprilia@bps16740.go.id'];
        $resa = $userMap['pegawai@bps16740.go.id'];
        $farid = $userMap['farid.octavianus@bps16740.go.id'];
        $heryani = $userMap['heryani@bps16740.go.id'];
        $novi = $userMap['novi.marlina@bps16740.go.id'];
        $tamara = $userMap['tamara.saragih@bps16740.go.id'];
        $antarini = $userMap['antarini@bps16740.go.id'];
        $alMaratul = $userMap['al.maratul@bps16740.go.id'];
        $niasari = $userMap['niasari.putri@bps16740.go.id'];
        $ade = $userMap['ade.suteja@bps16740.go.id'];
        $arif = $userMap['arif.hidayatullah@bps16740.go.id'];
        $arya = $userMap['arya.kovitra@bps16740.go.id'];
        $fathu = $userMap['fathu.rahman@bps16740.go.id'];
        $rinisti = $userMap['rinisti.ekaningrum@bps16740.go.id'];
        $rissa = $userMap['rissa.erviana@bps16740.go.id'];
        $yessy = $userMap['yessy.sari@bps16740.go.id'];

        $pes = Activity::create([
            'nama_kegiatan' => 'Kegiatan PES (Post Enumeration Survey)',
            'tim_kerja' => 'Tim Statistik Sosial',
            'rincian_kegiatan' => 'Pelaksanaan pencacahan ulang, pemeriksaan dokumen, dan pengolahan data PES Kota Lubuklinggau.',
            'tanggal_mulai' => '2027-01-05',
            'tanggal_selesai' => '2027-01-25',
            'status' => 'berjalan',
            'ketua_tim_id' => $dian->id,
            'created_by' => $dian->id,
        ]);
        $pes->members()->attach([
            $dian->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Koordinasi & supervisi lapangan'],
            $luluk->id => ['peran' => 'Pencacah', 'catatan_tugas' => 'Pencacahan sampel wilayah Barat'],
            $raden->id => ['peran' => 'Pemeriksa', 'catatan_tugas' => 'Pemeriksaan isian kuesioner'],
            $canggih->id => ['peran' => 'Pengolahan', 'catatan_tugas' => 'Entri & validasi data PES'],
        ]);

        $susenas = Activity::create([
            'nama_kegiatan' => 'Susenas · Pencacahan',
            'tim_kerja' => 'Tim Statistik Sosial',
            'rincian_kegiatan' => 'Pendataan Survei Sosial Ekonomi Nasional untuk rumah tangga sampel.',
            'tanggal_mulai' => '2027-01-10',
            'tanggal_selesai' => '2027-01-28',
            'status' => 'berjalan',
            'ketua_tim_id' => $alMaratul->id,
            'created_by' => $adminTu->id,
        ]);
        $susenas->members()->attach([
            $alMaratul->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Penanggung jawab Susenas'],
            $luluk->id => ['peran' => 'Pencacah', 'catatan_tugas' => '48 ruta Kecamatan Timur'],
            $winda->id => ['peran' => 'Pencacah', 'catatan_tugas' => '48 ruta Kecamatan Utara'],
            $resa->id => ['peran' => 'Pengawas', 'catatan_tugas' => 'Monitoring kualitas lapangan'],
            $fathu->id => ['peran' => 'Pemeriksa', 'catatan_tugas' => 'Editing & coding dokumen'],
        ]);

        $sakernas = Activity::create([
            'nama_kegiatan' => 'Sakernas · Pengawasan & Pemeriksaan',
            'tim_kerja' => 'Tim Statistik Sosial',
            'rincian_kegiatan' => 'Pengawasan lapangan dan validasi data Survei Angkatan Kerja Nasional.',
            'tanggal_mulai' => '2027-01-12',
            'tanggal_selesai' => '2027-01-30',
            'status' => 'berjalan',
            'ketua_tim_id' => $heryani->id,
            'created_by' => $heryani->id,
        ]);
        $sakernas->members()->attach([
            $heryani->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Supervisi tim Sakernas'],
            $luluk->id => ['peran' => 'Pemeriksa', 'catatan_tugas' => 'Cek kelengkapan dokumen'],
            $raden->id => ['peran' => 'Pengawas', 'catatan_tugas' => 'Pengawasan 4 BS'],
            $rissa->id => ['peran' => 'Pencacah', 'catatan_tugas' => 'Pendataan sampel tambahan'],
        ]);

        $shk = Activity::create([
            'nama_kegiatan' => 'Survei Harga Konsumen (SHK)',
            'tim_kerja' => 'Tim Statistik Distribusi',
            'rincian_kegiatan' => 'Pemantauan harga komoditas mingguan dan bulanan di pasar tradisional dan modern.',
            'tanggal_mulai' => '2027-01-01',
            'tanggal_selesai' => '2027-01-31',
            'status' => 'berjalan',
            'ketua_tim_id' => $farid->id,
            'created_by' => $farid->id,
        ]);
        $shk->members()->attach([
            $farid->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Validasi indeks harga'],
            $novi->id => ['peran' => 'Pencacah', 'catatan_tugas' => 'Pasar Inpres & Modern'],
            $yessy->id => ['peran' => 'Pemeriksa', 'catatan_tugas' => 'Verifikasi harga komoditas'],
            $luluk->id => ['peran' => 'Pengolah', 'catatan_tugas' => 'Rekap series harga'],
        ]);

        $snlik = Activity::create([
            'nama_kegiatan' => 'SNLIK · Pengolahan Data',
            'tim_kerja' => 'Tim Neraca & Analisis',
            'rincian_kegiatan' => 'Pengolahan dan pembersihan data Survei Nasional Literasi dan Inklusi Keuangan.',
            'tanggal_mulai' => '2027-01-02',
            'tanggal_selesai' => '2027-01-18',
            'status' => 'selesai',
            'ketua_tim_id' => $niasari->id,
            'created_by' => $niasari->id,
        ]);
        $snlik->members()->attach([
            $niasari->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Finalisasi tabulasi'],
            $arya->id => ['peran' => 'Pengolah', 'catatan_tugas' => 'Cleaning data tahap 1'],
            $arif->id => ['peran' => 'Pengolah', 'catatan_tugas' => 'Cleaning data tahap 2'],
            $ade->id => ['peran' => 'Entri Data', 'catatan_tugas' => 'Perekaman kuesioner'],
        ]);

        $pdrb = Activity::create([
            'nama_kegiatan' => 'Penyusunan PDRB Triwulan IV',
            'tim_kerja' => 'Tim Neraca & Analisis',
            'rincian_kegiatan' => 'Kompilasi data sektoral dan rekonsiliasi angka PDRB Kota Lubuklinggau.',
            'tanggal_mulai' => '2027-01-15',
            'tanggal_selesai' => '2027-02-05',
            'status' => 'berjalan',
            'ketua_tim_id' => $tamara->id,
            'created_by' => $tamara->id,
        ]);
        $pdrb->members()->attach([
            $tamara->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Koordinasi penyusunan'],
            $antarini->id => ['peran' => 'Analis', 'catatan_tugas' => 'Sektor pertanian & industri'],
            $niasari->id => ['peran' => 'Analis', 'catatan_tugas' => 'Sektor jasa & perdagangan'],
        ]);

        $sakipZi = Activity::create([
            'nama_kegiatan' => 'Evaluasi ZI & SAKIP Triwulan I',
            'tim_kerja' => 'Subbagian Umum',
            'rincian_kegiatan' => 'Pengumpulan bukti dukung LKE Zona Integritas dan Perjanjian Kinerja 2027.',
            'tanggal_mulai' => '2027-01-20',
            'tanggal_selesai' => '2027-02-10',
            'status' => 'berjalan',
            'ketua_tim_id' => $elvira->id,
            'created_by' => $elvira->id,
        ]);
        $sakipZi->members()->attach([
            $elvira->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Koordinator ZI & SAKIP'],
            $rinisti->id => ['peran' => 'Sekretariat', 'catatan_tugas' => 'Bukti dukung anggaran'],
            $canggih->id => ['peran' => 'Tim IT', 'catatan_tugas' => 'Publikasi portal & sistem'],
            $winda->id => ['peran' => 'Anggota', 'catatan_tugas' => 'Dokumen pelayanan publik'],
        ]);

        $publikasi = Activity::create([
            'nama_kegiatan' => 'Penyusunan Kota Lubuklinggau Dalam Angka 2027',
            'tim_kerja' => 'Tim Diseminasi & IPDS',
            'rincian_kegiatan' => 'Pengumpulan tabel sektoral OPD, verifikasi data, dan layout publikasi tahunan.',
            'tanggal_mulai' => '2027-01-08',
            'tanggal_selesai' => '2027-02-20',
            'status' => 'berjalan',
            'ketua_tim_id' => $canggih->id,
            'created_by' => $canggih->id,
        ]);
        $publikasi->members()->attach([
            $canggih->id => ['peran' => 'Ketua Tim', 'catatan_tugas' => 'Koordinasi IPDS & layout'],
            $arya->id => ['peran' => 'Desain & Layout', 'catatan_tugas' => 'Infografis & tata letak'],
            $resa->id => ['peran' => 'Editor', 'catatan_tugas' => 'Verifikasi tabel sosial'],
            $raden->id => ['peran' => 'Editor', 'catatan_tugas' => 'Verifikasi tabel ekonomi'],
        ]);

        // Sample multi-tasks per activity
        $pes->tasks()->createMany([
            ['user_id' => $luluk->id, 'judul_tugas' => 'Pencacahan sampel PES Wilayah Barat', 'target' => '24 ruta', 'progres' => 75, 'tenggat' => '2027-01-18', 'status' => 'berjalan', 'created_by' => $dian->id],
            ['user_id' => $luluk->id, 'judul_tugas' => 'Rekap anomali & catatan lapangan PES', 'target' => '1 laporan', 'progres' => 40, 'tenggat' => '2027-01-22', 'status' => 'berjalan', 'created_by' => $luluk->id],
            ['user_id' => $raden->id, 'judul_tugas' => 'Pemeriksaan isian kuesioner PES', 'target' => '48 dok', 'progres' => 60, 'tenggat' => '2027-01-23', 'status' => 'berjalan', 'created_by' => $dian->id],
            ['user_id' => $canggih->id, 'judul_tugas' => 'Entri & validasi data PES', 'target' => '48 dok', 'progres' => 50, 'tenggat' => '2027-01-24', 'status' => 'berjalan', 'created_by' => $dian->id],
        ]);

        $susenas->tasks()->createMany([
            ['user_id' => $luluk->id, 'judul_tugas' => 'Pencacahan Susenas Kec. Timur', 'target' => '48 ruta', 'progres' => 65, 'tenggat' => '2027-01-24', 'status' => 'berjalan', 'created_by' => $alMaratul->id],
            ['user_id' => $winda->id, 'judul_tugas' => 'Pencacahan Susenas Kec. Utara', 'target' => '48 ruta', 'progres' => 70, 'tenggat' => '2027-01-24', 'status' => 'berjalan', 'created_by' => $alMaratul->id],
            ['user_id' => $resa->id, 'judul_tugas' => 'Supervisi kualitas lapangan', 'target' => '6 BS', 'progres' => 80, 'tenggat' => '2027-01-26', 'status' => 'berjalan', 'created_by' => $alMaratul->id],
        ]);

        $publikasi->tasks()->createMany([
            ['user_id' => $canggih->id, 'judul_tugas' => 'Finalisasi template layout DDA 2027', 'target' => '1 buku', 'progres' => 100, 'tenggat' => '2027-01-15', 'status' => 'selesai', 'created_by' => $canggih->id],
            ['user_id' => $canggih->id, 'judul_tugas' => 'Kompilasi tabel OPD sektor ekonomi', 'target' => '35 tabel', 'progres' => 45, 'tenggat' => '2027-02-05', 'status' => 'berjalan', 'created_by' => $canggih->id],
        ]);

        $this->call([
            PengaturanSeeder::class,
            ExcelDataSeeder::class,
            SampleDataSeeder::class,
        ]);

        // Pastikan seluruh user juga memiliki Spatie role sesuai kolom role
        if (class_exists(\Spatie\Permission\Models\Role::class)) {
            foreach (['ADMIN', 'ADMIN_TU', 'PEGAWAI', 'KEPALA'] as $roleName) {
                \Spatie\Permission\Models\Role::firstOrCreate(['name' => $roleName, 'guard_name' => 'web']);
            }
            User::all()->each(function (User $u) {
                $role = strtoupper((string) ($u->role ?: 'PEGAWAI'));
                $u->syncRoles([$role]);
            });
        }
    }
}
