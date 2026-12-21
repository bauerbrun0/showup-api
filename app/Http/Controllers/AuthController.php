<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;
use Symfony\Component\HttpFoundation\Response;

class AuthController extends Controller
{
    public function webLogin(Request $request)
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

    public function getAuthenticatedUser(Request $request)
    {
        return $request->user()->load('roles')->toResource();
    }

    public function webLogout(Request $request)
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json(['message' => 'Successful logout!']);
    }
}
