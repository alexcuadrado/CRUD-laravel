<?php

namespace App\Listeners;

use App\Models\User;
use Dcblogdev\MsGraph\MsGraph;
use Illuminate\Support\Facades\Auth;

class NewMicrosoft365SignInListener
{
    public function handle($event)
    {
        // abort(401, 'Not authorized');

        $allowedDomains = ['fundaciomonclinicbarcelona.cat'];

        $email = $event->token['info']['mail'] ?? $event->token['info']['userPrincipalName'];

        // check if email is valid and domain is in allowed domains
        if (! filter_var($email, FILTER_VALIDATE_EMAIL) || ! in_array(explode('@', $email)[1], $allowedDomains)) {
            abort(401, 'Not authorized');
        }
        
        $user  = User::firstOrCreate([
            'email' => $event->token['info']['mail'] ?? $event->token['info']['userPrincipalName'],
        ], [
            'name'     => $event->token['info']['displayName'],
            'email'    => $event->token['info']['mail'] ?? $event->token['info']['userPrincipalName'],
            'password' => '',
        ]);

        (new MsGraph())->storeToken(
            $event->token['accessToken'],
            $event->token['refreshToken'],
            $event->token['expires'],
            $user->id,
            $user->email
        );

        Auth::login($user);
    }
}
