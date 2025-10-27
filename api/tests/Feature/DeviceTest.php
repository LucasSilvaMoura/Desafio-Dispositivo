<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;
use App\Models\User;

class DeviceTest extends TestCase
{
    use RefreshDatabase;

    protected $user;

    protected function setUp(): void
    {
        parent::setUp();

        // Criar usuário com Model
        $this->user = User::create([
            'name' => 'Test User',
            'email' => 'test@example.com',
            'password' => Hash::make('password123'),
        ]);
    }

    protected function actingAsUser()
    {
        return $this->actingAs($this->user);
    }

    /** @test */
    public function authenticated_user_can_create_device()
    {
        $response = $this->actingAsUser()->postJson('/api/devices', [
            'name' => 'iPhone 13',
            'location' => 'Office',
            'purchase_date' => '2024-01-15',
            'in_use' => false
        ]);

        $response->assertStatus(201);
        $response->assertJsonStructure(['id', 'name', 'location', 'purchase_date', 'in_use']);

        $this->assertDatabaseHas('devices', [
            'name' => 'iPhone 13',
            'location' => 'Office',
            'user_id' => $this->user->id
        ]);
    }

    /** @test */
    public function device_creation_requires_authentication()
    {
        $response = $this->postJson('/api/devices', [
            'name' => 'iPhone 13',
            'location' => 'Office',
            'purchase_date' => '2024-01-15'
        ]);

        $response->assertStatus(401);
    }

    /** @test */
    public function device_creation_validates_required_fields()
    {
        $response = $this->actingAsUser()->postJson('/api/devices', [
            'name' => '',
            'location' => '',
            'purchase_date' => ''
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['name', 'location', 'purchase_date']);
    }

    /** @test */
    public function device_purchase_date_cannot_be_future()
    {
        $response = $this->actingAsUser()->postJson('/api/devices', [
            'name' => 'iPhone 13',
            'location' => 'Office',
            'purchase_date' => now()->addDays(10)->format('Y-m-d')
        ]);

        $response->assertStatus(422);
        $response->assertJsonValidationErrors(['purchase_date']);
    }

    /** @test */
    public function authenticated_user_can_list_own_devices()
    {
        DB::table('devices')->insert([
            [
                'name' => 'iPhone 13',
                'location' => 'Office',
                'purchase_date' => '2024-01-15',
                'in_use' => false,
                'user_id' => $this->user->id,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Samsung S21',
                'location' => 'Home',
                'purchase_date' => '2024-02-20',
                'in_use' => true,
                'user_id' => $this->user->id,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        $otherUserId = DB::table('users')->insertGetId([
            'name' => 'Other User',
            'email' => 'other@example.com',
            'password' => Hash::make('password123'),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('devices')->insert([
            'name' => 'Xiaomi 12',
            'location' => 'Store',
            'purchase_date' => '2024-03-10',
            'in_use' => false,
            'user_id' => $otherUserId,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->actingAsUser()->getJson('/api/devices');

        $response->assertStatus(200);
        $this->assertEquals(2, $response->json('total'));
    }

    /** @test */
    public function authenticated_user_can_update_own_device()
    {
        $deviceId = DB::table('devices')->insertGetId([
            'name' => 'iPhone 13',
            'location' => 'Office',
            'purchase_date' => '2024-01-15',
            'in_use' => false,
            'user_id' => $this->user->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->actingAsUser()->putJson("/api/devices/{$deviceId}", [
            'name' => 'iPhone 13 Pro',
            'location' => 'Home',
            'purchase_date' => '2024-01-20',
            'in_use' => true
        ]);

        $response->assertStatus(200);

        $this->assertDatabaseHas('devices', [
            'id' => $deviceId,
            'name' => 'iPhone 13 Pro',
            'location' => 'Home',
            'in_use' => true
        ]);
    }

    /** @test */
    public function user_cannot_update_other_users_device()
    {
        $otherUserId = DB::table('users')->insertGetId([
            'name' => 'Other User',
            'email' => 'other@example.com',
            'password' => Hash::make('password123'),
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $deviceId = DB::table('devices')->insertGetId([
            'name' => 'Xiaomi 12',
            'location' => 'Store',
            'purchase_date' => '2024-03-10',
            'in_use' => false,
            'user_id' => $otherUserId,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->actingAsUser()->putJson("/api/devices/{$deviceId}", [
            'name' => 'Hacked Device'
        ]);

        $response->assertStatus(404);
    }

    /** @test */
    public function authenticated_user_can_soft_delete_own_device()
    {
        $deviceId = DB::table('devices')->insertGetId([
            'name' => 'iPhone 13',
            'location' => 'Office',
            'purchase_date' => '2024-01-15',
            'in_use' => false,
            'user_id' => $this->user->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->actingAsUser()->deleteJson("/api/devices/{$deviceId}");

        $response->assertStatus(204);

        $device = DB::table('devices')->where('id', $deviceId)->first();
        $this->assertNotNull($device->deleted_at);
    }

    /** @test */
    public function authenticated_user_can_toggle_device_use()
    {
        $deviceId = DB::table('devices')->insertGetId([
            'name' => 'iPhone 13',
            'location' => 'Office',
            'purchase_date' => '2024-01-15',
            'in_use' => false,
            'user_id' => $this->user->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        $response = $this->actingAsUser()->patchJson("/api/devices/{$deviceId}/use");
        $response->assertStatus(200);
        $this->assertTrue($response->json('in_use'));

        $response = $this->actingAsUser()->patchJson("/api/devices/{$deviceId}/use");
        $response->assertStatus(200);
        $this->assertFalse($response->json('in_use'));
    }

    /** @test */
    public function can_filter_devices_by_location()
    {
        DB::table('devices')->insert([
            [
                'name' => 'iPhone 13',
                'location' => 'Office',
                'purchase_date' => '2024-01-15',
                'in_use' => false,
                'user_id' => $this->user->id,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Samsung S21',
                'location' => 'Home',
                'purchase_date' => '2024-02-20',
                'in_use' => true,
                'user_id' => $this->user->id,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        $response = $this->actingAsUser()->getJson('/api/devices?location=Office');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('total'));
    }

    /** @test */
    public function can_filter_devices_by_in_use_status()
    {
        DB::table('devices')->insert([
            [
                'name' => 'iPhone 13',
                'location' => 'Office',
                'purchase_date' => '2024-01-15',
                'in_use' => false,
                'user_id' => $this->user->id,
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'name' => 'Samsung S21',
                'location' => 'Home',
                'purchase_date' => '2024-02-20',
                'in_use' => true,
                'user_id' => $this->user->id,
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);

        $response = $this->actingAsUser()->getJson('/api/devices?in_use=true');
        $response->assertStatus(200);
        $this->assertEquals(1, $response->json('total'));
    }

    /** @test */
    public function soft_deleted_devices_are_not_listed()
    {
        $deviceId = DB::table('devices')->insertGetId([
            'name' => 'iPhone 13',
            'location' => 'Office',
            'purchase_date' => '2024-01-15',
            'in_use' => false,
            'user_id' => $this->user->id,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        DB::table('devices')->where('id', $deviceId)->update(['deleted_at' => now()]);

        $response = $this->actingAsUser()->getJson('/api/devices');
        $response->assertStatus(200);
        $this->assertEquals(0, $response->json('total'));
    }
}