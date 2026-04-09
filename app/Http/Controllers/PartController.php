<?php

namespace App\Http\Controllers;

use Illuminate\Routing\Controller as BaseController;
use App\Http\Requests\StorePartRequest;
use App\Http\Requests\UpdatePartRequest;
use App\Models\Part;
use Illuminate\Http\Request;
use App\Http\Resources\PartResource;
use Illuminate\Support\Facades\DB;

class PartController extends BaseController
{
    /**
     * Apply auth middleware only to mutating methods (store, update, destroy)
     */
    public function __construct()
    {
        $this->middleware('auth')->only(['store', 'update', 'destroy', 'create', 'edit']);
    }

    /**
     * List parts with filters and pagination.
     * Returns JSON for SPA (Vue) or Blade view for classic rendering.
     */
    public function index(Request $request)
    {
        // Optional page size override for Vue lists
        $perPage = (int) $request->integer('per_page', 10);
        $perPage = $perPage > 0 && $perPage <= 100 ? $perPage : 10;

        $parts = Part::query()
            ->with('car:id,name,registration_number') // include registration for UI
            ->search($request->get('search'))
            ->forCar($request->get('car_id'))            // support for car_id (numeric)
            ->when($request->get('car_name'), function($query, $carName) {
                return $query->forCarName($carName);
            })
            ->orderByDesc('id')
            ->paginate($perPage)
            ->withQueryString();

        // JSON branch for Vue or explicit ?json=1
        if ($request->wantsJson() || $request->boolean('json')) {
            return PartResource::collection($parts)->response();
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
     * Create a part (validates via FormRequest).
     * Returns 201 JSON for SPA or redirects with flash for Blade.
     */
    public function store(StorePartRequest $request)
    {
        $part = DB::transaction(function () use ($request) {
            return Part::create($request->validated())->load('car:id,name,registration_number');
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Part created.',
                'data'    => new PartResource($part),
            ], 201);
        }

        return redirect()->route('parts.index')->with('success', 'Part created.');
    }

    /**
     * Show edit form (Blade-only; SPA uses Vue route).
     */
    public function edit(Part $part)
    {
        return view('app');
    }

    /**
     * Update a part (validates via FormRequest).
     * Returns 200 JSON for SPA or redirects with flash for Blade.
     */
    public function update(UpdatePartRequest $request, Part $part)
    {
        $part = DB::transaction(function () use ($request, $part) {
            $part->update($request->validated());
            return $part->load('car:id,name,registration_number');
        });

        if ($request->wantsJson()) {
            return response()->json([
                'message' => 'Part updated.',
                'data'    => new PartResource($part),
            ]);
        }

        return redirect()->route('parts.index')->with('success', 'Part updated.');
    }

    /**
     * Delete a part.
     * Returns 200 JSON for SPA or redirects with flash for Blade.
     */
    public function destroy(Request $request, Part $part)
    {
        DB::transaction(function () use ($part) {
            $part->delete();
        });

        if ($request->wantsJson()) {
            return response()->json(['message' => 'Part deleted.']);
        }

        return redirect()->route('parts.index')->with('success', 'Part deleted.');
    }

    /**
     * Show a single part. For JSON we return part + minimal car info.
     */
    public function show(Request $request, Part $part)
    {
        if ($request->wantsJson() || $request->boolean('json')) {
            return (new PartResource($part->load('car:id,name,registration_number')))->response();
        }

        return view('app');
    }
}