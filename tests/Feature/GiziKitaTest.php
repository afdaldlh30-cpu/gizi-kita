<?php

namespace Tests\Feature;

use App\Models\Admin;
use App\Models\ArticleCategory;
use App\Models\Exercise;
use App\Models\ExerciseLog;
use App\Models\Food;
use App\Models\FoodCategory;
use App\Models\FoodLog;
use App\Models\Measurement;
use App\Models\Recipe;
use App\Models\User;
use App\Services\BmiService;
use App\Services\DailySummaryService;
use App\Services\EnergyRequirementService;
use App\Services\NutritionService;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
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
        $this->get('/makanan')->assertOk()->assertSee('Serealia');
        $this->get('/makanan?q=Nasi')->assertOk()->assertSee('Nasi');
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

    public function test_admin_and_user_can_login_with_name_or_email(): void
    {
        $admin = Admin::create([
            'name' => 'admin_utama',
            'email' => 'admin_utama@test.local',
            'password' => 'secret123',
        ]);

        $user = User::factory()->create([
            'name' => 'budi_user',
            'email' => 'budi_user@test.local',
            'password' => 'secret123',
        ]);

        $this->post('/admin/login', [
            'login' => 'admin_utama',
            'password' => 'secret123',
        ])->assertRedirect('/admin/dashboard');
        $this->assertAuthenticatedAs($admin, 'admin');
        $this->post('/admin/logout');

        $this->post('/login', [
            'login' => 'budi_user',
            'password' => 'secret123',
        ])->assertRedirect('/dashboard');
        $this->assertAuthenticatedAs($user, 'web');
    }

    public function test_authenticated_admin_visiting_admin_login_redirects_to_admin_dashboard(): void
    {
        $admin = Admin::create([
            'name' => 'admin_redirect',
            'email' => 'admin_redirect@test.local',
            'password' => 'secret123',
        ]);

        $this->actingAs($admin, 'admin')
            ->get('/admin/login')
            ->assertRedirect('/admin/dashboard');
    }

    public function test_admin_login_ignores_non_admin_intended_url(): void
    {
        $admin = Admin::create([
            'name' => 'admin_intended',
            'email' => 'admin_intended@test.local',
            'password' => 'secret123',
        ]);

        $this->withSession(['url.intended' => 'http://localhost:8000/dashboard'])
            ->post('/admin/login', [
                'login' => 'admin_intended',
                'password' => 'secret123',
            ])
            ->assertRedirect('/admin/dashboard');
    }

    public function test_nutrition_service_and_calorie_target_rules(): void
    {
        $bmr = NutritionService::bmr(70, 170, 25, 'L');
        $this->assertSame(1643.0, $bmr);
        $this->assertSame(2259.0, NutritionService::tdee($bmr, 'light'));

        $teen = User::factory()->create();
        $teen->profile()->update(['birth_date' => now()->subYears(15)->toDateString()]);

        $this->actingAs($teen, 'web')
            ->put('/target-kalori', [
                'mode' => 'auto',
                'weight_kg' => 55,
                'height_cm' => 165,
                'activity_level' => 'light',
                'goal' => 'maintain',
            ])
            ->assertSessionHasErrors('target');

        $adult = User::factory()->create();
        $this->actingAs($adult, 'web')
            ->put('/target-kalori', [
                'mode' => 'auto',
                'weight_kg' => 70,
                'height_cm' => 170,
                'activity_level' => 'moderate',
                'goal' => 'lose',
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('nutrition_targets', ['user_id' => $adult->id, 'is_manual' => false]);
    }

    public function test_food_diary_snapshot_policy_and_search_isolation(): void
    {
        $owner = User::factory()->create();
        $other = User::factory()->create();
        $cat = FoodCategory::create(['name' => 'Serealia', 'slug' => 'serealia']);

        $publicFood = Food::create([
            'category_id' => $cat->id,
            'status' => 'approved',
            'name' => 'Nasi Putih Uji',
            'serving_size_g' => 100,
            'calories' => 130,
            'protein' => 2.7,
            'carbohydrate' => 28.2,
            'fat' => 0.3,
        ]);

        $privateOtherFood = Food::create([
            'category_id' => $cat->id,
            'user_id' => $other->id,
            'status' => 'pending',
            'name' => 'Nasi Rahasia Lain',
            'serving_size_g' => 100,
            'calories' => 200,
            'protein' => 5,
            'carbohydrate' => 40,
            'fat' => 2,
        ]);

        // Search must return approved public food, never another user's private food
        $this->actingAs($owner, 'web')
            ->getJson('/api/makanan/cari?q=Nasi')
            ->assertOk()
            ->assertJsonFragment(['name' => 'Nasi Putih Uji'])
            ->assertJsonMissing(['name' => 'Nasi Rahasia Lain']);

        // Generic comma-form names ("Ayam goreng, bagian dada") should rank before longer brand variants
        Food::create([
            'category_id' => $cat->id,
            'status' => 'approved',
            'name' => 'Ayam goreng Kentucky, bagian dada, crispy',
            'serving_size_g' => 100,
            'calories' => 298,
            'protein' => 25,
            'carbohydrate' => 10,
            'fat' => 17,
        ]);
        Food::create([
            'category_id' => $cat->id,
            'status' => 'approved',
            'name' => 'Ayam goreng, bagian dada',
            'serving_size_g' => 100,
            'calories' => 260,
            'protein' => 27,
            'carbohydrate' => 2.5,
            'fat' => 15,
        ]);

        $searchResults = $this->actingAs($owner, 'web')
            ->getJson('/api/makanan/cari?q=ayam%20goreng')
            ->assertOk()
            ->json();
        $this->assertSame('Ayam goreng, bagian dada', $searchResults[0]['name']);

        // Log 200g -> snapshot 260 kcal
        $this->actingAs($owner, 'web')
            ->post('/diary', [
                'food_id' => $publicFood->id,
                'logged_at' => now()->toDateString(),
                'meal_type' => 'lunch',
                'quantity_g' => 200,
            ])
            ->assertRedirect();

        $log = FoodLog::where('user_id', $owner->id)->firstOrFail();
        $this->assertSame(260.0, (float) $log->calories);

        // Changing food calories later must NOT alter saved snapshot
        $publicFood->update(['calories' => 999]);
        $this->assertSame(260.0, (float) $log->fresh()->calories);

        // Other user cannot update or delete owner's food log
        $this->actingAs($other, 'web')
            ->put("/diary/{$log->id}", ['meal_type' => 'dinner', 'quantity_g' => 100])
            ->assertForbidden();

        $this->actingAs($other, 'web')
            ->delete("/diary/{$log->id}")
            ->assertForbidden();

        // Render v2 user pages (with logged food + favorite) without Blade parse errors
        $owner->favoriteFoods()->attach($publicFood->id);
        $this->actingAs($owner, 'web')->get('/diary')->assertOk()->assertSee('Food Diary Harian');
        $this->actingAs($owner, 'web')->get('/target-kalori')->assertOk()->assertSee('Target Kalori');
        $this->actingAs($owner, 'web')->get('/dashboard')->assertOk()->assertSee('Kalori Hari Ini');
        $this->actingAs($owner, 'web')->get('/profil')->assertOk()->assertSee('Pengaturan Profil');
        $this->actingAs($owner, 'web')->get("/makanan/{$publicFood->id}")->assertOk()->assertSee($publicFood->name);
    }

    public function test_exercise_logging_and_policy_isolation(): void
    {
        $owner = User::factory()->create();
        $owner->profile()->update(['weight_kg' => 60]);
        $other = User::factory()->create();

        $exercise = Exercise::create(['name' => 'Jogging Uji', 'met' => 8.0]);

        $this->actingAs($owner, 'web')
            ->post('/olahraga', [
                'exercise_id' => $exercise->id,
                'logged_at' => now()->toDateString(),
                'duration_min' => 30,
            ])
            ->assertRedirect();

        $log = ExerciseLog::where('user_id', $owner->id)->firstOrFail();
        // 8.0 * 60 * 0.5 = 240 kcal
        $this->assertSame(240.0, (float) $log->calories_burned);

        $this->actingAs($owner, 'web')->get('/olahraga')->assertOk()->assertSee('Jogging Uji');

        $this->actingAs($other, 'web')
            ->delete("/olahraga/{$log->id}")
            ->assertForbidden();
    }

    public function test_custom_food_suggestion_admin_approval_and_csv_import(): void
    {
        $user = User::factory()->create();
        $other = User::factory()->create();
        $admin = Admin::create([
            'name' => 'Admin Fase 3',
            'email' => 'admin_f3@test.local',
            'password' => 'secret123',
        ]);
        $cat = FoodCategory::create(['name' => 'Sayur', 'slug' => 'sayur']);

        // User creates and proposes a custom food
        $this->actingAs($user, 'web')
            ->post('/makanan-saya', [
                'category_id' => $cat->id,
                'name' => 'Sayur Lodeh Rumah',
                'serving_size_g' => 100,
                'calories' => 120,
                'protein' => 4,
                'carbohydrate' => 10,
                'fat' => 7,
                'propose_public' => 1,
            ])
            ->assertRedirect('/makanan-saya');

        $food = Food::where('name', 'Sayur Lodeh Rumah')->firstOrFail();
        $this->assertSame('pending', $food->status);
        $this->assertSame($user->id, $food->user_id);

        // Other user cannot edit it
        $this->actingAs($other, 'web')->get("/makanan-saya/{$food->id}/edit")->assertForbidden();

        // Admin approves suggestion -> becomes public (user_id = null, status = approved)
        $this->actingAs($admin, 'admin')
            ->put("/admin/usulan-makanan/{$food->id}/setujui")
            ->assertRedirect();

        $food->refresh();
        $this->assertSame('approved', $food->status);
        $this->assertNull($food->user_id);

        // Admin CSV import
        $csv = "name,category,calories,protein,carbohydrate,fat\nSup Jagung Uji,Sayur,85,3.2,14.5,1.8\n";
        $file = UploadedFile::fake()->createWithContent('foods.csv', $csv);

        $this->actingAs($admin, 'admin')
            ->post('/admin/makanan-impor', ['csv_file' => $file])
            ->assertRedirect('/admin/makanan');

        $this->assertDatabaseHas('foods', ['name' => 'Sup Jagung Uji', 'status' => 'approved', 'user_id' => null]);
    }

    public function test_reports_recipes_and_account_deletion(): void
    {
        $owner = User::factory()->create(['password' => 'secret123']);
        $other = User::factory()->create();
        $cat = FoodCategory::create(['name' => 'Serealia', 'slug' => 'serealia']);

        $food = Food::create([
            'category_id' => $cat->id,
            'status' => 'approved',
            'name' => 'Beras Uji',
            'serving_size_g' => 100,
            'calories' => 360,
            'protein' => 7,
            'carbohydrate' => 80,
            'fat' => 1,
        ]);

        // Create 2-serving recipe with 200g -> 720 total -> 360 kcal per serving
        $this->actingAs($owner, 'web')
            ->post('/resep', [
                'name' => 'Nasi Tim Uji',
                'servings' => 2,
                'items' => [
                    ['food_id' => $food->id, 'quantity_g' => 200],
                ],
            ])
            ->assertRedirect();

        $recipe = Recipe::where('user_id', $owner->id)->firstOrFail();
        $this->assertSame(360.0, $recipe->perServingNutrition()['calories']);

        // Other user cannot view recipe
        $this->actingAs($other, 'web')->get("/resep/{$recipe->id}")->assertForbidden();

        // Add 1 serving to diary -> 360 kcal logged
        $this->actingAs($owner, 'web')
            ->post("/resep/{$recipe->id}/ke-diary", [
                'logged_at' => now()->toDateString(),
                'meal_type' => 'breakfast',
                'portions' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('food_logs', [
            'user_id' => $owner->id,
            'food_id' => $food->id,
            'meal_type' => 'breakfast',
            'calories' => 360,
        ]);

        // Add recipe to dinner & snack as well
        $this->actingAs($owner, 'web')
            ->post("/resep/{$recipe->id}/ke-diary", [
                'logged_at' => now()->toDateString(),
                'meal_type' => 'dinner',
                'portions' => 1,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('food_logs', [
            'user_id' => $owner->id,
            'food_id' => $food->id,
            'meal_type' => 'dinner',
            'calories' => 360,
        ]);

        // Reports page and CSV export
        $this->actingAs($owner, 'web')->get('/laporan?periode=minggu')->assertOk()->assertSee('Laporan & Analisis Gizi');
        $this->actingAs($owner, 'web')->get('/laporan/ekspor?periode=minggu')->assertOk();

        // Account deletion
        $this->actingAs($owner, 'web')
            ->delete('/profil', ['delete_password' => 'secret123'])
            ->assertRedirect('/');

        $this->assertDatabaseMissing('users', ['id' => $owner->id]);
    }

    public function test_updated_bmi_and_energy_calculator_scenarios(): void
    {
        // 1. Dewasa laki-laki, Body Fat kosong, Aktivitas kosong -> asumsi aktivitas rendah + "Belum tersedia"
        $maleEmpty = $this->post('/kalkulator-imt', [
            'weight_kg' => 70,
            'height_cm' => 170,
            'age' => 25,
            'gender' => 'L',
        ]);
        $maleEmpty->assertOk()
            ->assertSee('24,2')
            ->assertSee('Normal')
            ->assertSee('Belum tersedia')
            ->assertSee('asumsi aktivitas rendah');

        $expectedMaleEer = EnergyRequirementService::estimate(70, 170, 25, 'L', null);
        $this->assertTrue($expectedMaleEer['assumed_activity']);
        $maleEmpty->assertSee(number_format($expectedMaleEer['eer_kcal']));

        // 2. Dewasa perempuan, Body Fat terisi, Aktivitas terisi, Distribusi lemak + Catatan terisi
        $femaleFilled = $this->post('/kalkulator-imt', [
            'weight_kg' => 58,
            'height_cm' => 160,
            'age' => 28,
            'gender' => 'P',
            'activity_level' => 'active',
            'body_fat' => 24.5,
            'body_fat_method' => 'BIA',
            'fat_distribution' => 'abdomen',
            'body_notes' => 'Pengukuran pagi hari sebelum sarapan.',
        ]);
        $femaleFilled->assertOk()
            ->assertSee('22,7')
            ->assertSee('24,5%')
            ->assertSee('BIA')
            ->assertSee('Lebih terlihat pada area perut')
            ->assertSee('Pengukuran pagi hari sebelum sarapan.');

        $expectedFemaleEer = EnergyRequirementService::estimate(58, 160, 28, 'P', 'active');
        $this->assertFalse($expectedFemaleEer['assumed_activity']);
        $femaleFilled->assertSee(number_format($expectedFemaleEer['eer_kcal']));

        // 3. Anak dan remaja (< 18 th) dengan Body Fat terisi -> IMT/U, tanpa EER dewasa, tanpa kategori Body Fat dewasa
        $youth = $this->post('/kalkulator-imt', [
            'weight_kg' => 48,
            'height_cm' => 158,
            'age' => 14,
            'gender' => 'P',
            'body_fat' => 20.0,
            'body_fat_method' => 'BIA',
        ]);
        $youth->assertOk()
            ->assertSee('IMT/U')
            ->assertSee('Tahap Pertumbuhan')
            ->assertSee('Kategori persentase lemak tubuh dewasa tidak ditampilkan untuk usia di bawah 18 tahun')
            ->assertDontSee('kkal / hari (estimasi EER)');
    }

    public function test_deficit_surplus_and_maintenance_goal_planning(): void
    {
        $user = User::factory()->create();
        $user->profile()->update(['birth_date' => now()->subYears(26)->toDateString(), 'gender' => 'L']);

        // 1. Defisit Sedang (-500) + target_weight_kg -> TDEE - 500, macro 40/30/30, estimated weeks
        $this->actingAs($user, 'web')
            ->put('/target-kalori', [
                'mode' => 'auto',
                'weight_kg' => 80,
                'height_cm' => 175,
                'target_weight_kg' => 75,
                'activity_level' => 'moderate',
                'goal' => 'lose',
                'goal_pace' => 'moderate',
            ])
            ->assertRedirect();

        $target = $user->nutritionTarget()->firstOrFail();
        $this->assertSame('lose', $target->goal);
        $this->assertSame(-500, $target->calorie_adjustment);
        $this->assertSame($target->tdee_kcal - 500, $target->calories);
        $this->assertSame(11, NutritionService::estimatedWeeksToGoal(80, 75, -500));

        // 2. Defisit Agresif pada berat rendah -> warning batas aman (< 1500 kkal untuk L)
        $this->actingAs($user, 'web')
            ->put('/target-kalori', [
                'mode' => 'auto',
                'weight_kg' => 52,
                'height_cm' => 165,
                'activity_level' => 'sedentary',
                'goal' => 'lose',
                'goal_pace' => 'aggressive',
            ])
            ->assertSessionHas('warning');

        // 3. Surplus Ringan (+250) + goalStatus evaluation
        $this->actingAs($user, 'web')
            ->put('/target-kalori', [
                'mode' => 'auto',
                'weight_kg' => 58,
                'height_cm' => 172,
                'target_weight_kg' => 63,
                'activity_level' => 'light',
                'goal' => 'gain',
                'goal_pace' => 'mild',
            ])
            ->assertRedirect();

        $surplusTarget = $user->nutritionTarget()->firstOrFail();
        $this->assertSame('gain', $surplusTarget->goal);
        $this->assertSame(250, $surplusTarget->calorie_adjustment);

        $statusOk = NutritionService::goalStatus('gain', $surplusTarget->calories, $surplusTarget->calories, $surplusTarget->tdee_kcal);
        $this->assertSame('Surplus Tercapai', $statusOk['label']);

        $summary = DailySummaryService::forDate($user->fresh(), today());
        $this->assertArrayHasKey('goal_status', $summary);
        $this->assertArrayHasKey('net_calories', $summary);
    }

    public function test_passwords_are_bcrypt_hashed_with_varchar_preview(): void
    {
        $user = User::factory()->create(['password' => 'rahasia123']);
        $admin = Admin::create([
            'name' => 'Admin Baru',
            'email' => 'adminbaru@gizikita.test',
            'password' => 'adminrahasia',
        ]);

        $this->assertStringStartsWith('$2y$', $user->password);
        $this->assertTrue(Hash::check('rahasia123', $user->password));
        $this->assertSame('rahasia123', $user->password_plain);
        $this->assertTrue($user->verifyPassword('rahasia123'));

        $this->assertStringStartsWith('$2y$', $admin->password);
        $this->assertTrue(Hash::check('adminrahasia', $admin->password));
        $this->assertSame('adminrahasia', $admin->password_plain);
        $this->assertTrue($admin->verifyPassword('adminrahasia'));
    }

    public function test_strong_password_validation_on_register_and_profile_update(): void
    {
        $weakPayload = [
            'name' => 'Pengguna Baru',
            'email' => 'baru@gizikita.test',
            'birth_date' => '2000-01-15',
            'gender' => 'L',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $this->post('/register', $weakPayload)
            ->assertSessionHasErrors('password');

        $strongPayload = array_merge($weakPayload, [
            'password' => 'GiziKita1!',
            'password_confirmation' => 'GiziKita1!',
        ]);

        $this->post('/register', $strongPayload)
            ->assertRedirect('/dashboard');

        $user = User::where('email', 'baru@gizikita.test')->firstOrFail();

        $this->actingAs($user, 'web')
            ->put('/profil', [
                'name' => $user->name,
                'email' => $user->email,
                'birth_date' => '2000-01-15',
                'gender' => 'L',
                'password' => 'lemah123',
                'password_confirmation' => 'lemah123',
            ])
            ->assertSessionHasErrors('password');

        $this->actingAs($user, 'web')
            ->put('/profil', [
                'name' => $user->name,
                'email' => $user->email,
                'birth_date' => '2000-01-15',
                'gender' => 'L',
                'password' => 'BaruKuat2@',
                'password_confirmation' => 'BaruKuat2@',
            ])
            ->assertSessionHasNoErrors();

        $this->assertTrue($user->fresh()->verifyPassword('BaruKuat2@'));
    }
}
