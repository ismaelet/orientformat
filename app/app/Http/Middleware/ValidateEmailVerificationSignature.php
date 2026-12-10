<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Routing\Exceptions\InvalidSignatureException;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

class ValidateEmailVerificationSignature
{
    public function handle(Request $request, Closure $next): Response
    {
        // The proxy may strip the public path prefix and terminate HTTPS.
        // Rebuild only this route's public URL, preserving the original signed query.
        $publicUrl = route('verification.verify', [
            'id' => $request->route('id'),
            'hash' => $request->route('hash'),
        ]);
        $signedRequest = Request::create($publicUrl.'?'.$request->server('QUERY_STRING', ''));

        if (! URL::hasValidSignature($signedRequest)) {
            throw new InvalidSignatureException;
        }

        return $next($request);
    }
}
