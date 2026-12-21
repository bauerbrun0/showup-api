<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\Api\V1\UserResource;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Http\Request;

#[Group('V1 - Users')]
class UserController extends Controller
{
    #[Endpoint(
        title: 'Get authenticated user'
    )]
    public function getAuthenticatedUser(Request $request): UserResource
    {
        return new UserResource($request->user()->load('roles'));
    }
}
