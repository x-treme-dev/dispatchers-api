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

class UsersDeleteTest extends TestCase
{
        use RefreshDatabase, WithFaker;

    public function test_super_admin_can_delete_any_user()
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

        // Создаем пользователя для удаления
        $targetUser = User::factory()->create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'role' => 'admin',
            'filial_id' => $filial->id,
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Авторизация через Sanctum
        Sanctum::actingAs($superAdmin);

         // Удаляем пользователя
        $response = $this->deleteJson("/api/v1/admin/users/{$targetUser->id}");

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
        
        // Проверяем, что пользователь удален
        $this->assertDatabaseMissing('users', [
            'id' => $targetUser->id,
        ]);
        
    }

    public function test_admin_cannot_delete_super_admin()
    {
        $this->seed(FilialsTableSeeder::class);
        
        $filial = Filial::find(3);
    
        // Создаем обычного администратора
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'name' => 'Admin',
            'role' => 'admin',
            'filial_id' => $filial->id,  // добавлен filial_id
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Создаем супер-админа для удаления
        $superAdmin = User::factory()->create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'role' => 'super_admin',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Авторизация через Sanctum
        Sanctum::actingAs($admin);

        // Пытаемся удалить super_admin
        $response = $this->deleteJson("/api/v1/admin/users/{$superAdmin->id}");

        // Ожидаем отказ в доступе (403 Forbidden)
        $response->assertStatus(403);
        
        // Проверяем, что супер-админ НЕ был удален
        $this->assertDatabaseHas('users', [
            'id' => $superAdmin->id,  
            'role' => 'super_admin',
        ]);
    }

    public function test_admin_cannot_delete_admin()
    {
        $this->seed(FilialsTableSeeder::class);
        
        $filial = Filial::find(3);
    
        // Создаем обычного администратора
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'name' => 'Admin',
            'role' => 'admin',
            'filial_id' => $filial->id,  // добавлен filial_id
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Создаем супер-админа для удаления
        $admin_2 = User::factory()->create([
            'name' => 'Admin',
            'email' => 'super@admin.com',
            'role' => 'admin',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Авторизация через Sanctum
        Sanctum::actingAs($admin);

        // Пытаемся удалить super_admin
        $response = $this->deleteJson("/api/v1/admin/users/{$admin_2 -> id}");

        // Ожидаем отказ в доступе (403 Forbidden)
        $response->assertStatus(403);
        
        // Проверяем, что супер-админ НЕ был удален
        $this->assertDatabaseHas('users', [
            'id' => $admin_2->id,  
            'role' => 'admin',
        ]);
    }

     public function test_admin_can_delete_user()
    {
        $this->seed(FilialsTableSeeder::class);
        
        $filial = Filial::find(3);
    
        // Создаем обычного администратора
        $admin = User::factory()->create([
            'email' => 'admin@example.com',
            'name' => 'Admin',
            'role' => 'admin',
            'filial_id' => $filial->id,  // добавлен filial_id
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Создаем service
        $service = User::factory()->create([
            'name' => 'Service',
            'email' => 'service@example.com',
            'role' => 'service',
            'password' => Hash::make('password123'),
            'email_verified_at' => now(),
        ]);

        // Авторизация через Sanctum
        Sanctum::actingAs($admin);

        // Пытаемся удалить service
        $response = $this->deleteJson("/api/v1/admin/users/{$service->id}");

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
                'service' => $service->toArray(),
            ]);
        }

        $response->assertStatus(200);
        
        // Проверяем, что пользователь удален
        $this->assertDatabaseMissing('users', [
            'id' => $service->id,
        ]);
    }

}