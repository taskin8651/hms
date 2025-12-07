@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.radiologyTest.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-tests.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.id') }}
                        </th>
                        <td>
                            {{ $radiologyTest->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.category') }}
                        </th>
                        <td>
                            {{ $radiologyTest->category->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.name') }}
                        </th>
                        <td>
                            {{ $radiologyTest->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.code') }}
                        </th>
                        <td>
                            {{ $radiologyTest->code }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.price') }}
                        </th>
                        <td>
                            {{ $radiologyTest->price }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.modality') }}
                        </th>
                        <td>
                            {{ App\Models\RadiologyTest::MODALITY_SELECT[$radiologyTest->modality] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.radiologyTest.fields.instructions') }}
                        </th>
                        <td>
                            {{ $radiologyTest->instructions }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.radiology-tests.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection