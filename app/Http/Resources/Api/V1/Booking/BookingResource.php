<?php

namespace App\Http\Resources\Api\V1\Booking;

use App\Http\Resources\Api\V1\Events\EventResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Booking
 */
class BookingResource extends JsonResource
{
    /**
     * Transform the resource into an array.
     *
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'spots' => $this->spots,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => $this->whenLoaded(
                'user', fn () => new UserResource($this->user)
            ),
            'event' => $this->whenLoaded(
                'event', fn () => new EventResource($this->event)
            ),
        ];
    }
}
