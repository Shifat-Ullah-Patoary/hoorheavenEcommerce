<?php

namespace Tests;

use App\Models\User;
use Illuminate\Foundation\Testing\TestCase as BaseTestCase;

abstract class TestCase extends BaseTestCase
{
    protected function actingAsAdmin(): static
    {
        $this->actingAs(User::factory()->admin()->create());
        $this->withSession(['is_admin' => true]);

        return $this;
    }
}
