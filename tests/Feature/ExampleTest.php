<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * Root redirects to /employees as configured in Modul 11.
     */
    public function test_the_application_redirects_root_to_employees(): void
    {
        $response = $this->get('/');

        $response->assertRedirect('/employees');
    }
}
