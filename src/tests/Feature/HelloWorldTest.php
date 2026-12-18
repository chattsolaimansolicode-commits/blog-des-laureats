<?php

namespace Tests\Feature;

use Tests\TestCase;

class HelloWorldTest extends TestCase
{
    public function test_hello_page_displays_versions(): void
    {
        $response = $this->get('/hello');

        $response->assertStatus(200);
        $response->assertSee(PHP_VERSION);
        $response->assertSee(app()->version());
    }
}