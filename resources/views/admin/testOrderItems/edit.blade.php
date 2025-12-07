@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.testOrderItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.test-order-items.update", [$testOrderItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="test_order_id">{{ trans('cruds.testOrderItem.fields.test_order') }}</label>
                <select class="form-control select2 {{ $errors->has('test_order') ? 'is-invalid' : '' }}" name="test_order_id" id="test_order_id">
                    @foreach($test_orders as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_order_id') ? old('test_order_id') : $testOrderItem->test_order->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_order'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_order') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testOrderItem.fields.test_order_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="test_id">{{ trans('cruds.testOrderItem.fields.test') }}</label>
                <select class="form-control select2 {{ $errors->has('test') ? 'is-invalid' : '' }}" name="test_id" id="test_id">
                    @foreach($tests as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_id') ? old('test_id') : $testOrderItem->test->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testOrderItem.fields.test_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.testOrderItem.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="number" name="price" id="price" value="{{ old('price', $testOrderItem->price) }}" step="0.01">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testOrderItem.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.testOrderItem.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\TestOrderItem::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $testOrderItem->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.testOrderItem.fields.status_helper') }}</span>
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