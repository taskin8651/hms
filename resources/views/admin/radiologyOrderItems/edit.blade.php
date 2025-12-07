@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.radiologyOrderItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.radiology-order-items.update", [$radiologyOrderItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="radiology_order_id">{{ trans('cruds.radiologyOrderItem.fields.radiology_order') }}</label>
                <select class="form-control select2 {{ $errors->has('radiology_order') ? 'is-invalid' : '' }}" name="radiology_order_id" id="radiology_order_id">
                    @foreach($radiology_orders as $id => $entry)
                        <option value="{{ $id }}" {{ (old('radiology_order_id') ? old('radiology_order_id') : $radiologyOrderItem->radiology_order->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('radiology_order'))
                    <div class="invalid-feedback">
                        {{ $errors->first('radiology_order') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologyOrderItem.fields.radiology_order_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="test_id">{{ trans('cruds.radiologyOrderItem.fields.test') }}</label>
                <select class="form-control select2 {{ $errors->has('test') ? 'is-invalid' : '' }}" name="test_id" id="test_id">
                    @foreach($tests as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_id') ? old('test_id') : $radiologyOrderItem->test->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologyOrderItem.fields.test_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.radiologyOrderItem.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="number" name="price" id="price" value="{{ old('price', $radiologyOrderItem->price) }}" step="0.01">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologyOrderItem.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.radiologyOrderItem.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\RadiologyOrderItem::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $radiologyOrderItem->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.radiologyOrderItem.fields.status_helper') }}</span>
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