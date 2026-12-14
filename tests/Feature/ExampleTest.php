<?php

namespace Tests\Feature;

use Tests\TestCase;

class ExampleTest extends TestCase
{
    public function test_root_redirects_to_login(): void
    {
        $this->get('/')
            ->assertRedirect(route('login'));
    }

    public function test_login_page_is_available_to_guests(): void
    {
        $this->get('/login')
            ->assertOk();
    }

    public function test_vendor_module_requires_vendor_authentication(): void
    {
        $this->get('/module2/do-delivering')
            ->assertRedirect(route('login'));
    }

    public function test_officer_module_requires_officer_authentication(): void
    {
        $this->get('/officer/vendor-registry')
            ->assertRedirect(route('login'));
    }
}
