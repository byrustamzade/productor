<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class OauthController extends Controller
{
    public function partnersLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials['is_active'] = 1;

        Auth::shouldUse('partner');

        if (!Auth::attempt($credentials)) {
            return response(['message' => 'Invalid login credentials!', 'error' => true], 302);
        }

        $authToken = Auth::user()->createToken('partnerToken');
        $data['oauth'] = [
            'token_type' => 'Bearer',
            'expires_in' => $authToken->token->expires_at,
            'access_token' => $authToken->accessToken,
            'refresh_token' => ''
        ];
        $data['user'] = Auth::user()->makeHidden('password')->toArray();

        return response($data);
    }

    public function companiesLogin(Request $request)
    {
        $credentials = $request->validate([
            'username' => 'required',
            'password' => 'required'
        ]);

        $credentials['is_active'] = 1;

        Auth::shouldUse('company');

        if (!Auth::attempt($credentials)) {
            return response(['message' => 'Invalid login credentials!', 'error' => true], 302);
        }

        $authToken = Auth::user()->createToken('companyToken');
        $data['oauth'] = [
            'token_type' => 'Bearer',
            'expires_in' => $authToken->token->expires_at,
            'access_token' => $authToken->accessToken,
            'refresh_token' => ''
        ];
        $data['user'] = Auth::user()->makeHidden('password')->toArray();

        return response($data);
    }
}
