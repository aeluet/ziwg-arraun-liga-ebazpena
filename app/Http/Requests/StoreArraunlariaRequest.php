<?php

namespace App\Http\Requests;

use App\Enums\Aldea;
use App\Models\Arraunlaria;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreArraunlariaRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('create', Arraunlaria::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'izena' => 'required|string|max:255',
            'abizenak' => 'required|string|max:255',
            'lizentzia' => 'required|string|max:10|unique:arraunlariak,lizentzia',
            'jaiotze_data' => 'required|date|before:today',
            'pisua' => 'required|numeric|between:40,150',
            'aldea' => ['required', Rule::enum(Aldea::class)],
            'aktibo' => 'required|boolean',
            'kategoria_id' => 'required|exists:kategoriak,id',
            'kluba_id' => 'nullable|exists:klubak,id',
            'argazkia' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
}
