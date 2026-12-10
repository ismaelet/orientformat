<?php

use App\Models\User;
use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Support\Facades\Notification;
use Illuminate\Support\Facades\URL;

test('expired and invalid verification links offer a replacement link', function (bool $expired): void {
    Notification::fake();
    $user = User::factory()->create(['email_verified_at' => null]);
    $url = URL::temporarySignedRoute('verification.verify', $expired ? now()->subMinute() : now()->addHour(), [
        'id' => $user->id,
        'hash' => sha1($user->getEmailForVerification()),
    ]);

    if (! $expired) {
        $url .= '&modified=1';
    }

    $this->actingAs($user)->get($url)
        ->assertRedirectToRoute('verification.notice')
        ->assertSessionHas('status', $expired ? 'verification-link-expired' : 'verification-link-invalid');

    $this->get(route('verification.notice'))
        ->assertOk()
        ->assertSee($expired ? 'Link di verifica scaduto' : 'non è valido')
        ->assertSee('Invia un nuovo link');

    expect($user->fresh()->hasVerifiedEmail())->toBeFalse();

    $this->from(route('verification.notice'))->post(route('verification.send'))
        ->assertRedirectToRoute('verification.notice')
        ->assertSessionHas('status', 'verification-link-sent');

    Notification::assertSentTo($user, VerifyEmail::class);
})->with([true, false]);
