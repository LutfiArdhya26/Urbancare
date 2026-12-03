<?php

namespace App\Http\Requests;

use App\Models\InventarisMaterial;
use Illuminate\Validation\Rule;

class UpdateMaterialRequest extends StoreMaterialRequest
{
    public function rules(): array
    {
        $material = $this->route('inventaris');
        $idMaterial = $material instanceof InventarisMaterial ? $material->id_material : $material;

        return array_merge(parent::rules(), [
            'nama_material' => [
                'required',
                'string',
                'max:100',
                Rule::unique('inventaris_material', 'nama_material')->ignore($idMaterial, 'id_material'),
            ],
        ]);
    }
}
