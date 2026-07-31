<?php

namespace Tests\Feature;

use App\Models\User;
use App\Models\Filial;
use App\Models\Ticket;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;

class AdminRegisterUsersTest extends TestCase
{
    use RefreshDatabase, WithFaker;
    
     public function test_first_user_registration_creates_super_admin()
    {
        // Подготовка данных
        $userData = [
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        // Выполнение запроса
        $response = $this->postJson('/api/register', $userData);

        // Проверка ответа
        $response->assertStatus(201)
            ->assertJson([
                'success' => true,
                'message' => 'Super-admin created successfully',
                'user' => [
                    'name' => 'Super Admin',
                    'email' => 'super@admin.com',
                    'role' => 'super-admin',
                    'is_first_user' => true,
                ]
            ])
            ->assertJsonStructure([
                'success',
                'message',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                    'is_first_user',
                ]
            ]);

        // Проверка в базе данных
        $this->assertDatabaseHas('users', [
            'email' => 'super@admin.com',
            'role' => 'super-admin',
        ]);

    }    

    /**
     * Тест: второй пользователь не может зарегистрироваться
     */
    public function test_second_user_cannot_register()
    {
        // Создаем первого пользователя
        User::create([
            'name' => 'First User',
            'email' => 'first@example.com',
            'password' => bcrypt('password123'),
            'role' => 'super-admin',
            'email_verified_at' => now(),
        ]);

        // Пытаемся зарегистрировать второго пользователя
        $userData = [
            'name' => 'Second User',
            'email' => 'second@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
        ];

        $response = $this->postJson('/api/register', $userData);

        // Проверка ответа
        $response->assertStatus(403)
            ->assertJson([
                'success' => false,
                'message' => 'Registration is closed. Only the super-user can register.',
                'error' => 'REGISTRATION_CLOSED'
            ]);

        // Проверка, что второй пользователь не создан
        $this->assertDatabaseMissing('users', [
            'email' => 'second@example.com',
        ]);
    }

    /**
     * Тест: регистрация с невалидными данными
     */
    public function test_registration_with_invalid_data()
    {
        $response = $this->postJson('/api/register', [
            'name' => '',
            'email' => 'invalid-email',
            'password' => 'short',
            'password_confirmation' => 'different',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name', 'email', 'password']);
    }

    

   /*
   private function printDataAboutUsers($response){
        // Выводим ответ API
        dump('Response:', $response->json());
        
        // Выводим данные из БД
        $users = User::all();
        dump('Users in database:', $users->toArray());
    }

    public function test_admin_can_register_dispatcher()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Dispatcher',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'dispatcher'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                    'access_token',
                    'token_type'
                ]
            ]);

         $this->assertDatabaseHas('users', [
            'email' => 'test@example.com',
            'name' => 'Dispatcher'
        ]);

          //$this->printDataAboutUsers($response);
            
    }

    public function test_admin_can_register_service()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Service',
            'email' => 'service@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'service'
        ]);

        $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                    'access_token',
                    'token_type'
                ]
            ]);

         $this->assertDatabaseHas('users', [
            'email' => 'service@example.com',
            'name' => 'Service'
        ]);

           //$this->printDataAboutUsers($response);
    }

    public function test_admin_can_register_statist()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Statist',
            'email' => 'statist@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'statist'
        ]);

       $response->assertStatus(201)
            ->assertJsonStructure([
                'message',
                'user' => [
                    'id',
                    'name',
                    'email',
                    'role',
                    'access_token',
                    'token_type'
                ]
            ]);

         $this->assertDatabaseHas('users', [
            'email' => 'statist@example.com',
            'name' => 'Statist'
        ]);

          //$this->printDataAboutUsers($response);
    }

     public function test_registration_fails_with_invalid_role()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123',
            'role' => 'invalid_role'
        ]);

        // сервер вернул статус ответа 422
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['role']);
    }

    public function test_registration_fails_without_role()
    {
        $response = $this->postJson('/api/register', [
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => 'password123',
            'password_confirmation' => 'password123'
        ]);

        // сервер вернул статус ответа 422
        $response->assertStatus(422)
            ->assertJsonValidationErrors(['role']);
    }  
    
    */   



}