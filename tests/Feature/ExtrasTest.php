<?php

namespace Tests\Feature;

use App\Livewire\Admin\SettingsPage;
use App\Livewire\Auth\Login;
use App\Livewire\Azan;
use App\Livewire\Checkin\Index as CheckinIndex;
use App\Livewire\Weather;
use App\Models\AuditLog;
use App\Models\Kelas;
use App\Models\Setting;
use App\Models\StaffCheckin;
use App\Services\PrayerTimes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Http;
use Livewire\Livewire;
use Tests\AppTestCase;

class ExtrasTest extends AppTestCase
{
    private function locate(): void
    {
        Setting::putValue('checkin', ['lat' => '3.8077000', 'lng' => '103.3260000', 'radius' => 100]);
    }

    // ---------- check-in with GPS ----------

    public function test_check_in_needs_the_masjid_location_to_be_set(): void
    {
        $this->actingAs($this->makeUser('teacher'));

        Livewire::test(CheckinIndex::class)->call('checkIn', 3.8077, 103.3260, 10.0)
            ->assertSet('error', 'Lokasi masjid belum ditetapkan oleh admin.');
        $this->assertSame(0, StaffCheckin::count());
    }

    public function test_check_in_inside_the_radius_then_check_out_and_no_second_check_in(): void
    {
        $this->locate();
        $t = $this->makeUser('teacher');
        $this->actingAs($t);

        $c = Livewire::test(CheckinIndex::class)->call('checkIn', 3.8077, 103.3260, 10.0)->assertSet('message', 'Daftar masuk berjaya.');
        $this->assertSame('checked_in', StaffCheckin::first()->status);

        $c->call('checkIn', 3.8077, 103.3260, 10.0)->assertSet('error', 'Anda sudah daftar masuk hari ini. Sila daftar keluar dahulu.');
        $c->call('checkOut', 3.8077, 103.3260, 10.0)->assertSet('message', 'Daftar keluar berjaya.');
        $this->assertSame('checked_out', StaffCheckin::first()->status);

        $c->call('checkIn', 3.8077, 103.3260, 10.0)->assertSet('error', 'Anda sudah selesai daftar masuk dan keluar hari ini.');
        $c->call('checkOut', 3.8077, 103.3260, 10.0)->assertSet('error', 'Tiada daftar masuk aktif untuk hari ini.');
        $this->assertSame(1, StaffCheckin::count());
    }

    public function test_check_in_far_away_is_refused_and_weak_gps_widens_the_circle_a_little(): void
    {
        $this->locate();
        $this->actingAs($this->makeUser('teacher'));

        // about 1.1 km away
        Livewire::test(CheckinIndex::class)->call('checkIn', 3.8177, 103.3260, 5.0)->assertSet('message', null);
        $this->assertSame(0, StaffCheckin::count());

        // about 145 m away: too far for 100 m, fine when the GPS says it can be off by 60 m
        $c = Livewire::test(CheckinIndex::class);
        $c->call('checkIn', 3.8090, 103.3260, 5.0);
        $this->assertSame(0, StaffCheckin::count());
        $c->call('checkIn', 3.8090, 103.3260, 60.0)->assertSet('message', 'Daftar masuk berjaya.');
        $this->assertSame(1, StaffCheckin::count());
    }

    public function test_check_in_history_scope_and_access(): void
    {
        $this->locate();
        $a = $this->makeUser('teacher', ['nama' => 'Ustaz A']);
        $b = $this->makeUser('teacher', ['nama' => 'Ustaz B']);
        foreach ([$a, $b] as $u) {
            StaffCheckin::create(['user_id' => $u->id, 'check_in_at' => now(), 'check_in_lat' => 3.8077, 'check_in_lng' => 103.3260, 'check_in_distance' => 5]);
        }

        $this->actingAs($a);
        Livewire::test(CheckinIndex::class)->assertViewHas('rows', fn ($r) => $r->count() === 1 && $r->first()->user_id === $a->id);
        $this->actingAs($this->makeUser('student'))->get('/daftar-masuk')->assertForbidden();

        $admin = $this->makeUser('admin');
        $this->actingAs($admin);
        Livewire::test(CheckinIndex::class)->assertSee('Ustaz A')->assertSee('Ustaz B');
        $csv = $this->get('/daftar-masuk/csv')->assertOk()->streamedContent();
        $this->assertStringContainsString('Ustaz B', $csv);
        $this->actingAs($a)->get('/daftar-masuk/csv')->assertForbidden();
    }

    // ---------- settings ----------

    public function test_admin_saves_settings_and_bad_values_are_rejected(): void
    {
        $this->actingAs($this->makeUser('student'))->get('/tetapan')->assertForbidden();

        $this->actingAs($this->makeUser('admin'));
        Livewire::test(SettingsPage::class)
            ->set('nama', 'Masjid Ujian')->set('lat', '3.8077')->set('lng', '103.326')->set('radius', '150')->set('zone', 'PHG02')->set('resitFee', '10')
            ->call('save')->assertSet('saved', true);

        $this->assertSame(150, Setting::getValue('checkin')['radius']);
        $this->assertSame('Masjid Ujian', Setting::getValue('masjid')['nama']);
        $this->assertEquals(10, Setting::getValue('resit_fee'));

        Livewire::test(SettingsPage::class)->set('lat', '200')->set('lng', '103')->set('radius', '5')->set('zone', 'abc')
            ->call('save')->assertHasErrors(['lat', 'radius', 'zone']);
    }

    // ---------- audit log ----------

    public function test_important_changes_are_logged_without_secrets(): void
    {
        $this->actingAs($admin = $this->makeUser('admin'));
        $k = Kelas::create(['nama_kelas' => 'Kelas Audit', 'yuran' => 10, 'kapasiti' => 5, 'status' => 'aktif']);
        $k->update(['yuran' => 20]);

        $created = AuditLog::where('subject_type', 'Kelas')->where('action', 'created')->first();
        $this->assertSame($admin->id, $created->user_id);
        $updated = AuditLog::where('subject_type', 'Kelas')->where('action', 'updated')->first();
        $this->assertArrayHasKey('yuran', $updated->details['changes']);

        $u = $this->makeUser('student');
        $before = AuditLog::where('subject_type', 'User')->where('action', 'updated')->count();
        $u->update(['telefon' => '0199999999', 'alamat' => 'Jalan Rahsia 1']);
        $this->assertSame($before, AuditLog::where('subject_type', 'User')->where('action', 'updated')->count());

        $u->update(['password' => 'newpass1']);
        $pw = AuditLog::where('action', 'password_changed')->first();
        $this->assertNotNull($pw);
        $this->assertNull($pw->details);
        $this->assertStringNotContainsString('newpass1', json_encode(AuditLog::all()->toArray()));
        $this->assertStringNotContainsString('0199999999', json_encode(AuditLog::all()->toArray()));
    }

    public function test_login_is_logged_and_the_audit_page_is_admin_only(): void
    {
        $this->makeUser('student', ['telefon' => '0123456789', 'password' => 'secret1']);
        Livewire::test(Login::class)->set('telefon', '0123456789')->set('password', 'secret1')->call('login');
        $this->assertSame(1, AuditLog::where('action', 'login')->count());

        $this->actingAs($this->makeUser('teacher'))->get('/log-audit')->assertForbidden();
        $this->actingAs($this->makeUser('admin'))->get('/log-audit')->assertOk()->assertSee('Log Audit');
    }

    // ---------- weather and prayer times ----------

    public function test_weather_page_shows_data_or_an_offline_message(): void
    {
        $this->actingAs($this->makeUser('student'));
        Livewire::test(Weather::class)->assertSee('tidak dapat dimuatkan');

        Http::fake(['api.open-meteo.com/*' => Http::response([
            'current' => ['temperature_2m' => 31.4, 'relative_humidity_2m' => 70, 'weather_code' => 61, 'wind_speed_10m' => 8.2],
            'daily' => ['time' => ['2026-12-12'], 'weather_code' => [3], 'temperature_2m_max' => [32], 'temperature_2m_min' => [24], 'precipitation_probability_max' => [60]],
        ])]);
        \Illuminate\Support\Facades\Cache::flush();
        Livewire::test(Weather::class)->assertSee('31')->assertSee('Hujan')->assertSee('Mendung');
    }

    public function test_prayer_times_page_and_next_prayer_logic(): void
    {
        $this->actingAs($this->makeUser('student'));
        Livewire::test(Azan::class)->assertSee('tidak dapat dimuatkan');

        Http::fake(['www.e-solat.gov.my/*' => Http::response(['prayerTime' => [[
            'hijri' => '1448-06-01', 'date' => '12-Dec-2026', 'imsak' => '05:41:00', 'fajr' => '05:51:00', 'syuruk' => '07:02:00',
            'dhuhr' => '13:03:00', 'asr' => '16:25:00', 'maghrib' => '19:03:00', 'isha' => '20:14:00',
        ]]])]);
        \Illuminate\Support\Facades\Cache::flush();
        Livewire::test(Azan::class)->assertSee('Subuh')->assertSee('05:51')->assertSee('Isyak')->assertSee('PHG02');

        $times = ['Subuh' => '05:51', 'Zohor' => '13:03', 'Asar' => '16:25', 'Maghrib' => '19:03', 'Isyak' => '20:14'];
        $this->assertSame('Asar', PrayerTimes::next($times, Carbon::parse('2026-12-12 14:00')));
        $this->assertSame('Subuh', PrayerTimes::next($times, Carbon::parse('2026-12-12 03:00')));
        $this->assertNull(PrayerTimes::next($times, Carbon::parse('2026-12-12 21:30')));
    }
}