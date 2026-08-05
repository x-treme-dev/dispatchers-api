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
                'message' => 'super_admin created successfully',
                'user' => [
                    'name' => 'Super Admin',
                    'email' => 'super@admin.com',
                    'role' => 'super_admin',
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
            'role' => 'super_admin',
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
            'role' => 'super_admin',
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
                'message' => 'Registration is closed. Only the super_user can register.',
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

  

    public function test_super_admin_can_register_some_role()
    {
         // 1. Создаем супер-админа
    $super_admin = User::factory()->create([
        'email' => 'admin@example.com',
        'name' => 'Super Admin',
        'role' => 'super_admin'
    ]);

    // 2. Проверяем роль
    $this->assertEquals('super_admin', $super_admin->role);

    // 3. Аутентификация через Sanctum
    Sanctum::actingAs($super_admin);

    // 4. Проверяем, что пользователь авторизован
    $this->assertAuthenticated('sanctum');
    
    // 5. Проверяем роль текущего пользователя
    $this->assertEquals('super_admin', auth()->user()->role);

    // 6. Отправляем запрос
    $response = $this->postJson('/api/v1/admin/users', [
        'name' => 'Dispatcher',
        'email' => 'dispatcher@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'dispatcher',
    ]);

    // 7. Если ошибка - выводим детали
    if ($response->status() !== 201) {
        dd([
            'status' => $response->status(),
            'response' => $response->json(),
            'user' => [
                'id' => $super_admin->id,
                'role' => $super_admin->role,
                'email' => $super_admin->email
            ],
            'auth_user' => auth()->user() ? [
                'id' => auth()->id(),
                'role' => auth()->user()->role
            ] : null,
            'is_authenticated' => auth()->check()
        ]);
    }

    $response->assertStatus(201);
    }

  public function test_admin_can_register_some_role()
    {
         // 1. Создаем супер-админа
    $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'name' => 'Admin',
        'role' => 'admin'
    ]);

    // 2. Проверяем роль
    $this->assertEquals('admin', $admin->role);

    // 3. Аутентификация через Sanctum
    Sanctum::actingAs($admin);

    // 4. Проверяем, что пользователь авторизован
    $this->assertAuthenticated('sanctum');
    
    // 5. Проверяем роль текущего пользователя
    $this->assertEquals('admin', auth()->user()->role);

    // 6. Отправляем запрос
    $response = $this->postJson('/api/v1/admin/users', [
        'name' => 'Service',
        'email' => 'service@example.com',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => 'service',
    ]);

    // 7. Если ошибка - выводим детали
    if ($response->status() !== 201) {
        dd([
            'status' => $response->status(),
            'response' => $response->json(),
            'user' => [
                'id' => $admin->id,
                'role' => $admin->role,
                'email' => $admin->email
            ],
            'auth_user' => auth()->user() ? [
                'id' => auth()->id(),
                'role' => auth()->user()->role
            ] : null,
            'is_authenticated' => auth()->check()
        ]);
    }

    $response->assertStatus(201);
    }
  
    public function test_admin_cannot_register_super_admin(){

             // Создаем обычного пользователя (не админа)
        $admin = User::factory()->create([
        'email' => 'admin@example.com',
        'name' => 'Admin',
        'role' => 'admin'
        ]);

        // Пытаемся создать нового пользователя
        $response = $this->actingAs($admin)
            ->postJson('/api/v1/admin/users', [
                'name' => 'Super Admin',
                'email' => 'super@admin.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'super_admin'
            ]);
    
            // Проверяем, что доступ запрещен
        $response->assertStatus(403)
            ->assertJson([
                    'message' => 'Access denied. Admin cannot create super super_admin'
            ]);

        // Дополнительно проверяем, что пользователь НЕ создан в базе
        $this->assertDatabaseMissing('users', [
            'email' => 'super@admin.com',
        ]);
   }


   public function test_user_cannot_register_role(){

             // Создаем обычного пользователя (не админа)
        $dispatcher = User::factory()->create([
        'email' => 'dispatcher@example.com',
        'name' => 'Dispatcher',
        'role' => 'dispatcher'
        ]);

        // Пытаемся создать нового пользователя
        $response = $this->actingAs($dispatcher)
            ->postJson('/api/v1/admin/users', [
                'name' => 'Service',
                'email' => 'service@example.com',
                'password' => 'password123',
                'password_confirmation' => 'password123',
                'role' => 'service',
                'filial_id' => 1
            ]);

            // Проверяем, что доступ запрещен
        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Access denied. Required roles: super_admin, admin'
            ]);

        // Дополнительно проверяем, что пользователь НЕ создан в базе
        $this->assertDatabaseMissing('users', [
            'email' => 'service@example.com',
        ]);
   }


}