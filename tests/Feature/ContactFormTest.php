<?php

use App\Mail\ContactMessageReceived;
use App\Models\ContactMessage;
use App\Models\Setting;
use Illuminate\Support\Facades\Mail;

beforeEach(function () {
    Mail::fake();
});

it('stores the message and emails it to the contact address', function () {
    Setting::set('contact_email', 'hello@example.com');

    $this->postJson('/contact', [
        'name' => 'Ana Silva',
        'email' => 'ana@example.com',
        'subject' => 'New app',
        'message' => 'I need a product built.',
    ])->assertSuccessful()->assertJson(['success' => true]);

    expect(ContactMessage::query()->where('email', 'ana@example.com')->exists())->toBeTrue();

    Mail::assertSent(ContactMessageReceived::class, fn (ContactMessageReceived $mail): bool => $mail->hasTo('hello@example.com'));
});

it('ignores submissions that fill the honeypot', function () {
    $this->postJson('/contact', [
        'name' => 'Bot',
        'email' => 'bot@example.com',
        'message' => 'Spam',
        'website' => 'https://spam.example',
    ])->assertSuccessful();

    expect(ContactMessage::query()->count())->toBe(0);
    Mail::assertNothingSent();
});

it('returns readable field errors as JSON', function (array $payload, string $field, string $message) {
    $this->postJson('/contact', $payload)
        ->assertUnprocessable()
        ->assertJsonValidationErrors([$field => $message]);

    expect(ContactMessage::query()->count())->toBe(0);
})->with([
    'missing name' => [['email' => 'ana@example.com', 'message' => 'Hi'], 'name', 'Please tell me your name.'],
    'invalid email' => [['name' => 'Ana', 'email' => 'not-an-email', 'message' => 'Hi'], 'email', 'Please enter a valid email address.'],
    'missing message' => [['name' => 'Ana', 'email' => 'ana@example.com'], 'message', 'Please write a message.'],
]);

it('asks for JSON and shows field errors on the contact page', function () {
    $this->get('/contact')
        ->assertSuccessful()
        ->assertSee("'Accept': 'application/json'", false)
        ->assertSee('x-text="errors.email"', false)
        ->assertSee('Your session expired', false);
});

it('sizes the homepage call to action like the hero title', function () {
    $this->get('/')
        ->assertSuccessful()
        ->assertSee('<h2 class="page-title mb-6" data-animate>', false);
});

it('shows the contact page title on two lines', function () {
    $this->get('/contact')
        ->assertSuccessful()
        ->assertSee('<span class="sr-only">Let&#039;s build something.</span>', false)
        ->assertDontSee('some-<br>', false);
});
