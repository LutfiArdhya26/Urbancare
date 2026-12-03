<?php

namespace App\Http\Requests;

use App\Models\UnitPenanganan;
use Illuminate\Validation\Rule;

class UpdateUnitPenangananRequest extends StoreUnitPenangananRequest
{
    public function rules(): array
    {
        $unit = $this->route('unit');
        $idUnit = $unit instanceof UnitPenanganan ? $unit->id_unit : $unit;

        return array_merge(parent::rules(), [
            'nama_unit' => [
                'required',
                'string',
                'max:100',
                Rule::unique('unit_penanganan', 'nama_unit')->ignore($idUnit, 'id_unit'),
            ],
        ]);
    }
}
