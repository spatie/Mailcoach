<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginTest extends TestCase
{
    public function test_the_login_page_is_not_indexable(): void
    {
        $this->withoutVite()
            ->get(route('login'))
            ->assertOk()
            ->assertSeeInOrder([
                '<head>',
                '<meta name="robots" content="noindex">',
                '</head>',
            ], false);
    }
}
