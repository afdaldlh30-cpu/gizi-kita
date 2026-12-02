<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ArticleCategory;
use App\Models\Measurement;
use App\Models\User;
use App\Services\BmiService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GiziKitaTest extends TestCase
{
    use RefreshDatabase;

    public function test_bmi_service_calculates_and_categorizes_correctly(): void
    {
        $this->assertSame(22.0, BmiService::calculate(60, 165));
        $this->assertSame('Sangat kurus', BmiService::category(16.5));
        $this->assertSame('Kurus', BmiService::category(17.5));
        $this->assertSame('Normal', BmiService::category(22.0));
        $this->assertSame('Gemuk', BmiService::category(26.0));
        $this->assertSame('Obesitas', BmiService::category(28.0));
    }

    public function test_public_pages_are_accessible_after_seeding(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->get('/')->assertOk()->assertSee('Gizi-Kita');
        $this->get('/artikel')->assertOk()->assertSee('Isi Piringku');
        $this->get('/makanan')->assertOk()->assertSee('Nasi Putih');
        $this->get('/kalkulator-imt')->assertOk()->assertSee('bukan diagnosis medis');
    }

    public function test_bmi_calculator_blocks_underage_classification(): void
    {
        $response = $this->post('/kalkulator-imt', [
            'weight_kg' => 50,
            'height_cm' => 160,
            'age' => 15,
        ]);

        $response->assertOk()->assertSee('Khusus Usia Dewasa');
    }

    public function test_web_and_admin_guards_are_isolated(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Test',
            'email' => 'admin@test.local',
            'password' => 'secret123',
        ]);

        $user = User::factory()->create([
            'email' => 'user@test.local',
            'password' => 'secret123',
        ]);

        // Guest accessing admin dashboard is redirected to admin.login
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');

        // Login as admin: authenticated on admin guard, NOT on web guard
        $this->post('/admin/login', [
            'email' => $admin->email,
            'password' => 'secret123',
        ])->assertRedirect('/admin/dashboard');

        $this->assertAuthenticatedAs($admin, 'admin');
        $this->assertGuest('web');
        $this->get('/dashboard')->assertRedirect('/login');

        // Logout admin, login as user: cannot access admin dashboard
        $this->post('/admin/logout');
        $this->post('/login', [
            'email' => $user->email,
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');

        $this->assertAuthenticatedAs($user, 'web');
        $this->assertGuest('admin');
        $this->get('/admin/dashboard')->assertRedirect('/admin/login');
    }

    public function test_user_cannot_modify_or_delete_other_users_measurement(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();

        $measurement = Measurement::create([
            'user_id' => $owner->id,
            'weight_kg' => 65,
            'height_cm' => 170,
            'bmi' => 22.5,
            'bmi_category' => 'Normal',
            'measured_at' => now()->toDateString(),
        ]);

        $this->actingAs($other, 'web')
            ->put("/pemantauan/{$measurement->id}", [
                'weight_kg' => 70,
                'height_cm' => 170,
                'measured_at' => now()->toDateString(),
            ])
            ->assertForbidden();

        $this->actingAs($other, 'web')
            ->delete("/pemantauan/{$measurement->id}")
            ->assertForbidden();
    }

    public function test_admin_can_create_article_with_xss_sanitization(): void
    {
        $admin = Admin::create([
            'name' => 'Admin Test',
            'email' => 'admin2@test.local',
            'password' => 'secret123',
        ]);
        $category = ArticleCategory::create(['name' => 'Tips', 'slug' => 'tips']);

        $this->actingAs($admin, 'admin')
            ->post('/admin/artikel', [
                'category_id' => $category->id,
                'title' => 'Artikel Aman',
                'excerpt' => 'Ringkasan artikel aman.',
                'content' => '<p onclick="alert(1)">Halo</p><script>alert("xss")</script>',
                'is_published' => 1,
            ])
            ->assertRedirect('/admin/artikel');

        $this->assertDatabaseHas('articles', [
            'title' => 'Artikel Aman',
            'content' => '<p>Halo</p>alert("xss")',
        ]);
    }
}
