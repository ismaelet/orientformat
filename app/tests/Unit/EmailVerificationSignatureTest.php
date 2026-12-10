<?php

use App\Http\Middleware\ValidateEmailVerificationSignature;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

uses(TestCase::class);

test('verification signatures survive proxy scheme and prefix rewriting', function (string $modification): void {
    URL::forceRootUrl('https://example.test/orientamento');
    URL::forceScheme('https');
    $url = URL::temporarySignedRoute('verification.verify', now()->addHour(), [
        'id' => 123,
        'hash' => sha1('teacher@example.test'),
    ]);

    if ($modification === 'expired') {
        $this->travel(61)->minutes();
    }

    $internalPath = substr(parse_url($url, PHP_URL_PATH), strlen('/orientamento'));
    if ($modification === 'user') {
        $internalPath = str_replace('/123/', '/124/', $internalPath);
    }
    if ($modification === 'hash') {
        $internalPath = str_replace(sha1('teacher@example.test'), sha1('other@example.test'), $internalPath);
    }
    $query = parse_url($url, PHP_URL_QUERY);
    if ($modification === 'query') {
        $query .= '&modified=1';
    }

    $request = Request::create('http://internal.test'.$internalPath.'?'.$query);
    $route = app('router')->getRoutes()->match($request);
    $request->setRouteResolver(fn () => $route);

    expect(URL::hasValidSignature($request))->toBeFalse();

    if ($modification !== 'none') {
        $this->expectException(InvalidSignatureException::class);
    }

    $response = (new ValidateEmailVerificationSignature)->handle($request, fn () => response('verified'));

    expect($response->getContent())->toBe('verified');
})->with(['none', 'expired', 'user', 'hash', 'query']);
