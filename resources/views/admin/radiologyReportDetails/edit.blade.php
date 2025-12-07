@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.radiologyReportDetail.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.radiology-report-details.update", [$radiologyReportDetail->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="radiology_report_id">{{ trans('cruds.radiologyReportDetail.fields.radiology_report') }}</label>
                <select class="form-control select2 {{ $errors->has('radiology_report') ? 'is-invalid' : '' }}" name="radiology_report_id" id="radiology_report_id">
                    @foreach($radiology_reports as $id => $entry)
                        <option value="{{ $id }}" {{ (old('radiology_report_id') ? old('radiology_report_id') : $radiologyReportDetail->radiology_report->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('radiology_report'))
                    <div class="invalid-feedback">
                        {{ $errors->first('radiology_report') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologyReportDetail.fields.radiology_report_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="title">{{ trans('cruds.radiologyReportDetail.fields.title') }}</label>
                <input class="form-control {{ $errors->has('title') ? 'is-invalid' : '' }}" type="text" name="title" id="title" value="{{ old('title', $radiologyReportDetail->title) }}">
                @if($errors->has('title'))
                    <div class="invalid-feedback">
                        {{ $errors->first('title') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologyReportDetail.fields.title_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="description">{{ trans('cruds.radiologyReportDetail.fields.description') }}</label>
                <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description" id="description">{{ old('description', $radiologyReportDetail->description) }}</textarea>
                @if($errors->has('description'))
                    <div class="invalid-feedback">
                        {{ $errors->first('description') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologyReportDetail.fields.description_helper') }}</span>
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