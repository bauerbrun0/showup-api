<?php

namespace App\Http\Controllers;

use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

#[Group('Login', weight: 0)]
class WebLoginController extends Controller
{
    #[Endpoint(
        title: 'Log in user'
    )]
    public function login(Request $request)
    {
        $credentials = Validator::make($request->json()->all(), [
            'email' => ['required', 'email'],
            'password' => ['required'],
        ], [
            'email.required' => 'email_required',
            'email.email' => 'invalid_email',
            'password.required' => 'password_required',
        ])->validate();

        if (! Auth::guard('web')->attempt($credentials)) {
            return response()->json(
                ['message' => 'Wrong credentials!'],
                Response::HTTP_UNAUTHORIZED
            );
        }

        $request->session()->regenerate();

        return response()->json(['message' => 'Successful login!']);
    }

    #[Endpoint(
        title: 'Log out user'
    )]
    public function logout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Successful logout!']);
    }
}
