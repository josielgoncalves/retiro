<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;

class CoupleDetailResource extends CoupleResource
{
    public function toArray(Request $request): array
    {
        return parent::toArray($request) + [
            'financial_responsible_name' => $this->financial_responsible_name,
            'financial_responsible_cpf' => $this->financial_responsible_cpf,
            'congregation' => $this->congregation,
            'congregation_leader' => $this->congregation_leader,
        ];
    }
}
