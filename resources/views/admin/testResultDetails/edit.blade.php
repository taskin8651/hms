@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.testResultDetail.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.test-result-details.update", [$testResultDetail->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="test_result_id">{{ trans('cruds.testResultDetail.fields.test_result') }}</label>
                <select class="form-control select2 {{ $errors->has('test_result') ? 'is-invalid' : '' }}" name="test_result_id" id="test_result_id">
                    @foreach($test_results as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_result_id') ? old('test_result_id') : $testResultDetail->test_result->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_result'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_result') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testResultDetail.fields.test_result_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="parameter_id">{{ trans('cruds.testResultDetail.fields.parameter') }}</label>
                <select class="form-control select2 {{ $errors->has('parameter') ? 'is-invalid' : '' }}" name="parameter_id" id="parameter_id">
                    @foreach($parameters as $id => $entry)
                        <option value="{{ $id }}" {{ (old('parameter_id') ? old('parameter_id') : $testResultDetail->parameter->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('parameter'))
                    <div class="invalid-feedback">
                        {{ $errors->first('parameter') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testResultDetail.fields.parameter_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="result_value">{{ trans('cruds.testResultDetail.fields.result_value') }}</label>
                <input class="form-control {{ $errors->has('result_value') ? 'is-invalid' : '' }}" type="number" name="result_value" id="result_value" value="{{ old('result_value', $testResultDetail->result_value) }}" step="0.01">
                @if($errors->has('result_value'))
                    <div class="invalid-feedback">
                        {{ $errors->first('result_value') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testResultDetail.fields.result_value_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="remarks">{{ trans('cruds.testResultDetail.fields.remarks') }}</label>
                <textarea class="form-control {{ $errors->has('remarks') ? 'is-invalid' : '' }}" name="remarks" id="remarks">{{ old('remarks', $testResultDetail->remarks) }}</textarea>
                @if($errors->has('remarks'))
                    <div class="invalid-feedback">
                        {{ $errors->first('remarks') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testResultDetail.fields.remarks_helper') }}</span>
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