<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;

#[Group('Health', weight: 0)]
class HealthController extends Controller
{
    #[Endpoint(
        title: 'Get health info'
    )]
    public function getHealth()
    {
        return response()->json(['health' => 'ok']);
    }
}
