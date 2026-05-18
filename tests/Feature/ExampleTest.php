<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_displays_public_homepage(): void
    {
        $response = $this->get('/');

        $response->assertOk();
        $response->assertSee('Benevoles Pro');
    }
}
