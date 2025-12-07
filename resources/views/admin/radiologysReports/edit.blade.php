@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.radiologysReport.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.radiologys-reports.update", [$radiologysReport->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="order_item_id">{{ trans('cruds.radiologysReport.fields.order_item') }}</label>
                <select class="form-control select2 {{ $errors->has('order_item') ? 'is-invalid' : '' }}" name="order_item_id" id="order_item_id">
                    @foreach($order_items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('order_item_id') ? old('order_item_id') : $radiologysReport->order_item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('order_item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('order_item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologysReport.fields.order_item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="report_date">{{ trans('cruds.radiologysReport.fields.report_date') }}</label>
                <input class="form-control datetime {{ $errors->has('report_date') ? 'is-invalid' : '' }}" type="text" name="report_date" id="report_date" value="{{ old('report_date', $radiologysReport->report_date) }}">
                @if($errors->has('report_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('report_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologysReport.fields.report_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="radiologist_id">{{ trans('cruds.radiologysReport.fields.radiologist') }}</label>
                <select class="form-control select2 {{ $errors->has('radiologist') ? 'is-invalid' : '' }}" name="radiologist_id" id="radiologist_id">
                    @foreach($radiologists as $id => $entry)
                        <option value="{{ $id }}" {{ (old('radiologist_id') ? old('radiologist_id') : $radiologysReport->radiologist->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('radiologist'))
                    <div class="invalid-feedback">
                        {{ $errors->first('radiologist') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologysReport.fields.radiologist_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="impression">{{ trans('cruds.radiologysReport.fields.impression') }}</label>
                <textarea class="form-control {{ $errors->has('impression') ? 'is-invalid' : '' }}" name="impression" id="impression">{{ old('impression', $radiologysReport->impression) }}</textarea>
                @if($errors->has('impression'))
                    <div class="invalid-feedback">
                        {{ $errors->first('impression') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologysReport.fields.impression_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="findings">{{ trans('cruds.radiologysReport.fields.findings') }}</label>
                <textarea class="form-control {{ $errors->has('findings') ? 'is-invalid' : '' }}" name="findings" id="findings">{{ old('findings', $radiologysReport->findings) }}</textarea>
                @if($errors->has('findings'))
                    <div class="invalid-feedback">
                        {{ $errors->first('findings') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologysReport.fields.findings_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="recommendations">{{ trans('cruds.radiologysReport.fields.recommendations') }}</label>
                <textarea class="form-control {{ $errors->has('recommendations') ? 'is-invalid' : '' }}" name="recommendations" id="recommendations">{{ old('recommendations', $radiologysReport->recommendations) }}</textarea>
                @if($errors->has('recommendations'))
                    <div class="invalid-feedback">
                        {{ $errors->first('recommendations') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologysReport.fields.recommendations_helper') }}</span>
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