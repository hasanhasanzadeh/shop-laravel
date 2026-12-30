<?php

namespace Tests\Feature;

use Tests\TestCase;

class LoginApiRequestTest extends TestCase
{
    public function test_returns_422_with_translated_required_message_when_mobile_is_missing(): void
    {
        app()->setLocale('fa');

        $response = $this->postJson('/api/v1/login', []);

        $response->assertUnprocessable();
        $response->assertJsonPath('status', false);
        $response->assertJsonPath('message', 'Validation errors');
        $response->assertJsonPath('errors.0', 'فیلد موبایل الزامی است.');
    }
}
