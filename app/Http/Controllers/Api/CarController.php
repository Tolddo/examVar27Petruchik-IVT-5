<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Api\CarRequest;
use App\Http\Resources\CarResource;
use App\Models\Car;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CarController extends Controller
{
    public function index(Request $request): AnonymousResourceCollection
    {
        $cars = Car::query()
            ->when($request->filled('status'), fn ($query) => $query->where('status', $request->status))
            ->when($request->filled('search'), function ($query) use ($request) {
                $query->where('brand', 'like', '%'.$request->search.'%')
                    ->orWhere('model', 'like', '%'.$request->search.'%');
            })
            ->latest()
            ->paginate($request->integer('per_page', 10));

        return CarResource::collection($cars);
    }

    public function store(CarRequest $request): JsonResponse
    {
        return (new CarResource(Car::query()->create($request->validated())))
            ->response()
            ->setStatusCode(201);
    }

    public function show(Car $car): CarResource
    {
        return new CarResource($car);
    }

    public function update(CarRequest $request, Car $car): CarResource
    {
        $car->update($request->validated());

        return new CarResource($car);
    }

    public function destroy(Car $car): Response
    {
        $car->delete();

        return response()->noContent();
    }
}
