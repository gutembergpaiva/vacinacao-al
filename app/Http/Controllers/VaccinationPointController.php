<?php

namespace App\Http\Controllers;

use App\Models\City;
use App\Models\VaccinationPoint;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class VaccinationPointController extends Controller
{
    public function index(string $cityId): JsonResponse
    {
        $city = City::query()->find($cityId);

        if (! $city) {
            return response()->json(['message' => 'Cidade não encontrada.'], 404);
        }

        return response()->json($city->vaccinationPoints()->orderBy('name')->orderBy('id')->get());
    }

    public function show(string $id): JsonResponse
    {
        return response()->json($this->findPoint($id));
    }

    public function store(Request $request): JsonResponse
    {
        $point = VaccinationPoint::query()->create($this->validatedPoint($request));

        return response()->json($point, 201);
    }

    public function update(Request $request, string $id): JsonResponse
    {
        $point = $this->findPoint($id);
        $data = $this->validatedPoint($request, updating: true);
        if (isset($data['phone']) && $data['phone'] !== $point->phone) {
            $data['phone_label'] = null;
        }
        $point->update($data);

        return response()->json($point);
    }

    public function destroy(string $id): Response
    {
        $this->findPoint($id)->delete();

        return response()->noContent();
    }

    private function findPoint(string $id): VaccinationPoint
    {
        $point = VaccinationPoint::query()->find($id);
        abort_if($point === null, 404, 'Ponto de vacinação não encontrado.');

        return $point;
    }

    private function validatedPoint(Request $request, bool $updating = false): array
    {
        $required = $updating ? ['sometimes', 'required'] : ['required'];
        $data = $request->validate([
            'name' => [...$required, 'string', 'max:150'],
            'address' => [...$required, 'string', 'max:255'],
            'phone' => ['bail', ...$required, 'string', 'max:25', 'regex:/^\+?[0-9() .-]+$/D',
                function (string $attribute, string $value, \Closure $fail): void {
                    $digits = preg_replace('/[^0-9]/', '', $value);
                    if (strlen($digits) < 8 || strlen($digits) > 15) {
                        $fail('O telefone deve conter entre 8 e 15 dígitos.');
                    }
                },
            ],
            'city_id' => [...$required, 'integer', 'exists:cities,id'],
            'vaccines' => ['sometimes', 'array', 'list', 'max:30'],
            'vaccines.*' => ['required', 'string', 'max:100', 'distinct:ignore_case'],
        ], [
            'name.required' => 'Informe o nome do ponto.',
            'name.max' => 'O nome pode ter até 150 caracteres.',
            'address.required' => 'Informe o endereço do ponto.',
            'phone.required' => 'Informe o telefone do ponto.',
            'phone.regex' => 'Informe um telefone válido.',
            'address.max' => 'O endereço pode ter até 255 caracteres.',
            'city_id.required' => 'Selecione uma cidade.',
            'city_id.integer' => 'O identificador da cidade deve ser inteiro.',
            'city_id.exists' => 'Selecione uma cidade de Alagoas disponível na API.',
            'vaccines.array' => 'Informe as vacinas como uma lista.',
            'vaccines.list' => 'Informe as vacinas como uma lista.',
            'vaccines.max' => 'Informe no máximo 30 vacinas.',
            'vaccines.*.required' => 'Informe o nome de cada vacina.',
            'vaccines.*.string' => 'O nome de cada vacina deve ser um texto.',
            'vaccines.*.max' => 'O nome de cada vacina pode ter até 100 caracteres.',
            'vaccines.*.distinct' => 'Informe cada vacina somente uma vez.',
        ]);

        if (isset($data['city_id'])) {
            $data['city_id'] = (int) $data['city_id'];
        }

        return $data;
    }
}
