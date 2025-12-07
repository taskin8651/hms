@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.labParameterRange.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.lab-parameter-ranges.update", [$labParameterRange->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="parameter_id">{{ trans('cruds.labParameterRange.fields.parameter') }}</label>
                <select class="form-control select2 {{ $errors->has('parameter') ? 'is-invalid' : '' }}" name="parameter_id" id="parameter_id">
                    @foreach($parameters as $id => $entry)
                        <option value="{{ $id }}" {{ (old('parameter_id') ? old('parameter_id') : $labParameterRange->parameter->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('parameter'))
                    <div class="invalid-feedback">
                        {{ $errors->first('parameter') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labParameterRange.fields.parameter_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.labParameterRange.fields.gender') }}</label>
                <select class="form-control {{ $errors->has('gender') ? 'is-invalid' : '' }}" name="gender" id="gender">
                    <option value disabled {{ old('gender', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\LabParameterRange::GENDER_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('gender', $labParameterRange->gender) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('gender'))
                    <div class="invalid-feedback">
                        {{ $errors->first('gender') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labParameterRange.fields.gender_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="min_value">{{ trans('cruds.labParameterRange.fields.min_value') }}</label>
                <input class="form-control {{ $errors->has('min_value') ? 'is-invalid' : '' }}" type="number" name="min_value" id="min_value" value="{{ old('min_value', $labParameterRange->min_value) }}" step="0.01">
                @if($errors->has('min_value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('min_value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labParameterRange.fields.min_value_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="max_value">{{ trans('cruds.labParameterRange.fields.max_value') }}</label>
                <input class="form-control {{ $errors->has('max_value') ? 'is-invalid' : '' }}" type="number" name="max_value" id="max_value" value="{{ old('max_value', $labParameterRange->max_value) }}" step="0.01">
                @if($errors->has('max_value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('max_value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labParameterRange.fields.max_value_helper') }}</span>
            </div>
            <div class="form-group">
                <button class="btn btn-danger" type="submit">
                    {{ trans('global.save') }}
                </button>
            </div>
        </form>
    </div>
</div>



@endsection