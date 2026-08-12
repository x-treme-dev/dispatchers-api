<?php
namespace Tests\Feature;

use App\Models\User;
use App\Models\Ticket; 
use App\Models\Filial;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;
use Database\Seeders\FilialsTableSeeder;


class UsersDisplayForAdminTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function test_authenticated_super_admin_can_view_all_users()
        {
             // Запускаем сидер для филиалов
            $this->seed(FilialsTableSeeder::class);
            
            // Получаем филиал
            $filial = Filial::find(9);
            
            
            // 1. Создаем пользователя
            $user = User::create([
                'name' => 'Super Admin',
                'email' => 'super@admin.com',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'email_verified_at' => now(),
            ]);
            
          

             // 3. Создаем 3 тикета с привязкой к филиалу
            User::factory()->count(3)->create([
                  'filial_id' => $filial->id // Явно указываем филиал
            ]);


            // 4. Вход и получение токена
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'super@admin.com',
                'password' => 'password123',
            ]);

            $token = $loginResponse->json('access_token');

            // 5. Запрос к тикетам
            $response = $this->withToken($token)->getJson('/api/v1/admin/users');

            $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'name',
                            'email',
                            'role',
                            'filial_id',
                            'created_at',
                            'updated_at',
                        ]
                    ]
                ])
                ->assertJsonCount(4, 'data');
        }


        public function test_authenticated_admin_can_view_all_users_except_super_admin_or_admin()
        {
             // Запускаем сидер для филиалов
            $this->seed(FilialsTableSeeder::class);
            
            // Получаем филиал
            $filial = Filial::find(9);
            
            
            // 1. Создаем пользователя
            $user = User::create([
                'name' => 'Admin',
                'email' => 'admin@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);
            
                // 1. Создаем супер-админа
            $superAdmin = User::create([
                'name' => 'Super Admin',
                'email' => 'super@admin.com',
                'password' => Hash::make('password123'),
                'role' => 'super_admin',
                'filial_id' => $filial->id,
                'email_verified_at' => now(),
            ]);

             // 2. Создаем admin
            $user = User::create([
                'name' => 'Other Admin',
                'email' => 'other_admin@example.com',
                'password' => Hash::make('password123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]);

            // 3. Создаем 3 обычных пользователей с привязкой к филиалу
            User::factory()->count(1)->create([
                'filial_id' => $filial->id,
                'role' => 'dispatcher'
            ]);

             User::factory()->count(1)->create([
                'filial_id' => $filial->id,
                'role' => 'service'
            ]);

             User::factory()->count(1)->create([
                'filial_id' => $filial->id,
                'role' => 'statist'
            ]);

            // 4. Вход и получение токена
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'admin@example.com',
                'password' => 'password123',
            ]);

            $token = $loginResponse->json('access_token');

            // 5. Запрос к тикетам
            $response = $this->withToken($token)->getJson('/api/v1/admin/users');

             // Admin видит всех пользователей, кроме super_admin
            // Всего: 3 (user) без super_admin и admin
            $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'name',
                            'email',
                            'role',
                            'filial_id',
                            'created_at',
                            'updated_at',
                        ]
                    ]
                ])
                ->assertJsonCount(3, 'data');

                 // Проверяем, что super_admin нет в ответе
                $emails = collect($response->json('data'))->pluck('email');
                $this->assertNotContains('super@admin.com', $emails);
                $this->assertNotContains('other_admin@example.com', $emails);
                
                // Проверяем, что все роли не super_admin
                $roles = collect($response->json('data'))->pluck('role')->unique();
                $this->assertNotContains('super_admin', $roles);
                $this->assertNotContains('admin', $roles);
                $this->assertContains('dispatcher', $roles);
                $this->assertContains('service', $roles);
                $this->assertContains('statist', $roles);
            
        }

         public function test_other_user_cannot_access_users_list()
        {
            // Запускаем сидер для филиалов
            $this->seed(FilialsTableSeeder::class);
            
            // Получаем филиал
            $filial = Filial::find(9);
            
            // Создаем обычного пользователя
            $user = User::create([
                'name' => 'Service',
                'email' => 'service@example.com',
                'password' => Hash::make('password123'),
                'role' => 'service',
                'filial_id' => $filial->id,
                'email_verified_at' => now(),
            ]);

            // Вход и получение токена
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'service@example.com',
                'password' => 'password123',
            ]);

            // Проверяем, что вход успешен
            $loginResponse->assertStatus(200);
            $token = $loginResponse->json('access_token');

            // Проверяем, что токен получен
            $this->assertNotNull($token, 'Access token should not be null');

            // Запрос к списку пользователей
            $response = $this->withToken($token)->getJson('/api/v1/admin/users');

            // Dispatcher должен получить 403
            $response->assertStatus(403);
        }

        public function test_unauthenticated_user_cannot_access_users_list()
        {
            // Попытка доступа без токена
            $response = $this->getJson('/api/v1/admin/users');

            // Должен вернуть 401 Unauthorized
            $response->assertStatus(401);
        }
          

}