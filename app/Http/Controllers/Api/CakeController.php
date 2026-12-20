<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\CakeRequest;
use App\Http\Resources\CakeResource;
use App\Models\Cake;

class CakeController extends Controller
{
    public function index()
    {
        return CakeResource::collection(
            Cake::all()
        );
    }

    public function show(Cake $cake)
    {
        return new CakeResource($cake);
    }

    public function store(CakeRequest $request)
    {
        $cake = Cake::create(
            $request->validated()
        );

        return (new CakeResource($cake))
            ->response()
            ->setStatusCode(201);
    }

    public function update(CakeRequest $request, Cake $cake)
    {
        $cake->update($request->validated());

        return new CakeResource($cake);
    }

    public function destroy(Cake $cake)
    {
        $cake->delete();

        return response()->noContent();
    }
}
