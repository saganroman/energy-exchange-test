<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Company;

class CompanyVersionTest extends TestCase
{
    use RefreshDatabase; // ⚡ очищає базу після кожного тесту

    public function test_company_creation_creates_version()
    {
        $response = $this->postJson('/api/company', [
            'name' => 'ТОВ Українська енергетична біржа',
            'edrpou' => '37027819',
            'address' => '01001, м. Київ',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'created',
                'version' => 1,
            ]);

        $this->assertDatabaseHas('companies', [
            'edrpou' => '37027819',
            'name' => 'ТОВ Українська енергетична біржа',
        ]);

        $this->assertDatabaseHas('model_versions', [
            'version' => 1,
            'versionable_type' => \App\Models\Company::class
        ]);
    }

    public function test_company_update_creates_new_version()
    {
        $company = Company::create([
            'name' => 'ТОВ Українська енергетична біржа',
            'edrpou' => '37027819',
            'address' => '01001, м. Київ',
        ]);

        $response = $this->postJson('/api/company', [
            'name' => 'ТОВ Українська енергетична біржа',
            'edrpou' => '37027819',
            'address' => '01001, м. Київ, 2 поверх',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'updated',
                'version' => 2,
            ]);

        $this->assertDatabaseHas('model_versions', [
            'version' => 2,
            'versionable_id' => $company->id,
        ]);
    }

    public function test_duplicate_company_does_not_create_version()
    {
        $company = Company::create([
            'name' => 'ТОВ Українська енергетична біржа',
            'edrpou' => '37027819',
            'address' => '01001, м. Київ',
        ]);

        $response = $this->postJson('/api/company', [
            'name' => 'ТОВ Українська енергетична біржа',
            'edrpou' => '37027819',
            'address' => '01001, м. Київ',
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'status' => 'duplicate',
                'version' => 1,
            ]);

        $this->assertCount(1, $company->versions);
    }

    public function test_get_company_versions()
    {
        $company = Company::create([
            'name' => 'ТОВ Українська енергетична біржа',
            'edrpou' => '37027819',
            'address' => '01001, м. Київ',
        ]);

        $response = $this->getJson("/api/company/{$company->edrpou}/versions");

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['version','name','edrpou','address','created_at']
                ]
            ]);
    }

    public function test_validation_fails_without_required_fields()
    {
        $response = $this->postJson('/api/company', [
            'name' => '',
            'edrpou' => '',
            'address' => '',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors(['name','edrpou','address']);
    }
}
