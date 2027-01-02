<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\V1\Events\QueryEventsRequest;
use App\Http\Requests\Api\V1\Events\StoreEventRequest;
use App\Http\Requests\Api\V1\Events\UpdateEventRequest;
use App\Http\Resources\Api\V1\Events\EventCollection;
use App\Http\Resources\Api\V1\Events\EventResource;
use App\Models\Event;
use Dedoc\Scramble\Attributes\Endpoint;
use Dedoc\Scramble\Attributes\Group;
use Symfony\Component\HttpFoundation\Response;

#[Group('V1 - Events')]
class EventController extends Controller
{
    #[Endpoint(
        title: 'Query events',
    )]
    public function index(QueryEventsRequest $request)
    {
        $fields = $request->validated();

        $query = Event::query();

        if (! empty($fields['search_value'])) {
            $searchValue = mb_strtolower($fields['search_value']);
            $query->where(function ($q) use ($searchValue) {
                $q->whereLike('title', '%'.$searchValue.'%')
                    ->orWhereLike('description', '%'.$searchValue.'%')
                    ->orWhereLike('location', '%'.$searchValue.'%');
            });
        }

        if (empty($fields['past_events'])) {
            $query->where('start', '>=', now());
        }

        $sortBy = $fields['sort_by'] ?? 'start';
        $sortDirection = $fields['sort_direction'] ?? 'asc';

        $events = $query
            ->orderBy($sortBy, $sortDirection)
            ->orderBy('id', 'asc')
            ->with(['user.roles', 'bookings'])
            ->paginate(
                perPage: $fields['per_page'] ?? 15,
                page: $fields['page'] ?? 1
            );

        return new EventCollection($events);
    }

    #[Endpoint(
        title: 'Create new event'
    )]
    public function store(StoreEventRequest $request)
    {
        $fields = $request->validated();

        $event = $request->user()->events()->create([
            'title' => $fields['title'],
            'description' => $fields['description'],
            'location' => $fields['location'],
            'start' => $fields['start'],
            'end' => $fields['end'],
            'capacity' => $fields['capacity'],
        ]);

        return new EventResource($event->load(['user.roles', 'bookings']))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    #[Endpoint(
        title: 'Get event by id'
    )]
    public function show(Event $event)
    {
        return new EventResource($event->load(['user.roles', 'bookings']));
    }

    #[Endpoint(
        title: 'Update event'
    )]
    public function update(UpdateEventRequest $request, Event $event)
    {
        $fields = $request->validated();

        $event->update($fields);

        return new EventResource($event->load(['user.roles', 'bookings']));
    }

    #[Endpoint(
        title: 'Delete event by id'
    )]
    public function destroy(Event $event)
    {
        $event->delete();

        return response()->noContent(Response::HTTP_NO_CONTENT);
    }
}
