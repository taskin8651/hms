<?php

namespace App\Http\Requests;

use App\Models\DoctorRound;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Symfony\Component\HttpFoundation\Response;

class MassDestroyDoctorRoundRequest extends FormRequest
{
    public function authorize()
    {
        abort_if(Gate::denies('doctor_round_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return true;
    }

    public function rules()
    {
        return [
            'ids'   => 'required|array',
            'ids.*' => 'exists:doctor_rounds,id',
        ];
    }
}
