<?php

namespace App\Http\Requests;

use App\Models\Bed;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreBedRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('bed_create');
    }

    public function rules()
    {
        return [
            'bed_number' => [
                'string',
                'nullable',
            ],
        ];
    }
}
