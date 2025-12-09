<?php

namespace Tests\Feature;

use Tests\TestCase;
use App\Models\User;
use App\Models\Patient;
use Illuminate\Foundation\Testing\RefreshDatabase;

class PatientApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_patients(): void
    {
        $response = $this->getJson('/api/v1/patients');
        
        $response->assertStatus(401);
    }

    public function test_doctor_can_create_patient(): void
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $token = $doctor->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/patients', [
                'name' => 'John Doe',
                'dob' => '1985-06-15',
                'gender' => 'male',
            ]);

        $response->assertStatus(201)
                 ->assertJsonFragment(['name' => 'John Doe']);

        $this->assertDatabaseHas('patients', [
            'name' => 'John Doe',
            'primary_doctor_id' => $doctor->id,
        ]);
    }

    public function test_doctor_cannot_view_other_doctors_patients(): void
    {
        $doctor1 = User::factory()->create(['role' => 'doctor']);
        $doctor2 = User::factory()->create(['role' => 'doctor']);
        
        $patient = Patient::factory()->create([
            'primary_doctor_id' => $doctor1->id,
        ]);

        $token = $doctor2->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/v1/patients/{$patient->id}");

        $response->assertStatus(403);
    }

    public function test_admin_can_view_any_patient(): void
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $admin = User::factory()->create(['role' => 'admin']);
        
        $patient = Patient::factory()->create([
            'primary_doctor_id' => $doctor->id,
        ]);

        $token = $admin->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->getJson("/api/v1/patients/{$patient->id}");

        $response->assertStatus(200)
                 ->assertJsonFragment(['id' => $patient->id]);
    }

    public function test_validation_prevents_invalid_patient_data(): void
    {
        $doctor = User::factory()->create(['role' => 'doctor']);
        $token = $doctor->createToken('test')->plainTextToken;

        $response = $this->withHeader('Authorization', "Bearer {$token}")
            ->postJson('/api/v1/patients', [
                'name' => '',
                'dob' => '2030-01-01',
            ]);

        $response->assertStatus(422)
                 ->assertJsonValidationErrors(['name', 'dob']);
    }
}