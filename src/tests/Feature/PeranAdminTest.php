<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Support\MembuatDataFairBid;
use Tests\TestCase;

class PeranAdminTest extends TestCase
{
    use MembuatDataFairBid;
    use RefreshDatabase;

    public function test_admin_ditolak_membuka_halaman_buat_lelang(): void
    {
        $admin = $this->buatUser(['peran' => 'ADMIN']);

        $this->actingAs($admin)
            ->get('/auctions/create')
            ->assertRedirect(route('admin.verifikasi.index'));
    }

    public function test_admin_ditolak_menawar_dan_bid_baru_tidak_disimpan(): void
    {
        $penjual = $this->buatUser();
        $admin = $this->buatUser(['peran' => 'ADMIN']);
        $lelang = $this->buatLelang($penjual);

        $this->actingAs($admin)
            ->post(route('bids.store', $lelang), ['amount' => 100000])
            ->assertRedirect(route('admin.verifikasi.index'));

        $this->assertDatabaseMissing('bid', [
            'auction_id' => $lelang->auction_id,
            'bidder_id' => $admin->user_id,
        ]);
    }

    public function test_pengguna_biasa_tidak_dapat_membuka_verifikasi_admin(): void
    {
        $user = $this->buatUser();

        $this->actingAs($user)
            ->get('/admin/verifikasi')
            ->assertForbidden();
    }

    public function test_navbar_admin_dan_pengguna_biasa_menampilkan_tautan_sesuai_peran(): void
    {
        $admin = $this->buatUser(['peran' => 'ADMIN']);
        $this->actingAs($admin)
            ->get('/')
            ->assertDontSee('Lelang Saya')
            ->assertSee('Audit Log');

        $user = $this->buatUser();
        $this->actingAs($user)
            ->get('/')
            ->assertDontSee('Audit Log')
            ->assertSee('Lelang Saya');
    }
}
