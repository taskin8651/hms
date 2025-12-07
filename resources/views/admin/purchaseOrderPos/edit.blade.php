@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.purchaseOrderPo.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.purchase-order-pos.update", [$purchaseOrderPo->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="supplier_id">{{ trans('cruds.purchaseOrderPo.fields.supplier') }}</label>
                <select class="form-control select2 {{ $errors->has('supplier') ? 'is-invalid' : '' }}" name="supplier_id" id="supplier_id">
                    @foreach($suppliers as $id => $entry)
                        <option value="{{ $id }}" {{ (old('supplier_id') ? old('supplier_id') : $purchaseOrderPo->supplier->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('supplier'))
                    <div class="invalid-feedback">
                        {{ $errors->first('supplier') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseOrderPo.fields.supplier_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="order_date">{{ trans('cruds.purchaseOrderPo.fields.order_date') }}</label>
                <input class="form-control datetime {{ $errors->has('order_date') ? 'is-invalid' : '' }}" type="text" name="order_date" id="order_date" value="{{ old('order_date', $purchaseOrderPo->order_date) }}">
                @if($errors->has('order_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('order_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseOrderPo.fields.order_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="expected_date">{{ trans('cruds.purchaseOrderPo.fields.expected_date') }}</label>
                <input class="form-control datetime {{ $errors->has('expected_date') ? 'is-invalid' : '' }}" type="text" name="expected_date" id="expected_date" value="{{ old('expected_date', $purchaseOrderPo->expected_date) }}">
                @if($errors->has('expected_date'))
                    <div class="invalid-feedback">
                        {{ $errors->first('expected_date') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseOrderPo.fields.expected_date_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.purchaseOrderPo.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\PurchaseOrderPo::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $purchaseOrderPo->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseOrderPo.fields.status_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="remarks">{{ trans('cruds.purchaseOrderPo.fields.remarks') }}</label>
                <textarea class="form-control {{ $errors->has('remarks') ? 'is-invalid' : '' }}" name="remarks" id="remarks">{{ old('remarks', $purchaseOrderPo->remarks) }}</textarea>
                @if($errors->has('remarks'))
                    <div class="invalid-feedback">
                        {{ $errors->first('remarks') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.purchaseOrderPo.fields.remarks_helper') }}</span>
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