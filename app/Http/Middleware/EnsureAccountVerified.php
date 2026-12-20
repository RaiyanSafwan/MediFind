<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Requires a verified email before customers and pharmacy owners can use
 * their account area.
 *
 * Addresses ending in ".test" are reserved for testing and can never receive
 * email, so the team's demo accounts (for example customer@medifind.test)
 * are allowed through without verification.
 */
class EnsureAccountVerified
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (
            $user instanceof MustVerifyEmail
            && !$user->hasVerifiedEmail()
            && !Str::endsWith(Str::lower((string) $user->email), '.test')
        ) {
            if ($request->expectsJson()) {
                abort(409, 'Your email address is not verified.');
            }

            return redirect()->route('verification.notice');
        }

        return $next($request);
    }
}
