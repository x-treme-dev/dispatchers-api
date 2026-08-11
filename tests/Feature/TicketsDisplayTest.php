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


class TicketsDisplayTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
        public function test_authenticated_super_admin_can_view_tickets()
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
            Ticket::factory()->count(3)->create([
                'filial_id' => $filial->id,
            ]);


            // 4. Вход и получение токена
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'super@admin.com',
                'password' => 'password123',
            ]);

            $token = $loginResponse->json('access_token');

            // 5. Запрос к тикетам
            $response = $this->withToken($token)->getJson('/api/v1/tickets');

            // 6. Проверяем ответ
            $response->assertStatus(200)
                ->assertJsonStructure([
                    'data' => [
                        '*' => [
                            'id',
                            'filial',
                            'date',
                            'time',
                            'type',
                            'description',
                            'radio',
                            'phone',
                            'district',
                            'city',
                            'street',
                            'building',
                            'addressmap',
                            'notes',
                            'cityarea',
                            'image',
                            'createdAt',
                            'updatedAt',
                        ]
                    ]
                ])
                ->assertJsonCount(3, 'data');
        }

        
         public function test_unauthenticated_user_cannot_view_tickets()
        {
            // Запускаем сидер для филиалов
            $this->seed(FilialsTableSeeder::class);
                
                // Получаем филиал
            $filial = Filial::find(9);
            // 2. Создаем несколько тикетов
            Ticket::factory()->count(3)->create([
                'filial_id' => $filial->id,
            ]);

            // 3. Запрос к тикетам БЕЗ токена (неаутентифицированный пользователь)
            $response = $this->getJson('/api/v1/tickets');

            // 4. Проверяем, что доступ запрещен (401 Unauthorized)
            $response->assertStatus(401)
            ->assertJsonStructure(['message'])
            ->assertJsonPath('message', function ($value) {
                return str_contains($value, 'Unauthenticated');
            });

            // 5. Проверяем, что тикеты НЕ были возвращены
            $this->assertDatabaseCount('tickets', 3);
        }


         public function test_authenticated_statist_cannot_view_tickets()
        {

           // Запускаем сидер для филиалов
            $this->seed(FilialsTableSeeder::class);
            
            // Получаем филиал
            $filial = Filial::find(9);
            
            // 1. Создаем пользователя
            $user = User::create([
                'name' => 'Statist',
                'email' => 'statis@example.com',
                'password' => Hash::make('password123'),
                'role' => 'statist',
                 'filial_id' => $filial->id,
                'email_verified_at' => now(),
            ]);
            
            // 3. Создаем 3 тикета с привязкой к филиалу
            Ticket::factory()->count(3)->create([
                'filial_id' => $filial->id,
            ]);


            // 4. Вход и получение токена
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'statis@example.com',
                'password' => 'password123',
            ]);

            $token = $loginResponse->json('access_token');

            // 5. Запрос к тикетам (должен быть запрещен для statist)
            $response = $this->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ])->getJson('/api/v1/tickets');

            // 6. Проверяем, что доступ запрещен (403)
            $response->assertStatus(403)
                ->assertJson([
                    'message' => 'Access denied. Required roles: super_admin, admin, dispatcher, service'
                ]);

            // 7. Проверяем, что тикеты не были возвращены
            $this->assertDatabaseCount('tickets', 3);
        }


      public function test_authenticated_super_admin_can_view_one_ticket()
        {
              // 1. Запускаем сидер для филиалов
        $this->seed(FilialsTableSeeder::class);
        
        // 2. Получаем филиал
        $filial = Filial::find(9);
         
        // 3. Создаем пользователя super_admin
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // 4. Создаем 1 тикет
        $ticket = Ticket::factory()->create([
            'filial_id' => $filial->id,
        ]);

        // 5. Вход и получение токена
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'super@admin.com',
            'password' => 'password123',
        ]);

        $token = $loginResponse->json('access_token');

        // 6. Запрос к конкретному тикету по ID
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->getJson('/api/v1/tickets/' . $ticket->id);

        // 7. Проверяем ответ
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filial',
                    'date',
                    'time',
                    'type',
                    'description',
                    'radio',
                    'phone',
                    'district',
                    'city',
                    'street',
                    'building',
                    'addressmap',
                    'notes',
                    'cityarea',
                    'image',
                    'createdAt',
                    'updatedAt',
                ]
            ]);
        }

        public function test_authenticated_dispatcher_can_view_one_ticket()
        {
              // 1. Запускаем сидер для филиалов
        $this->seed(FilialsTableSeeder::class);
        
        // 2. Получаем филиал
        $filial = Filial::find(9);
         
        // 3. Создаем пользователя super_admin
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
            'email_verified_at' => now(),
            'filial_id' => $filial->id
        ]);

        // 4. Создаем 1 тикет
        $ticket = Ticket::factory()->create([
            'filial_id' => $filial->id,
        ]);

        // 5. Вход и получение токена
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'admin@example.com',
            'password' => 'password123',
        ]);

        $token = $loginResponse->json('access_token');

        // 6. Запрос к конкретному тикету по ID
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->getJson('/api/v1/tickets/' . $ticket->id);

        // 7. Проверяем ответ
        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filial',
                    'date',
                    'time',
                    'type',
                    'description',
                    'radio',
                    'phone',
                    'district',
                    'city',
                    'street',
                    'building',
                    'addressmap',
                    'notes',
                    'cityarea',
                    'image',
                    'createdAt',
                    'updatedAt',
                ]
            ]);
        }

          public function test_authenticated_statist_cannot_view_one_ticket()
        {

           // Запускаем сидер для филиалов
            $this->seed(FilialsTableSeeder::class);
            
            //1. Получаем филиал
            $filial = Filial::find(9);
            
            // 2. Создаем пользователя
            $user = User::create([
                'name' => 'Statist',
                'email' => 'statis@example.com',
                'password' => Hash::make('password123'),
                'role' => 'statist',
                 'filial_id' => $filial->id,
                'email_verified_at' => now(),
            ]);
            
            // 3. Создаем 1 тикет
            $ticket = Ticket::factory()->create([
                'filial_id' => $filial->id,
            ]);


            // 4. Вход и получение токена
            $loginResponse = $this->postJson('/api/login', [
                'email' => 'statis@example.com',
                'password' => 'password123',
            ]);

            $token = $loginResponse->json('access_token');

            // 5. Запрос к тикетам (запрещен для statist)
            $response = $this->withHeaders([
                'Authorization' => 'Bearer ' . $token,
                'Accept' => 'application/json',
            ])->getJson('/api/v1/tickets/' . $ticket->id);

            // 6. Проверяем, что доступ запрещен (403)
            $response->assertStatus(403)
                ->assertJson([
                    'message' => 'Access denied. Required roles: super_admin, admin, dispatcher, service'
                ]);

            // 7. Проверяем, что тикеты не были возвращены
            $this->assertDatabaseCount('tickets', 1);
        }

}