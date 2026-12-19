<?php

namespace Tests\Feature;

use App\Models\Service;
use App\Models\Vehicle;
use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class GarageTest extends TestCase
{
    use RefreshDatabase;

    private function vehicleData(): array
    {
        return [
            'call_sign' => 'GVC-9', 'name' => 'MAN TGM', 'registration' => 'MB GG-900',
            'year' => 2020, 'status' => 'ready',
        ];
    }

    private function serviceData(Vehicle $vehicle): array
    {
        return [
            'vehicle_id' => $vehicle->id, 'title' => 'Pregled črpalke',
            'serviced_at' => today()->toDateString(), 'cost' => '39.90',
        ];
    }

    public function test_empty_database_has_a_useful_starting_page(): void
    {
        $this->get('/')->assertOk()->assertSee('Dodaj prvo vozilo');
        $this->get('/servisi/create')->assertOk()->assertSee('Za prvi servis potrebuješ vozilo.');
    }

    public function test_seeders_can_be_run_twice_and_build_the_relationship(): void
    {
        $this->seed();
        $this->seed();

        $this->assertDatabaseCount('vehicles', 4);
        $this->assertDatabaseCount('services', 7);
        $vehicle = Vehicle::where('call_sign', 'GVC-1')->firstOrFail();
        $this->assertCount(3, $vehicle->services);
        $this->assertTrue($vehicle->services->first()->vehicle->is($vehicle));
        $this->get('/')->assertOk()->assertSee('2.358,40 €');
    }

    public function test_vehicle_crud_and_route_model_binding(): void
    {
        $this->get('/vozila/create')->assertOk();
        $data = $this->vehicleData();
        $this->post('/vozila', $data)->assertRedirect();
        $vehicle = Vehicle::sole();
        $url = '/vozila/'.$vehicle->id;

        $this->get('/vozila')->assertOk()->assertSee('GVC-9');
        $this->get($url)->assertOk()->assertSee('MB GG-900');
        $this->get($url.'/edit')->assertOk()->assertSee('MAN TGM');

        $data['name'] = 'MAN TGM 18';
        $this->put($url, $data)->assertRedirect($url)->assertSessionHasNoErrors();
        $this->assertDatabaseHas('vehicles', $data);
        $this->delete($url)->assertRedirect('/vozila');
        $this->assertDatabaseCount('vehicles', 0);
        $this->get($url)->assertNotFound();
    }

    public function test_service_accepts_a_decimal_comma_and_can_be_reassigned(): void
    {
        $this->seed();
        $vehicles = Vehicle::orderBy('id')->get();
        $data = $this->serviceData($vehicles[0]);
        $data['cost'] = '39,90';
        $this->get('/servisi/create')->assertOk();
        $this->post('/servisi', $data)->assertRedirect()->assertSessionHasNoErrors();
        $service = Service::where('title', $data['title'])->sole();
        $this->assertSame('39.90', $service->cost);
        $url = '/servisi/'.$service->id;

        $this->get($url)->assertOk()->assertSee('39,90 €');
        $this->get($url.'/edit')->assertOk()->assertSee('Pregled črpalke');
        $data['cost'] = '0';
        $data['vehicle_id'] = $vehicles[1]->id;
        $this->put($url, $data)->assertRedirect($url)->assertSessionHasNoErrors();
        $this->assertTrue($service->fresh()->vehicle->is($vehicles[1]));
        $this->get($url)->assertOk()->assertSee('0,00 €');
        $this->delete($url)->assertRedirect('/servisi');
        $this->assertModelMissing($service);
        $this->assertDatabaseCount('vehicles', 4);
    }

    public function test_invalid_vehicle_and_duplicate_identifiers_are_rejected(): void
    {
        Vehicle::create($this->vehicleData());
        $this->post('/vozila', [
            'call_sign' => 'gvc-9', 'registration' => 'mb gg-900',
            'year' => today()->year + 1, 'status' => 'unknown', 'name' => ' ',
        ])->assertSessionHasErrors(['call_sign', 'registration', 'year', 'status', 'name']);
        $this->assertDatabaseCount('vehicles', 1);
    }

    public function test_edit_cannot_reuse_another_vehicles_registration(): void
    {
        $this->seed();
        $first = Vehicle::where('call_sign', 'GVC-1')->firstOrFail();
        $data = $this->vehicleData();
        $data['registration'] = 'MB GG-102';
        $this->patch('/vozila/'.$first->id, $data)->assertSessionHasErrors('registration');
        $this->assertSame('MB GG-101', $first->fresh()->registration);
    }

    public function test_service_requires_a_real_vehicle_past_or_present_date_and_valid_cost(): void
    {
        $this->post('/servisi', [
            'vehicle_id' => 999, 'serviced_at' => today()->addDay()->toDateString(),
            'cost' => '-1.25', 'title' => '',
        ])->assertSessionHasErrors(['vehicle_id', 'serviced_at', 'cost', 'title']);

        $data = $this->serviceData(Vehicle::create($this->vehicleData()));
        foreach (['1.234', 'abc', '100000000', '1e5'] as $invalid) {
            $data['cost'] = $invalid;
            $this->post('/servisi', $data)->assertSessionHasErrors('cost');
        }
        $this->assertDatabaseCount('services', 0);
    }

    public function test_deletion_is_blocked_by_the_controller_when_services_exist(): void
    {
        $vehicle = Vehicle::create($this->vehicleData());
        $service = Service::create($this->serviceData($vehicle));
        $url = '/vozila/'.$vehicle->id;
        $this->delete($url)->assertRedirect($url)->assertSessionHas('error');
        $this->assertModelExists($vehicle);
        $this->assertModelExists($service);
    }

    public function test_foreign_key_protects_history_even_without_the_controller(): void
    {
        $vehicle = Vehicle::create($this->vehicleData());
        Service::create($this->serviceData($vehicle));
        $this->expectException(QueryException::class);
        $vehicle->delete();
    }

    public function test_search_filter_and_individual_history_do_not_mix_vehicles(): void
    {
        $this->seed();
        $this->get('/vozila?q=Kodiaq')->assertOk()->assertSee('PV-1')->assertDontSee('GVM-1');
        $id = Vehicle::where('call_sign', 'GVM-1')->value('id');
        foreach (['/servisi?vehicle_id='.$id, '/vozila/'.$id] as $path) {
            $this->get($path)->assertOk()->assertSee('Menjava olja in filtrov')->assertDontSee('Diagnostika zavor');
        }
        $this->get('/vozila/'.$id)->assertSee('511,40 €');
    }

    public function test_notes_are_escaped_and_unlisted_fields_are_ignored(): void
    {
        $data = $this->serviceData(Vehicle::create($this->vehicleData()));
        $data['notes'] = '<b>Preizkus</b>';
        $data['id'] = 999;
        $this->post('/servisi', $data)->assertRedirect();
        $service = Service::sole();
        $this->assertNotSame(999, $service->id);
        $this->get('/servisi/'.$service->id)->assertSee('&lt;b&gt;Preizkus&lt;/b&gt;', false);
    }

    public function test_studentsail_proxy_preserves_https_in_links_and_form_actions(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '10.10.0.1'])
            ->withHeader('X-Forwarded-Proto', 'https')
            ->get('http://ispit.test.rwa.sum.ba/vozila/create')
            ->assertOk()
            ->assertSee('action="https://ispit.test.rwa.sum.ba/vozila"', false)
            ->assertSee('href="https://ispit.test.rwa.sum.ba/app.css"', false);
    }

    public function test_other_hosts_cannot_override_the_scheme_with_a_forwarded_header(): void
    {
        $this->withServerVariables(['REMOTE_ADDR' => '192.0.2.10'])
            ->withHeader('X-Forwarded-Proto', 'https')
            ->get('http://localhost/vozila/create')
            ->assertOk()
            ->assertSee('action="http://localhost/vozila"', false);
    }
}
