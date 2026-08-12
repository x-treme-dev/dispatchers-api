<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UsersLoginTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_super_admin_can_login_and_get_token()
    {
       // Создаем super-admin
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход
        $response = $this->postJson('/api/login', [
            'email' => 'super@admin.com',
            'password' => 'password123',
        ]);

        // Проверяем успешный вход
        $response->assertStatus(200)
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                ]
            ]);

        // Проверяем наличие токена
        $this->assertNotEmpty($response->json('access_token'));
        
        // Проверяем роль
        $this->assertEquals('super_admin', $response->json('user.role'));

        // Проверяем данные пользователя
        $this->assertEquals($user->id, $response->json('user.id'));
        $this->assertEquals('super@admin.com', $response->json('user.email'));

        // Проверяем, что токен сохранен в БД
        $this->assertDatabaseCount('personal_access_tokens', 1);

    }

    public function test_super_admin_cannot_login_with_wrong_password()
    {
       // Создаем super-admin
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Пытаемся войти с НЕВЕРНЫМ паролем
        $response = $this->postJson('/api/login', [
            'email' => 'super@admin.com',
            'password' => 'password_wrong', // Неверный пароль
        ]);

          // Проверяем сообщение об ошибке
        $response->assertJson([
            'message' => 'Проверьте логин и пароль и повторите попытку',
            'errors' => [
                'email' => [
                    'Проверьте логин и пароль и повторите попытку'
                ]
            ]
        ]);

        // Проверяем, что токен НЕ создан
        $this->assertDatabaseCount('personal_access_tokens', 0);
        
        // Проверяем, что пользователь не аутентифицирован
        $this->assertGuest();

    }

    public function test_super_admin_cannot_login_with_wrong_email()
    {
       // Создаем super-admin
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Пытаемся войти с НЕВЕРНЫМ паролем
        $response = $this->postJson('/api/login', [
            'email' => 'nonsuper@admin.com',
            'password' => 'password123', // Неверный пароль
        ]);

       

          // Проверяем сообщение об ошибке
        $response->assertJson([
            'message' => 'Проверьте логин и пароль и повторите попытку',
            'errors' => [
                'email' => [
                    'Проверьте логин и пароль и повторите попытку'
                ]
            ]
        ]);

        // Проверяем, что токен НЕ создан
        $this->assertDatabaseCount('personal_access_tokens', 0);
        
        // Проверяем, что пользователь не аутентифицирован
        $this->assertGuest();

    }


     public function test_user_can_login_and_get_token()
    {
       // Создаем super-admin
        $user = User::create([
            'name' => 'Service',
            'email' => 'service@example.com',
            'password' => Hash::make('password123'),
            'role' => 'service',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход
        $response = $this->postJson('/api/login', [
            'email' => 'service@example.com',
            'password' => 'password123',
        ]);

        // Проверяем успешный вход
        $response->assertStatus(200)
            ->assertJsonStructure([
                'access_token',
                'token_type',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                ]
            ]);

        // Проверяем наличие токена
        $this->assertNotEmpty($response->json('access_token'));
        
        // Проверяем роль
        $this->assertEquals('service', $response->json('user.role'));

        // Проверяем данные пользователя
        $this->assertEquals($user->id, $response->json('user.id'));
        $this->assertEquals('service@example.com', $response->json('user.email'));

        // Проверяем, что токен сохранен в БД
        $this->assertDatabaseCount('personal_access_tokens', 1);

    }



    

     

    
}