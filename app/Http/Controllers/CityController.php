<?php

namespace App\Http\Controllers;

use App\Models\City;
use Illuminate\Database\QueryException;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class CityController extends Controller
{
    public function index(): JsonResponse
    {
        return response()->json(City::query()->orderBy('name')->get());
    }

    public function show(string $id): JsonResponse
    {
        return response()->json($this->findCity($id));
    }

    public function store(Request $request): JsonResponse
    {
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);

        $city = new City();
        $city->name = $data['name'];
        $city->state = 'AL';
        $city->save();

        return response()->json($city, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $city = $this->findCity($id);
        $data = $request->validate(['name' => ['required', 'string', 'max:120']]);
        $city->name = $data['name'];
        $city->save();

        return response()->json($city);
    }

    public function destroy(string $id): JsonResponse|Response
    {
        $city = $this->findCity($id);

        try {
            $city->delete();
        } catch (QueryException $exception) {
            if ($city->vaccinationPoints()->exists()) {
                return response()->json(['message' => 'Mova ou exclua os pontos vinculados antes de excluir a cidade.'], 409);
            }

            throw $exception;
        }

        return response()->noContent();
    }

    private function findCity(string $id): City
    {
        $city = City::query()->find($id);
        abort_if($city === null, 404, 'Cidade não encontrada.');

        return $city;
    }
}
