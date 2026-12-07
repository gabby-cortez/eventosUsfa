<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreEventRequest;
use App\Http\Resources\EventResource;
use App\Models\Event;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class EventController extends Controller
{
    // GET /api/events: lista todos los eventos ordenados por fecha.
    public function index(): AnonymousResourceCollection
    {
        return EventResource::collection(
            Event::query()->orderBy('starts_at')->get()
        );
    }

    // GET /api/events/{event}: devuelve un evento o 404 si el id no existe.
    public function show(Event $event): EventResource
    {
        return new EventResource($event);
    }

    // POST /api/events: StoreEventRequest ya validó los datos al llegar aquí.
    public function store(StoreEventRequest $request): JsonResponse
    {
        $event = Event::create($request->validated());

        return (new EventResource($event))
            ->response()
            ->setStatusCode(201);
    }
}
