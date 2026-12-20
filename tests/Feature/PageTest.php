<?php

namespace Tests\Feature;

use Tests\TestCase;

class PageTest extends TestCase
{
    /**
     * The home page redirects visitors to the appropriate entry point.
     */
    public function test_the_application_redirects_visitors_to_registration(): void
    {
        $this->get('/')->assertRedirect(route('register'));
    }
}
