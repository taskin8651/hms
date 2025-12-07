<?php

namespace App\Http\Requests;

use App\Models\SampleCollection;
use Gate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Http\Response;

class StoreSampleCollectionRequest extends FormRequest
{
    public function authorize()
    {
        return Gate::allows('sample_collection_create');
    }

    public function rules()
    {
        return [
            'collected_at' => [
                'date_format:' . config('panel.date_format') . ' ' . config('panel.time_format'),
                'nullable',
            ],
        ];
    }
}
