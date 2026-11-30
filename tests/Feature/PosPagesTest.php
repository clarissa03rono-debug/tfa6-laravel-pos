<?php

namespace Tests\Feature;

use App\Models\Customer;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PosPagesTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeders_create_at_least_five_records_each(): void
    {
        $this->seed();

        $this->assertGreaterThanOrEqual(5, Customer::count());
        $this->assertGreaterThanOrEqual(5, User::count());
    }

    public function test_customers_page_lists_database_records(): void
    {
        $this->seed();

        $this->get('/customers')->assertOk()->assertSee('Avery Morgan')->assertSee('avery.morgan@example.test');
    }

    public function test_users_page_lists_database_records(): void
    {
        $this->seed();

        $this->get('/users')->assertOk()->assertSee('amorgan')->assertSee('Avery Morgan');
    }

    public function test_home_and_about_render(): void
    {
        $this->get('/')->assertOk();
        $this->get('/about')->assertOk();
    }
}
