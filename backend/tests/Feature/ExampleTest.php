<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_the_landing_page_is_publicly_available(): void
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Kenali sampahmu')
            ->assertSee('EcoCycle')
            ->assertSee(route('admin.login'));
    }
}
