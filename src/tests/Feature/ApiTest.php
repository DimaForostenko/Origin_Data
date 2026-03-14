<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;
use Laravel\Sanctum\Sanctum;
class ApiTest extends TestCase
{
    use RefreshDatabase;
    /**
     * A basic feature test example.
     */
public function test_authenticated_user_can_create_company()
{

    $user = \App\Models\User::factory()->create();

    Sanctum::actingAs($user);

    $response = $this->postJson('/api/companies', [
        'name' => 'Test Company',
        'email' => 'company@test.com'
    ]);

    $response->assertStatus(201);
}

public function test_can_get_companies()
{

    \App\Models\Company::factory()->count(3)->create();

    $response = $this->getJson('/api/companies');

    $response->assertStatus(200);
}
public function test_authenticated_user_can_update_company()
{
   
    $user = \App\Models\User::factory()->create();
    $company = \App\Models\Company::factory()->create([
        'name' => 'Old Name'
    ]);

    
    Sanctum::actingAs($user);

    
    $response = $this->putJson("/api/companies/{$company->id}", [
        'name' => 'Updated Name',
        'email' => 'updated@test.com'
    ]);

    
    $response->assertStatus(200);
    $this->assertDatabaseHas('companies', [
        'id' => $company->id,
        'name' => 'Updated Name'
    ]);
}
};

#public function test_user_can_delete_company()
#{
#
#    $user = \App\Models\User::factory()->create();
#
#    Sanctum::actingAs($user);
#
#    $company = \App\Models\Company::factory()->create();
#
#    $response = $this->deleteJson("/api/companies/{$company->id}");
#
#    $response->assertStatus(204);
#}


