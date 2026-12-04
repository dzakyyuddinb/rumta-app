<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Santri;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RumtaFlowTest extends TestCase
{
    use RefreshDatabase;

    private function adminUser(): User
    {
        return User::where('phone', '081200000001')->firstOrFail();
    }

    public function test_santri_can_register_and_complete_profile_with_diniyyah(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee("Program Iqro'", false)
            ->assertSee("Program Al-Qur'an", false)
            ->assertSee('Program Diniyyah')
            ->assertSee('Pendaftaran Santri Baru Dibuka')
            ->assertDontSee('Jadwal Sore')
            ->assertDontSee('Masa Percobaan 1 Bulan')
            ->assertDontSee('Kapasitas 50')
            ->assertDontSee('Pilih program sesuai kemampuan awal ananda');

        $res = $this->post('/register', [
            'name' => 'Ahmad Fauzan',
            'phone' => '+62 812-3456-7890',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ]);

        $res->assertRedirect(route('santri.formulir'));

        $santri = Santri::with('user')->firstOrFail();
        $this->assertSame('081234567890', $santri->user->phone);
        $this->assertNull($santri->user->email);
        $this->assertSame('081234567890', $santri->no_wa);
        $this->assertFalse($santri->isProfilLengkap());

        $update = $this->put(route('santri.formulir.update'), [
            'nama_lengkap' => 'Ahmad Fauzan Hakim',
            'nama_panggilan' => 'Fauzan',
            'jenis_kelamin' => 'L',
            'tempat_lahir' => 'Bandung',
            'tanggal_lahir' => '2016-05-10',
            'pendidikan' => 'SD Kelas 4',
            'alamat' => 'Jl. Melati No. 10, Bandung',
            'nama_wali' => 'Budi Hakim',
            'no_wa' => '081234567890',
            'pekerjaan_wali' => 'Wiraswasta',
            'program' => 'diniyyah',
            'kemampuan_awal' => 'Juz 30',
        ]);

        $update->assertRedirect(route('santri.dashboard'));

        $santri->refresh();
        $this->assertTrue($santri->isProfilLengkap());
        $this->assertSame('diniyyah', $santri->program);
        $this->assertSame('6281234567890', $santri->waNumber());
        $this->assertSame('Ahmad Fauzan Hakim', $santri->user->name);
    }

    public function test_settings_trial_lanjut_payment_tunai_and_struk_access(): void
    {
        $admin = $this->adminUser();
        $santriUser = User::factory()->create(['role' => 'santri', 'name' => 'Aisyah']);
        $santri = Santri::create([
            'user_id' => $santriUser->id,
            'nama_lengkap' => 'Aisyah Zahra',
            'jenis_kelamin' => 'P',
            'tempat_lahir' => 'Jakarta',
            'tanggal_lahir' => '2017-01-15',
            'alamat' => 'Jl. Mawar 5',
            'nama_wali' => 'Siti Aminah',
            'no_wa' => '081299988877',
            'program' => 'iqro',
        ]);

        $otherUser = User::factory()->create(['role' => 'santri']);
        Santri::create(['user_id' => $otherUser->id, 'nama_lengkap' => 'Santri Lain']);

        // 1. Admin atur biaya & rekening
        $this->actingAs($admin)
            ->put(route('admin.settings.update'), [
                'biaya_pendaftaran' => 150000,
                'biaya_spp' => 50000,
                'bank_nama' => 'BSI',
                'bank_rekening' => '7123456789',
                'bank_atas_nama' => "Madrasah Diniyyah Roudhatul Muta'alimin",
                'wa_bendahara' => '081111222333',
                'instruksi_pembayaran' => 'Transfer atau tunai ke guru.',
            ])
            ->assertRedirect();

        $this->assertSame('150000', Setting::getValue('biaya_pendaftaran'));

        // 2. Admin ubah ke trial (otomatis isi trial_mulai jika kosong)
        $this->actingAs($admin)
            ->patch(route('admin.santri.status', $santri), [
                'status' => 'trial',
                'trial_selesai' => today()->addDays(5)->toDateString(),
                'catatan_guru' => 'Mulai percobaan 1 bulan.',
            ])
            ->assertRedirect();

        $santri->refresh();
        $this->assertSame('trial', $santri->status);
        $this->assertNotNull($santri->trial_mulai);
        $this->assertSame(5, $santri->trialDaysRemaining());

        // Dashboard admin menampilkan pengingat masa percobaan
        $this->actingAs($admin)
            ->get(route('admin.santri.index'))
            ->assertOk()
            ->assertSee('Pengingat Masa Percobaan')
            ->assertSee('Sisa 5 hari');

        // 3. Admin ubah ke lanjut -> otomatis buat tagihan pendaftaran 150.000
        $this->actingAs($admin)
            ->patch(route('admin.santri.status', $santri), [
                'status' => 'lanjut',
                'catatan_guru' => 'Betah dan semangat.',
            ])
            ->assertRedirect();

        $payment = $santri->payments()->where('jenis', Payment::JENIS_PENDAFTARAN)->firstOrFail();
        $this->assertSame(150000, $payment->jumlah);
        $this->assertSame('belum_bayar', $payment->status);

        // Santri belum boleh buka struk atau kartu santri sebelum lunas
        $this->assertNull($santri->fresh()->nis);
        $this->actingAs($santriUser)
            ->get(route('santri.payments.struk', $payment))
            ->assertForbidden();
        $this->actingAs($santriUser)
            ->get(route('santri.kartu'))
            ->assertForbidden();

        // 4. Admin tandai lunas tunai tanpa field catatan (sesuai form UI) -> terbit nomor struk & NIS otomatis
        $this->actingAs($admin)
            ->patch(route('admin.payments.tunai', $payment))
            ->assertRedirect();

        $payment->refresh();
        $santri->refresh();
        $this->assertTrue($payment->isLunas());
        $this->assertSame('tunai', $payment->metode);
        $this->assertNotNull($payment->nomor_struk);
        $this->assertMatchesRegularExpression('/^RM-\d{6}-[A-HJ-NP-Z]{4}$/', $payment->nomor_struk);
        $suffix = substr($payment->nomor_struk, -4);
        $this->assertCount(4, array_unique(str_split($suffix)));
        $this->assertNotNull($santri->nis);
        $this->assertMatchesRegularExpression('/^\d{8,12}$/', $santri->nis);
        $this->assertSame(now()->format('Y').'0001', $santri->nis);
        $this->assertTrue($santri->hasKartuSantri());

        // Santri pemilik & admin bisa lihat kartu santri & struk; santri lain ditolak 403
        $this->actingAs($santriUser)
            ->get(route('santri.kartu'))
            ->assertOk()
            ->assertSee('KARTU TANDA SANTRI')
            ->assertSee($santri->nis)
            ->assertSee('Aisyah Zahra');

        $this->actingAs($admin)
            ->get(route('admin.santri.kartu', $santri))
            ->assertOk()
            ->assertSee($santri->nis);

        $this->actingAs($otherUser)
            ->get(route('santri.kartu'))
            ->assertForbidden();

        // Pencarian admin & export CSV mendukung NIS
        $this->actingAs($admin)
            ->get(route('admin.santri.index', ['q' => $santri->nis]))
            ->assertOk()
            ->assertSee('Aisyah Zahra')
            ->assertSee($santri->nis);

        $csvWithNis = $this->actingAs($admin)
            ->get(route('admin.santri.export', ['q' => $santri->nis]))
            ->streamedContent();
        $this->assertStringContainsString($santri->nis, $csvWithNis);

        $this->actingAs($santriUser)
            ->get(route('santri.payments.struk', $payment))
            ->assertOk()
            ->assertSee('LUNAS')
            ->assertSee('Bagikan PDF')
            ->assertSee('Unduh PDF')
            ->assertSee($payment->nomor_struk)
            ->assertSee($santri->nis)
            ->assertSee('150.000');

        $this->actingAs($admin)
            ->get(route('admin.payments.struk', $payment))
            ->assertOk()
            ->assertSee($payment->nomor_struk);

        $this->actingAs($otherUser)
            ->get(route('santri.payments.struk', $payment))
            ->assertForbidden();
    }

    public function test_spp_bulanan_transfer_reject_reupload_and_verify(): void
    {
        Storage::fake('public');

        $admin = $this->adminUser();
        $santriUser = User::factory()->create(['role' => 'santri', 'name' => 'Zaid']);
        $santri = Santri::create([
            'user_id' => $santriUser->id,
            'nama_lengkap' => 'Zaid Abdullah',
            'status' => 'lanjut',
            'program' => 'alquran',
        ]);

        // Buat tagihan SPP bulanan
        $this->actingAs($admin)
            ->post(route('admin.santri.spp', $santri), [
                'periode' => '2026-12',
                'jumlah' => 50000,
                'status_awal' => 'belum_bayar',
            ])
            ->assertRedirect();

        // Duplikat periode yang sama ditolak
        $this->actingAs($admin)
            ->post(route('admin.santri.spp', $santri), [
                'periode' => '2026-12',
                'jumlah' => 50000,
                'status_awal' => 'belum_bayar',
            ])
            ->assertSessionHas('err');

        $spp = $santri->payments()->where('jenis', Payment::JENIS_SPP)->firstOrFail();
        $this->assertSame('SPP Bulan Desember 2026', $spp->jenisLabel());

        $tinyPng = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');

        // Santri upload bukti transfer
        $this->actingAs($santriUser)
            ->post(route('santri.payments.bukti', $spp), [
                'bukti' => UploadedFile::fake()->createWithContent('bukti.png', $tinyPng),
            ])
            ->assertRedirect();

        $spp->refresh();
        $this->assertSame('menunggu_verifikasi', $spp->status);
        $this->assertSame('transfer', $spp->metode);
        $this->assertNotEmpty($spp->bukti_data);
        $this->assertNotEmpty($spp->bukti_mime);

        // Santri pemilik & admin dapat membuka bukti transfer dari DB (tidak 403/404 meski disk ephemeral); santri lain ditolak 403
        $this->actingAs($santriUser)
            ->get(route('santri.payments.bukti.show', $spp))
            ->assertOk()
            ->assertHeader('Content-Type', $spp->bukti_mime);

        $this->actingAs($admin)
            ->get(route('admin.payments.bukti.show', $spp))
            ->assertOk()
            ->assertHeader('Content-Type', $spp->bukti_mime);

        $otherSantriUser = User::factory()->create(['role' => 'santri']);
        Santri::create(['user_id' => $otherSantriUser->id, 'nama_lengkap' => 'Santri Lain']);
        $this->actingAs($otherSantriUser)
            ->get(route('santri.payments.bukti.show', $spp))
            ->assertForbidden();

        // Admin tolak bukti dengan alasan
        $this->actingAs($admin)
            ->patch(route('admin.payments.reject', $spp), [
                'catatan' => 'Foto buram, mohon upload ulang.',
            ])
            ->assertRedirect();

        $spp->refresh();
        $this->assertSame('ditolak', $spp->status);
        $this->assertTrue($spp->canUploadBukti());

        // Santri upload ulang, lalu admin verifikasi lunas
        $this->actingAs($santriUser)
            ->post(route('santri.payments.bukti', $spp), [
                'bukti' => UploadedFile::fake()->createWithContent('bukti2.png', $tinyPng),
            ])
            ->assertRedirect();

        $this->actingAs($admin)
            ->patch(route('admin.payments.verify', $spp))
            ->assertRedirect();

        $spp->refresh();
        $this->assertTrue($spp->isLunas());
        $this->assertNotNull($spp->nomor_struk);

        // Buat SPP langsung lunas tunai tanpa catatan
        $this->actingAs($admin)
            ->post(route('admin.santri.spp', $santri), [
                'periode' => '2027-01',
                'jumlah' => 50000,
                'status_awal' => 'lunas_tunai',
            ])
            ->assertRedirect()
            ->assertSessionHas('ok');
    }

    public function test_search_filter_export_csv_and_guru_management(): void
    {
        $admin = $this->adminUser();
        $u1 = User::factory()->create(['role' => 'santri', 'phone' => '081311112222']);
        $u2 = User::factory()->create(['role' => 'santri', 'phone' => '081333334444']);

        Santri::create(['user_id' => $u1->id, 'nama_lengkap' => 'Hasan Diniyyah', 'program' => 'diniyyah', 'status' => 'lanjut']);
        Santri::create(['user_id' => $u2->id, 'nama_lengkap' => 'Fatimah Iqro', 'program' => 'iqro', 'status' => 'pending']);

        // Filter program + search
        $this->actingAs($admin)
            ->get(route('admin.santri.index', ['program' => 'diniyyah', 'q' => 'Hasan']))
            ->assertOk()
            ->assertSee('Hasan Diniyyah')
            ->assertDontSee('Fatimah Iqro');

        // Export CSV
        $csvRes = $this->actingAs($admin)
            ->get(route('admin.santri.export', ['program' => 'diniyyah']));
        $csvRes->assertOk();
        $this->assertStringContainsString('text/csv', (string) $csvRes->headers->get('Content-Type'));
        $content = $csvRes->streamedContent();
        $this->assertStringContainsString('Hasan Diniyyah', $content);
        $this->assertStringContainsString('081311112222', $content);
        $this->assertStringNotContainsString('Fatimah Iqro', $content);

        // Tambah akun guru baru dengan Nomor HP
        $this->actingAs($admin)
            ->post(route('admin.guru.store'), [
                'name' => 'Ustadz Umar',
                'phone' => '+62 813-5555-6666',
                'password' => 'secret1234',
                'password_confirmation' => 'secret1234',
            ])
            ->assertRedirect();

        $guruBaru = User::where('phone', '081355556666')->firstOrFail();
        $this->assertSame('admin', $guruBaru->role);

        // Tidak boleh hapus akun sendiri
        $this->actingAs($admin)
            ->delete(route('admin.guru.destroy', $admin))
            ->assertSessionHas('err');
        $this->assertDatabaseHas('users', ['id' => $admin->id]);

        // Boleh hapus guru lain
        $this->actingAs($admin)
            ->delete(route('admin.guru.destroy', $guruBaru))
            ->assertSessionHas('ok');
        $this->assertDatabaseMissing('users', ['id' => $guruBaru->id]);

        // Ganti password sendiri
        $this->actingAs($admin)
            ->put(route('admin.password.update'), [
                'current_password' => 'password123',
                'new_password' => 'newpass1234',
                'new_password_confirmation' => 'newpass1234',
            ])
            ->assertSessionHas('ok');

        $admin->refresh();
        $this->assertTrue(Hash::check('newpass1234', $admin->password));
    }

    public function test_login_tabs_enforce_santri_and_guru_roles(): void
    {
        $santriUser = User::factory()->create([
            'role' => 'santri',
            'phone' => '081299990000',
            'password' => 'password123',
        ]);
        Santri::create(['user_id' => $santriUser->id, 'nama_lengkap' => 'Santri Uji']);

        // Halaman login menampilkan kedua tab & pakai Nomor HP (tanpa email)
        $this->get('/login')->assertOk()->assertSee('Santri')->assertSee('Guru')->assertSee('Nomor HP')->assertDontSee('Alamat Email');

        // Admin mencoba login di tab Santri -> ditolak
        $this->post('/login', [
            'phone' => '081200000001',
            'password' => 'password123',
            'login_as' => 'santri',
        ])->assertSessionHasErrors('phone');
        $this->assertGuest();

        // Santri mencoba login di tab Guru -> ditolak
        $this->post('/login', [
            'phone' => '081299990000',
            'password' => 'password123',
            'login_as' => 'guru',
        ])->assertSessionHasErrors('phone');
        $this->assertGuest();

        // Login di tab yang sesuai (termasuk format +62) -> berhasil
        $this->post('/login', [
            'phone' => '+62 812-0000-0001',
            'password' => 'password123',
            'login_as' => 'guru',
        ])->assertRedirect(route('admin.santri.index'));
        $this->assertAuthenticated();
    }

    public function test_numeric_nis_expands_from_8_digits_up_to_12_digits(): void
    {
        $year = now()->format('Y');
        $u1 = User::factory()->create(['role' => 'santri']);
        $u2 = User::factory()->create(['role' => 'santri']);
        $u3 = User::factory()->create(['role' => 'santri']);

        // Simulasikan santri ke-9.999 (8 digit)
        Santri::create([
            'user_id' => $u1->id,
            'nama_lengkap' => 'Santri 9999',
            'status' => 'lanjut',
            'nis' => $year.'9999',
        ]);

        // Santri berikutnya otomatis menjadi 9 digit (YYYY10000)
        $s2 = Santri::create(['user_id' => $u2->id, 'nama_lengkap' => 'Santri 10000', 'status' => 'lanjut']);
        $this->assertSame($year.'10000', $s2->issueNis());

        // Dan santri setelah 9 digit tetap urut naik (YYYY10001), tidak tertukar dengan YYYY9999
        $s3 = Santri::create(['user_id' => $u3->id, 'nama_lengkap' => 'Santri 10001', 'status' => 'lanjut']);
        $this->assertSame($year.'10001', $s3->issueNis());
        $this->assertMatchesRegularExpression('/^\d{8,12}$/', $s3->nis);
    }

    public function test_admin_can_toggle_pendaftaran_open_and_closed(): void
    {
        $admin = $this->adminUser();

        // Default: pendaftaran dibuka
        $this->assertTrue(Setting::isPendaftaranDibuka());
        $this->get('/')
            ->assertOk()
            ->assertSee('Pendaftaran Santri Baru Dibuka')
            ->assertSee('Daftar Santri Baru');

        // Admin tutup pendaftaran via tombol toggle
        $this->actingAs($admin)
            ->patch(route('admin.settings.toggle-pendaftaran'))
            ->assertRedirect()
            ->assertSessionHas('ok');

        $this->assertFalse(Setting::isPendaftaranDibuka());

        // Logout agar cek tampilan publik (guest)
        auth()->logout();

        $this->get('/')
            ->assertOk()
            ->assertDontSee('Pendaftaran Santri Baru Dibuka')
            ->assertDontSee('Daftar Santri Baru');

        $this->get('/register')
            ->assertOk()
            ->assertSee('Pendaftaran Sedang Ditutup');

        $this->post('/register', [
            'name' => 'Calon Ditolak',
            'phone' => '081988887777',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ])->assertRedirect(route('register'))->assertSessionHas('err');

        $this->assertDatabaseMissing('users', ['phone' => '081988887777']);

        // Admin buka kembali pendaftaran
        $this->actingAs($admin)
            ->patch(route('admin.settings.toggle-pendaftaran'))
            ->assertRedirect()
            ->assertSessionHas('ok');

        $this->assertTrue(Setting::isPendaftaranDibuka());
    }
}
