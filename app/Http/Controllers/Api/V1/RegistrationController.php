<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\RegistrationRequest;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\Role;
use App\Models\User;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Illuminate\Support\Facades\DB;
use Symfony\Component\HttpFoundation\Response;

#[Group('Registration', weight: 0)]
class RegistrationController extends Controller
{
    #[Endpoint(
        title: 'Register a user'
    )]
    public function register(RegistrationRequest $request)
    {
        $fields = $request->validated();

        $user = DB::transaction(function () use ($fields) {
            $userRoleId = Role::where('name', 'user')->value('id');

            $user = User::create([
                'email' => $fields['email'],
                'first_name' => $fields['first_name'],
                'last_name' => $fields['last_name'],
                'password' => $fields['password'],
            ]);

            $user->roles()->attach($userRoleId);

            return $user;
        });

        return new UserResource($user->load('roles'))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }
}
