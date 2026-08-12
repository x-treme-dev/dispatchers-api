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

class TicketsCreateTest extends TestCase
{
    use RefreshDatabase, WithFaker;

    public function test_authenticated_super_user_can_create_ticket(){

         // Запускаем сидер для филиалов
        $this->seed(FilialsTableSeeder::class);
        
       
       $filial = Filial::find(9);

        // Создаем пользователя
        $user = User::create([
            'name' => 'Super Admin',
            'email' => 'super@admin.com',
            'password' => Hash::make('password123'),
            'role' => 'super_admin',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход и получаем токен
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'super@admin.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('access_token');
     
        $ticketData = [
            'filial_id' => $filial->id,
            'date' => date('Y-m-d'),
            'time' => date('H:i'),
            'service' => 'Водопровод',
            'type' => 'раскопки',
            'description' => 'Утечка',
            'radio' =>  1,
            'phone' => '+998901234567',
            'district' => 'Центральный',
            'city' => 'Симферополь',
            'street' => 'Улица Пушкина',
            'building' => '15',
            'addressmap' => '41.3123, 69.2789',
            'notes' => 'Срочно!',
            'cityarea' => 'Центр',
        ];

        // Создаем тикет
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->postJson('/api/v1/tickets', $ticketData);

        // Проверяем успешное создание
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filial',
                    'date',
                    'time',
                    'service',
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

        // Получаем ID созданного тикета из ответа
        $ticketId = $response->json('data.id');

        // Проверяем, что тикет создан в БД по ID и description
        $this->assertDatabaseHas('tickets', [
            'id' => $ticketId,
            'filial_id' => $filial->id
        ]);

        // Проверяем остальные поля
        $ticket = Ticket::find($ticketId);
        $this->assertEquals($filial->id, $ticket->filial_id);
        $this->assertEquals('Утечка', $ticket->description);
        $this->assertEquals('Водопровод', $ticket->service);
        $this->assertEquals('раскопки', $ticket->type);
        $this->assertEquals(1, $ticket->radio);
        $this->assertEquals('+998901234567', $ticket->phone);
        $this->assertEquals('Центральный', $ticket->district);
        $this->assertEquals('Симферополь', $ticket->city);
        $this->assertEquals('Улица Пушкина', $ticket->street);
        $this->assertEquals('15', $ticket->building);
        $this->assertEquals('41.3123, 69.2789', $ticket->addressmap);
        $this->assertEquals('Срочно!', $ticket->notes);
        $this->assertEquals('Центр', $ticket->cityarea);
            
    }

    public function test_authenticated_service_can_create_ticket(){

         // Запускаем сидер для филиалов
        $this->seed(FilialsTableSeeder::class);
        
       
       $filial = Filial::find(9);

        // Создаем пользователя
        $user = User::create([
            'name' => 'Service',
            'email' => 'service@example.com',
            'password' => Hash::make('password123'),
            'role' => 'service',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход и получаем токен
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'service@example.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('access_token');
     
        $ticketData = [
            'filial_id' => $filial->id,
            'date' => date('Y-m-d'),
            'time' => date('H:i'),
            'service' => 'Водопровод',
            'type' => 'раскопки',
            'description' => 'Утечка',
            'radio' =>  1,
            'phone' => '+998901234567',
            'district' => 'Центральный',
            'city' => 'Симферополь',
            'street' => 'Улица Пушкина',
            'building' => '15',
            'addressmap' => '41.3123, 69.2789',
            'notes' => 'Срочно!',
            'cityarea' => 'Центр',
        ];

        // Создаем тикет
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->postJson('/api/v1/tickets', $ticketData);

        // Проверяем успешное создание
        $response->assertStatus(201)
            ->assertJsonStructure([
                'data' => [
                    'id',
                    'filial',
                    'date',
                    'time',
                    'service',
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

        // Получаем ID созданного тикета из ответа
        $ticketId = $response->json('data.id');

        // Проверяем, что тикет создан в БД по ID и description
        $this->assertDatabaseHas('tickets', [
            'id' => $ticketId,
            'filial_id' => $filial->id
        ]);

        // Проверяем остальные поля
        $ticket = Ticket::find($ticketId);
        $this->assertEquals($filial->id, $ticket->filial_id);
        $this->assertEquals('Утечка', $ticket->description);
        $this->assertEquals('Водопровод', $ticket->service);
        $this->assertEquals('раскопки', $ticket->type);
        $this->assertEquals(1, $ticket->radio);
        $this->assertEquals('+998901234567', $ticket->phone);
        $this->assertEquals('Центральный', $ticket->district);
        $this->assertEquals('Симферополь', $ticket->city);
        $this->assertEquals('Улица Пушкина', $ticket->street);
        $this->assertEquals('15', $ticket->building);
        $this->assertEquals('41.3123, 69.2789', $ticket->addressmap);
        $this->assertEquals('Срочно!', $ticket->notes);
        $this->assertEquals('Центр', $ticket->cityarea);
            
    }


    public function test_authenticated_statist_user_cannot_create_ticket()
    {
        // Запускаем сидер для филиалов
        $this->seed(FilialsTableSeeder::class);
        
        // Получаем филиал
        $filial = Filial::find(9);
        
        if (!$filial) {
            $filial = Filial::first();
        }

        if (!$filial) {
            $this->markTestSkipped('Филиалы не найдены. Проверьте сидер FilialsTableSeeder.');
        }

        // Создаем пользователя с ролью statist
        $user = User::create([
            'name' => 'Statist User',
            'email' => 'statist@test.com',
            'password' => Hash::make('password123'),
            'role' => 'statist',
            'email_verified_at' => now(),
        ]);

        // Выполняем вход и получаем токен
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'statist@test.com',
            'password' => 'password123',
        ]);

        $loginResponse->assertStatus(200);
        $token = $loginResponse->json('access_token');

        // Данные для создания тикета
        $ticketData = [
            'filial_id' => $filial->id,
            'date' => date('Y-m-d'),
            'time' => date('H:i'),
            'service' => 'Водопровод',
            'type' => 'раскопки',
            'description' => 'Утечка',
            'radio' => 1,
            'phone' => '+998901234567',
            'district' => 'Центральный',
            'city' => 'Симферополь',
            'street' => 'Улица Пушкина',
            'building' => '15',
            'addressmap' => '41.3123, 69.2789',
            'notes' => 'Срочно!',
            'cityarea' => 'Центр',
        ];

        // Пытаемся создать тикет
        $response = $this->withHeaders([
            'Authorization' => 'Bearer ' . $token,
            'Accept' => 'application/json',
        ])->postJson('/api/v1/tickets', $ticketData);

        // Проверяем, что доступ запрещен
        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Access denied. Required roles: super_admin, admin, dispatcher, service'  
            ]);

        // Проверяем, что тикет не создан в БД
        $this->assertDatabaseMissing('tickets', [
            'description' => 'Утечка',
            'filial_id' => $filial->id,
        ]);
    }

}