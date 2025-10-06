<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Foundation\Testing\WithFaker;
use Tests\TestCase;

class RouteTest extends TestCase
{
    public function test_basic_routes(): void
    {
        $response = $this->get('/');

        $response->assertStatus(200);
    }

    function test_contact_route_exits() : void{
        $response = $this->get('/contac');

        //$response->assertStatus(200);
        $response->assertStatus(404);
        $response->assertNotFound();
    }

    function test_udvozlesen_lathato_a_nev() : void{
        $response = $this->get('/udvozles');

        $response->assertSee('Gábor');

        
    }

    function test_felhasznaloi_adat_lathato_e(): void{
        $response = $this->get ('/felhasznaloiadat');

        $response->assertSeeText("teszt");
    }
}
