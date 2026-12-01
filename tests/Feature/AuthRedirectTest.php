<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AuthRedirectTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_is_redirected_from_root_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));

        $this->get('/login')
            ->assertOk();
    }

    public function test_authenticated_ketua_does_not_hit_redirect_loop_on_root_or_login(): void
    {
        $ketua = User::create([
            'nama_lengkap' => 'Ketua SPMB',
            'email' => 'ketua-redirect@example.test',
            'password' => Hash::make('password'),
            'peran' => 'ketua_spmb',
        ]);

        $this->actingAs($ketua)
            ->get('/')
            ->assertRedirect(route('admin.dashboard'));

        $this->actingAs($ketua)
            ->get('/login')
            ->assertRedirect(route('admin.dashboard'));
    }

    public function test_authenticated_panitia_does_not_hit_redirect_loop_on_root_or_login(): void
    {
        $panitia = User::create([
            'nama_lengkap' => 'Panitia SPMB',
            'email' => 'panitia-redirect@example.test',
            'password' => Hash::make('password'),
            'peran' => 'panitia',
        ]);

        $this->actingAs($panitia)
            ->get('/')
            ->assertRedirect(route('staff.tugas-saya'));

        $this->actingAs($panitia)
            ->get('/login')
            ->assertRedirect(route('staff.tugas-saya'));
    }
}
