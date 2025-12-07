@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.show') }} {{ trans('cruds.labTest.title') }}
    </div>

    <div class="card-body">
        <div class="form-group">
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.lab-tests.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
            <table class="table table-bordered table-striped">
                <tbody>
                    <tr>
                        <th>
                            {{ trans('cruds.labTest.fields.id') }}
                        </th>
                        <td>
                            {{ $labTest->id }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labTest.fields.category') }}
                        </th>
                        <td>
                            {{ $labTest->category->name ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labTest.fields.name') }}
                        </th>
                        <td>
                            {{ $labTest->name }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labTest.fields.code') }}
                        </th>
                        <td>
                            {{ $labTest->code }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labTest.fields.price') }}
                        </th>
                        <td>
                            {{ $labTest->price }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labTest.fields.sample_type') }}
                        </th>
                        <td>
                            {{ App\Models\LabTest::SAMPLE_TYPE_SELECT[$labTest->sample_type] ?? '' }}
                        </td>
                    </tr>
                    <tr>
                        <th>
                            {{ trans('cruds.labTest.fields.instructions') }}
                        </th>
                        <td>
                            {{ $labTest->instructions }}
                        </td>
                    </tr>
                </tbody>
            </table>
            <div class="form-group">
                <a class="btn btn-default" href="{{ route('admin.lab-tests.index') }}">
                    {{ trans('global.back_to_list') }}
                </a>
            </div>
        </div>
    </div>
</div>



@endsection