<?php

namespace Tests\Feature;

use App\Models\Notification;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatDataFairBid;
use Tests\TestCase;

class ProfilNotifikasiTest extends TestCase
{
    use MembuatDataFairBid;
    use RefreshDatabase;

    public function test_pemilik_dapat_menghapus_notifikasinya_sendiri(): void
    {
        $user = $this->buatUser();
        $notification = $this->buatNotifikasi($user->user_id);

        $this->actingAs($user)
            ->delete(route('notifications.destroy', $notification))
            ->assertRedirect(route('notifications.index'))
            ->assertSessionHas('success', 'Notifikasi dihapus.');

        $this->assertDatabaseMissing('notification', [
            'notification_id' => $notification->notification_id,
        ]);
    }

    public function test_pengguna_lain_mendapat_403_saat_menghapus_notifikasi(): void
    {
        $pemilik = $this->buatUser();
        $penggunaLain = $this->buatUser();
        $notification = $this->buatNotifikasi($pemilik->user_id);

        $this->actingAs($penggunaLain)
            ->delete(route('notifications.destroy', $notification))
            ->assertForbidden();

        $this->assertDatabaseHas('notification', [
            'notification_id' => $notification->notification_id,
        ]);
    }

    private function buatNotifikasi(int|string $userId): Notification
    {
        return Notification::query()->create([
            'user_id' => $userId,
            'tipe' => 'VERIFIKASI',
            'isi' => 'Pembaruan pengujian.',
        ]);
    }
}
