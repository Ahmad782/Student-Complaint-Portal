<?php

namespace Tests\Feature;

use Tests\TestCase;

class WebhookAndPrivacyTest extends TestCase
{
    private function verifyUrl(string $token): string
    {
        return '/api/webhook/whatsapp?hub.mode=subscribe&hub.verify_token='.$token.'&hub.challenge=12345';
    }

    public function test_webhook_returns_challenge_for_correct_token(): void
    {
        config(['services.whatsapp.verify_token' => 'test-token']);

        $this->get($this->verifyUrl('test-token'))->assertOk()->assertContent('12345');
    }

    public function test_webhook_refuses_wrong_token(): void
    {
        config(['services.whatsapp.verify_token' => 'test-token']);

        $this->get($this->verifyUrl('wrong'))->assertForbidden();
    }

    public function test_webhook_refuses_everything_when_no_token_is_configured(): void
    {
        config(['services.whatsapp.verify_token' => null]);

        $this->get('/api/webhook/whatsapp?hub.challenge=12345')->assertForbidden();
        $this->get($this->verifyUrl(''))->assertForbidden();
    }

    public function test_webhook_accepts_messages(): void
    {
        $this->postJson('/api/webhook/whatsapp', ['entry' => []])
            ->assertOk()
            ->assertJson(['status' => 'ok']);
    }

    public function test_privacy_page_loads(): void
    {
        $this->get('/privacy')->assertOk()->assertSee('Privacy Policy');
    }
}
