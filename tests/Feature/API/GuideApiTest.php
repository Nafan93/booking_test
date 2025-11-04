<?php

namespace Tests\Feature\API;

use Tests\TestCase;
use App\Models\Guide;
use Illuminate\Foundation\Testing\RefreshDatabase;

class GuideApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_it_returns_only_active_guides(): void
    {
        $this->createGuides();

        $response = $this->getJson('/api/guides');

        $response->assertStatus(200)
            ->assertJsonCount(2)
            ->assertJsonFragment(['name' => 'Guide 1'])
            ->assertJsonFragment(['name' => 'Guide 2']);

        $response->assertJsonStructure([['id', 'name', 'experience_years', 'is_active']]);
    }

    public function test_it_applies_min_experience_filter(): void
    {
        $this->createGuides();

        $response = $this->getJson('/api/guides?min_experience=3');

        $response->assertStatus(200)
            ->assertJsonCount(1)
            ->assertJsonFragment(['name' => 'Guide 2']);

        $response->assertJsonStructure([['id', 'name', 'experience_years', 'is_active']]);
    }

    private function createGuides(): void
    {
        Guide::factory()->count(3)->sequence(
            ['name' => 'Guide 1', 'is_active' => true,  'experience_years' => 2],
            ['name' => 'Guide 2', 'is_active' => true,  'experience_years' => 5],
            ['name' => 'Inactive Guide', 'is_active' => false, 'experience_years' => 10],
        )->create();
    }
}
