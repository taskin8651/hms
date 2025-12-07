@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.testResultEntry.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.test-result-entries.update", [$testResultEntry->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="test_order_item_id">{{ trans('cruds.testResultEntry.fields.test_order_item') }}</label>
                <select class="form-control select2 {{ $errors->has('test_order_item') ? 'is-invalid' : '' }}" name="test_order_item_id" id="test_order_item_id">
                    @foreach($test_order_items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_order_item_id') ? old('test_order_item_id') : $testResultEntry->test_order_item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_order_item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_order_item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testResultEntry.fields.test_order_item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="result_date">{{ trans('cruds.testResultEntry.fields.result_date') }}</label>
                <input class="form-control date {{ $errors->has('result_date') ? 'is-invalid' : '' }}" type="text" name="result_date" id="result_date" value="{{ old('result_date', $testResultEntry->result_date) }}">
                @if($errors->has('result_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('result_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testResultEntry.fields.result_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="notes">{{ trans('cruds.testResultEntry.fields.notes') }}</label>
                <textarea class="form-control {{ $errors->has('notes') ? 'is-invalid' : '' }}" name="notes" id="notes">{{ old('notes', $testResultEntry->notes) }}</textarea>
                @if($errors->has('notes'))
                    <div class="invalid-feedback">
                        {{ $errors->first('notes') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testResultEntry.fields.notes_helper') }}</span>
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