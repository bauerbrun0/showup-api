<?php

namespace App\Http\Resources\Api\V1\Events;

use App\Http\Resources\Api\V1\Booking\BookingResource;
use App\Http\Resources\Api\V1\UserResource;
use App\Models\Event;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Event
 */
class EventResource extends JsonResource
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
            'title' => $this->title,
            'description' => $this->description,
            'location' => $this->location,
            'start' => $this->start,
            'end' => $this->end,
            'capacity' => $this->capacity,
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
            'user' => $this->whenLoaded(
                'user', fn () => new UserResource($this->user)
            ),
            'attending' => $this->whenLoaded(
                'bookings', fn () => $this->bookings->sum('spots')
            ),
            'user_booking' => $this->when(
                $request->user(),
                fn () => new BookingResource($this->bookings()->where('user_id', $request->user()->id)->first())
            ),
        ];
    }
}
