<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Filial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;
use Database\Seeders\FilialsTableSeeder;

class UserUpdateTest extends TestCase
{
        use RefreshDatabase, WithFaker;

    public function test_super_admin_can_update_any_user()
    {
        $this->seed(FilialsTableSeeder::class);
        
        $filial = Filial::find(3);
      
        // Создаем супер-админа
        $superAdmin = User::factory()->create([
            'email' => 'super@admin.com',
            'name' => 'Super Admin',
            'role' => 'super_admin',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Создаем пользователя для обновления
        $targetUser = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            //'filial_id' => $filial->id,
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Авторизация через Sanctum
        Sanctum::actingAs($superAdmin);

        // Обновляем пользователя (меняем роль)
        $response = $this->putJson("/api/v1/admin/users/{$targetUser->id}", [
            'name' => 'Change Admin',
            'role' => 'admin',
           //'filial_id' => $filial->id,
        ]);

        // Если ошибка - выводим детали
        if ($response->status() !== 200) {
            dd([
                'status' => $response->status(),
                'response' => $response->json(),
                'auth_user' => [
                    'id' => auth()->id(),
                    'role' => auth()->user()->role,
                    'email' => auth()->user()->email,
                ],
                'target_user' => $targetUser->toArray(),
            ]);
        }

        $response->assertStatus(200);
        
        $this->assertDatabaseHas('users', [
            'id' => $targetUser->id,
            'name' => 'Change Admin',
            'role' => 'admin',
        ]);
    }

}