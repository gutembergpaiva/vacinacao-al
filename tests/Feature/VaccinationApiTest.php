<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class VaccinationApiTest extends TestCase
{
    use RefreshDatabase;

    private const MACEIO = 1;

    public function test_initial_catalog_lists_all_cities_and_filters_points(): void
    {
        $this->seed();

        $this->get('/cities')
            ->assertOk()
            ->assertHeader('Content-Type', 'application/json')
            ->assertJsonCount(3);

        $this->getJson('/cities/'.self::MACEIO)
            ->assertOk()
            ->assertJsonPath('name', 'Maceió');

        $this->getJson('/vaccination-points/'.self::MACEIO)
            ->assertOk()
            ->assertJsonCount(4)
            ->assertJsonFragment(['name' => 'UBS José Tenório'])
            ->assertJsonMissing(['name' => 'UBS Pau D\'Arco']);

        $cityId = $this->postJson('/cities', ['name' => 'Cidade sem pontos'])->assertCreated()->json('id');
        $this->getJson('/vaccination-points/'.$cityId)->assertOk()->assertExactJson([]);

        $this->assertDatabaseCount('vaccination_points', 7);
        $this->assertDatabaseMissing('vaccination_points', ['phone' => null]);
        $this->assertDatabaseMissing('vaccination_points', ['address' => null]);
    }

    public function test_unknown_city_returns_json_not_found(): void
    {
        $this->get('/cities/999')->assertNotFound()->assertJsonStructure(['message']);
        $this->get('/vaccination-points/999')->assertNotFound()->assertJsonStructure(['message']);
    }

    public function test_created_point_remains_in_the_catalog_after_reseeding(): void
    {
        $this->seed();

        $point = ['name' => 'Ponto de teste', 'address' => 'Rua de Teste, 10', 'phone' => '(82) 3312-5533', 'city_id' => self::MACEIO];
        $this->postJson('/vaccination-points', $point)->assertCreated()->assertJsonFragment($point);

        $this->seed();

        $this->getJson('/vaccination-points/'.self::MACEIO)
            ->assertOk()
            ->assertJsonCount(5)
            ->assertJsonFragment($point);
    }

    public function test_invalid_creation_returns_validation_errors(): void
    {
        $this->postJson('/vaccination-points', ['city_id' => 999])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'address', 'phone', 'city_id']);

        $this->assertDatabaseCount('vaccination_points', 0);
    }

    public function test_city_crud_respects_linked_points(): void
    {
        $this->seed();
        $cityId = $this->postJson('/cities', ['name' => 'Cidade de teste'])
            ->assertCreated()
            ->assertJsonPath('state', 'AL')
            ->assertJsonPath('name', 'Cidade de teste')
            ->json('id');
        $this->assertIsInt($cityId);
        $this->assertNotSame(self::MACEIO, $cityId);
        $this->getJson('/cities/'.self::MACEIO)->assertOk()->assertJsonPath('name', 'Maceió');
        $this->postJson('/cities', [])->assertUnprocessable()->assertJsonValidationErrors('name');

        $this->patchJson("/cities/{$cityId}", ['name' => 'Maceió atualizada'])
            ->assertOk()
            ->assertJsonPath('name', 'Maceió atualizada');

        $point = $this->postJson('/vaccination-points', [
            'city_id' => $cityId, 'name' => 'Ponto de teste', 'address' => 'Rua de teste', 'phone' => '(82) 3312-5533',
        ])->assertCreated()->json();
        $this->deleteJson("/cities/{$cityId}")->assertConflict();
        $this->deleteJson('/vaccination-points/'.$point['id'])->assertNoContent();
        $this->deleteJson("/cities/{$cityId}")->assertNoContent();
        $this->getJson("/cities/{$cityId}")->assertNotFound();
    }

    public function test_point_vaccines_are_editable_and_persist_for_seeded_points(): void
    {
        $this->seed();
        $point = $this->getJson('/vaccination-points/'.self::MACEIO)->json('0');
        $url = '/vaccination-points/'.$point['id'];
        $this->getJson($url.'/details')->assertOk()->assertJsonPath('vaccines', []);
        $this->patchJson($url, ['name' => 'Unidade revisada', 'address' => 'Endereço revisado', 'phone' => '(82) 98888-0000', 'vaccines' => ['Influenza', 'Hepatite B']])
            ->assertOk()
            ->assertJsonPath('vaccines', ['Influenza', 'Hepatite B']);
        $this->patchJson($url, ['vaccines' => ['Influenza', 'influenza']])
            ->assertUnprocessable();

        $this->seed();

        $this->getJson($url.'/details')
            ->assertOk()
            ->assertJsonPath('name', 'Unidade revisada')
            ->assertJsonPath('address', 'Endereço revisado')
            ->assertJsonPath('phone', '(82) 98888-0000')
            ->assertJsonPath('vaccines', ['Influenza', 'Hepatite B']);
        $this->patchJson($url, ['vaccines' => []])->assertOk()->assertJsonPath('vaccines', []);
        $this->deleteJson($url)->assertNoContent();
        $this->getJson($url.'/details')->assertNotFound();
    }
}
