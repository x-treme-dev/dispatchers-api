<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserLoginTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_super_admin_can_login_and_get_token()
    {
        // Создаем super-admin
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'super-admin',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход
        $response = $this->postJson('/api/login', [
            'email' => 'super@admin.com',
            'password' => 'password123',
        ]);

      // Проверяем успешный вход
    $response->assertStatus(200);
    
    // Проверяем, что есть токен
    $this->assertArrayHasKey('access_token', $response->json());
    
    // Проверяем, что роль super-admin
    $this->assertEquals('super-admin', $response->json('user.role'));
    
    // Проверяем, что токен сохранен в БД
    $this->assertDatabaseCount('personal_access_tokens', 1);
    }

    
}