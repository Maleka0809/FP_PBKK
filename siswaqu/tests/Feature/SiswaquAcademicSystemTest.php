<?php

namespace Tests\Feature;

use App\Models\Guru;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Nilai;
use App\Models\Siswa;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class SiswaquAcademicSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_to_login_page(): void
    {
        $this->get('/dashboard')->assertRedirect('/login');
        $this->get('/siswa')->assertRedirect('/login');
        $this->get('/nilai')->assertRedirect('/login');
        $this->get('/laporan')->assertRedirect('/login');
    }

    public function test_login_with_valid_and_invalid_credentials(): void
    {
        $admin = User::factory()->admin()->create([
            'email' => 'admin@test.sch.id',
            'password' => 'rahasia123',
        ]);

        // Invalid password
        $this->from('/login')->post('/login', [
            'email' => 'admin@test.sch.id',
            'password' => 'salah123',
        ])->assertRedirect('/login')->assertSessionHasErrors('email');

        $this->assertGuest();

        // Valid password
        $this->post('/login', [
            'email' => 'admin@test.sch.id',
            'password' => 'rahasia123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($admin);

        // Logout
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }

    public function test_admin_can_crud_master_data_and_unique_constraints_are_enforced(): void
    {
        $admin = User::factory()->admin()->create();

        // 1. Kelas CRUD
        $this->actingAs($admin)->post('/kelas', [
            'nama_kelas' => 'X IPA 1',
            'tahun_ajaran' => '2026/2027',
        ])->assertRedirect(route('kelas.index'));

        $kelas = Kelas::firstOrFail();
        $this->assertSame('X IPA 1', $kelas->nama_kelas);

        // 2. Guru CRUD & NIP unik
        $this->actingAs($admin)->post('/guru', [
            'nip' => '198501012010011001',
            'nama' => 'Budi Santoso, S.Pd.',
            'jenis_kelamin' => 'L',
            'telepon' => '08123456789',
        ])->assertRedirect(route('guru.index'));

        // NIP ganda ditolak
        $this->actingAs($admin)->post('/guru', [
            'nip' => '198501012010011001',
            'nama' => 'Guru Duplikat',
            'jenis_kelamin' => 'P',
        ])->assertSessionHasErrors('nip');

        $guru = Guru::firstOrFail();

        // 3. Mapel CRUD & penentuan guru pengampu
        $this->actingAs($admin)->post('/mapel', [
            'kode_mapel' => 'MTK-10',
            'nama_mapel' => 'Matematika Wajib',
            'guru_id' => $guru->id,
        ])->assertRedirect(route('mapel.index'));

        $mapel = Mapel::firstOrFail();
        $this->assertSame($guru->id, $mapel->guru_id);

        // 4. Siswa CRUD, penempatan kelas, & NIS unik
        $this->actingAs($admin)->post('/siswa', [
            'nis' => '20260001',
            'nama' => 'Andi Pratama',
            'kelas_id' => $kelas->id,
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2010-05-14',
            'alamat' => 'Jl. Merdeka No. 10',
        ])->assertRedirect(route('siswa.index'));

        // NIS ganda ditolak
        $this->actingAs($admin)->post('/siswa', [
            'nis' => '20260001',
            'nama' => 'Siswa Duplikat',
            'kelas_id' => $kelas->id,
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2010-06-15',
            'alamat' => 'Jl. Pahlawan No. 2',
        ])->assertSessionHasErrors('nis');

        $siswa = Siswa::firstOrFail();

        // 5. Aturan Penghapusan: Kelas yang masih berisi siswa tidak dapat dihapus
        $this->actingAs($admin)
            ->delete(route('kelas.destroy', $kelas))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('kelas', ['id' => $kelas->id]);

        // 6. Aturan Penghapusan: Guru yang masih mengampu mapel tidak dapat dihapus
        $this->actingAs($admin)
            ->delete(route('guru.destroy', $guru))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('guru', ['id' => $guru->id]);

        // 7. Menghapus siswa ikut menghapus nilai terkait (cascade)
        $nilai = Nilai::create([
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapel->id,
            'nilai' => 88,
        ]);

        $this->actingAs($admin)
            ->delete(route('siswa.destroy', $siswa))
            ->assertRedirect(route('siswa.index'));

        $this->assertDatabaseMissing('siswa', ['id' => $siswa->id]);
        $this->assertDatabaseMissing('nilai', ['id' => $nilai->id]);

        // Setelah kelas kosong, kelas dapat dihapus
        $this->actingAs($admin)
            ->delete(route('kelas.destroy', $kelas))
            ->assertRedirect(route('kelas.index'));
        $this->assertDatabaseMissing('kelas', ['id' => $kelas->id]);
    }

    public function test_guru_grade_rules_and_subject_ownership_restrictions(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X IPA 1', 'tahun_ajaran' => '2026/2027']);
        $siswa = Siswa::create([
            'kelas_id' => $kelas->id,
            'nis' => '20261111',
            'nama' => 'Dewi Lestari',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2010-08-21',
            'alamat' => 'Surabaya',
        ]);

        $userGuru1 = User::factory()->guru()->create();
        $guru1 = Guru::create([
            'user_id' => $userGuru1->id,
            'nip' => '19880001',
            'nama' => 'Guru Matematika',
            'jenis_kelamin' => 'L',
        ]);

        $userGuru2 = User::factory()->guru()->create();
        $guru2 = Guru::create([
            'user_id' => $userGuru2->id,
            'nip' => '19880002',
            'nama' => 'Guru Bahasa',
            'jenis_kelamin' => 'P',
        ]);

        $mapelGuru1 = Mapel::create([
            'guru_id' => $guru1->id,
            'kode_mapel' => 'MTK-10',
            'nama_mapel' => 'Matematika',
        ]);

        $mapelGuru2 = Mapel::create([
            'guru_id' => $guru2->id,
            'kode_mapel' => 'BIN-10',
            'nama_mapel' => 'Bahasa Indonesia',
        ]);

        // Guru 1 menginput nilai valid (0-100) pada mapel yang diampunya
        $this->actingAs($userGuru1)->post('/nilai', [
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapelGuru1->id,
            'nilai' => 90,
        ])->assertRedirect(route('nilai.index', ['mapel_id' => $mapelGuru1->id]));

        $this->assertDatabaseHas('nilai', [
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapelGuru1->id,
        ]);

        // Nilai ganda untuk siswa & mapel yang sama ditolak
        $this->actingAs($userGuru1)->post('/nilai', [
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapelGuru1->id,
            'nilai' => 85,
        ])->assertSessionHasErrors('mapel_id');

        // Nilai di luar rentang 0-100 ditolak
        $siswa2 = Siswa::create([
            'kelas_id' => $kelas->id,
            'nis' => '20261112',
            'nama' => 'Rizky Ramadhan',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2010-11-03',
            'alamat' => 'Sidoarjo',
        ]);

        $this->actingAs($userGuru1)->post('/nilai', [
            'siswa_id' => $siswa2->id,
            'mapel_id' => $mapelGuru1->id,
            'nilai' => 105,
        ])->assertSessionHasErrors('nilai');

        $this->actingAs($userGuru1)->post('/nilai', [
            'siswa_id' => $siswa2->id,
            'mapel_id' => $mapelGuru1->id,
            'nilai' => -5,
        ])->assertSessionHasErrors('nilai');

        // UAT #5: Guru mengakses atau menginput nilai pada mapel yang TIDAK diampu -> 403 Forbidden
        $this->actingAs($userGuru1)
            ->get(route('mapel.show', $mapelGuru2))
            ->assertForbidden();

        $this->actingAs($userGuru1)->post('/nilai', [
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapelGuru2->id,
            'nilai' => 80,
        ])->assertForbidden();

        $nilaiGuru2 = Nilai::create([
            'siswa_id' => $siswa->id,
            'mapel_id' => $mapelGuru2->id,
            'nilai' => 82,
        ]);

        $this->actingAs($userGuru1)
            ->put(route('nilai.update', $nilaiGuru2), ['nilai' => 99])
            ->assertForbidden();

        // Guru tidak dapat mengakses manajemen user atau tambah siswa
        $this->actingAs($userGuru1)->get('/users')->assertForbidden();
        $this->actingAs($userGuru1)->get('/siswa/create')->assertForbidden();
    }

    public function test_siswa_can_only_view_own_profile_and_grades_and_url_tampering_is_blocked(): void
    {
        $kelas = Kelas::create(['nama_kelas' => 'X IPA 1', 'tahun_ajaran' => '2026/2027']);
        $guru = Guru::create(['nip' => '19900001', 'nama' => 'Pak Ahmad', 'jenis_kelamin' => 'L']);
        $mapel = Mapel::create(['guru_id' => $guru->id, 'kode_mapel' => 'INF-10', 'nama_mapel' => 'Informatika']);

        $userSiswa1 = User::factory()->siswa()->create(['name' => 'Siswa Satu']);
        $siswa1 = Siswa::create([
            'user_id' => $userSiswa1->id,
            'kelas_id' => $kelas->id,
            'nis' => '20262001',
            'nama' => 'Siswa Satu',
            'jenis_kelamin' => 'L',
            'tanggal_lahir' => '2010-01-01',
            'alamat' => 'Alamat 1',
        ]);

        $userSiswa2 = User::factory()->siswa()->create(['name' => 'Siswa Dua']);
        $siswa2 = Siswa::create([
            'user_id' => $userSiswa2->id,
            'kelas_id' => $kelas->id,
            'nis' => '20262002',
            'nama' => 'Siswa Dua Rahasia',
            'jenis_kelamin' => 'P',
            'tanggal_lahir' => '2010-02-02',
            'alamat' => 'Alamat 2',
        ]);

        Nilai::create(['siswa_id' => $siswa1->id, 'mapel_id' => $mapel->id, 'nilai' => 91]);
        $mapelLain = Mapel::create(['guru_id' => $guru->id, 'kode_mapel' => 'FIS-10', 'nama_mapel' => 'Fisika']);
        Nilai::create(['siswa_id' => $siswa2->id, 'mapel_id' => $mapelLain->id, 'nilai' => 77]);

        // Siswa 1 melihat nilainya sendiri (UAT #6)
        $response = $this->actingAs($userSiswa1)->get('/nilai');
        $response->assertOk();
        $response->assertSee('Informatika');
        $response->assertSee('91');
        $response->assertDontSee('Fisika');

        // Siswa 1 mengakses profilnya sendiri -> 200 OK
        $this->actingAs($userSiswa1)->get(route('siswa.show', $siswa1))->assertOk();

        // Security Testing (12.4): Siswa 1 mengubah ID pada URL untuk melihat Siswa 2 -> 403 Forbidden
        $this->actingAs($userSiswa1)->get(route('siswa.show', $siswa2))->assertForbidden();
        $this->actingAs($userSiswa1)->get(route('laporan.nilai-siswa', ['siswa_id' => $siswa2->id]))->assertForbidden();

        // Siswa tidak boleh mengakses halaman kelas, guru, mapel, users, atau input nilai
        $this->actingAs($userSiswa1)->get('/kelas')->assertForbidden();
        $this->actingAs($userSiswa1)->get('/guru')->assertForbidden();
        $this->actingAs($userSiswa1)->get('/mapel')->assertForbidden();
        $this->actingAs($userSiswa1)->get('/users')->assertForbidden();
        $this->actingAs($userSiswa1)->post('/nilai', [
            'siswa_id' => $siswa1->id,
            'mapel_id' => $mapelLain->id,
            'nilai' => 100,
        ])->assertForbidden();
    }

    public function test_dashboard_and_pdf_reports_can_be_downloaded(): void
    {
        $this->seed();

        $admin = User::where('role', 'admin')->firstOrFail();
        $siswa = Siswa::firstOrFail();
        $mapel = Mapel::firstOrFail();

        // Dashboard menampilkan ringkasan
        $this->actingAs($admin)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Dashboard Akademik');

        // FR-030: PDF Daftar siswa per kelas
        $pdf1 = $this->actingAs($admin)->get(route('laporan.siswa-kelas'));
        $pdf1->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf1->headers->get('Content-Type'));

        // FR-031: PDF Daftar guru dan mapel
        $pdf2 = $this->actingAs($admin)->get(route('laporan.guru-mapel'));
        $pdf2->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf2->headers->get('Content-Type'));

        // FR-032: PDF Rekap nilai per mapel
        $pdf3 = $this->actingAs($admin)->get(route('laporan.nilai-mapel', ['mapel_id' => $mapel->id]));
        $pdf3->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf3->headers->get('Content-Type'));

        // FR-033: PDF Rekap nilai per siswa
        $pdf4 = $this->actingAs($admin)->get(route('laporan.nilai-siswa', ['siswa_id' => $siswa->id]));
        $pdf4->assertOk();
        $this->assertStringContainsString('application/pdf', (string) $pdf4->headers->get('Content-Type'));
    }
}
