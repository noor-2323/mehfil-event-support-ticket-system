<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    /**
     * The homepage redirects visitors to the customer inquiry form.
     */
    public function test_the_application_redirects_to_the_inquiry_form(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('tickets.create'));
    }
}