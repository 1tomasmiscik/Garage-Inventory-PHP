<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreCarRequest;
use App\Http\Requests\UpdateCarRequest;
use App\Models\Car;
use Illuminate\Http\Request;
use Illuminate\Routing\Controller as BaseController;
use App\Http\Resources\CarResource;
use Illuminate\Support\Facades\DB;

class CarController extends BaseController
{
    /**
     * Apply auth middleware only to mutating methods (store, update, destroy)
     */
    public function __construct()
    {
        $this->middleware('auth')->only(['store', 'update', 'destroy', 'create', 'edit']);
    }

    /**
     * List cars with filters and pagination.
     * Returns JSON for SPA (Vue) or Blade view for classic rendering.
     */
    public function index(Request $request)
    {
        // Optional page size override for Vue lists
        $perPage = (int) $request->integer('per_page', 10);
        $perPage = $perPage > 0 && $perPage <= 100 ? $perPage : 10;

        $cars = Car::query()
            ->withCount('parts')
            ->search($request->get('search'))
            ->registered($request->get('is_registered'))
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        if ($request->wantsJson() || $request->boolean('json')) {
            return CarResource::collection($cars)->response();
        }

        return view('app');
    }

    /**
     * Show create form (Blade-only; SPA uses Vue route).
     */
    public function create()
    {
        return view('app');
    }

    /**
     * Create a car (validates via FormRequest).
     * Returns 201 JSON for SPA or redirects with flash for Blade.
     */
    public function store(StoreCarRequest $request)
    {
        $car = DB::transaction(function () use ($request) {
            return Car::create($request->validated())->loadCount('parts');
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Car created.',
                'data'    => new CarResource($car),
            ], 201);
        }

        return redirect()->route('cars.index')->with('success', 'Car created.');
    }

    /**
     * Show edit form (Blade-only; SPA uses Vue route).
     */
    public function edit(Car $car)
    {
        return view('app');
    }

    /**
     * Update a car (validates via FormRequest).
     * Returns 200 JSON for SPA or redirects with flash for Blade.
     */
    public function update(UpdateCarRequest $request, Car $car)
    {
        $car = DB::transaction(function () use ($request, $car) {
            $car->update($request->validated());
            return $car->loadCount('parts');
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Car updated.',
                'data'    => new CarResource($car),
            ]);
        }

        return redirect()->route('cars.index')->with('success', 'Car updated.');
    }

    /**
     * Delete a car (cascade removes related parts due to FK).
     * Returns 200 JSON for SPA or redirects with flash for Blade.
     */
    public function destroy(Request $request, Car $car)
    {
        DB::transaction(function () use ($car) {
            $car->delete();
        });

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Car deleted.']);
        }

        return redirect()->route('cars.index')->with('success', 'Car deleted.');
    }

    /**
     * Show a single car. For JSON we return a lean payload with parts_count.
     * Blade path shows a detail page optionally listing parts.
     */
    public function show(Request $request, Car $car)
    {
        if ($request->wantsJson() || $request->boolean('json')) {
            return (new CarResource($car->loadCount('parts')))->response();
        }

        // For Blade detail we can show a simple parts list ordered by name
        $car->load(['parts' => function ($q) {
            $q->orderBy('name');
        }]);

        return view('cars.show', compact('car'));
    }
}