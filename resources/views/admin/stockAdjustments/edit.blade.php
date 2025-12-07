@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.stockAdjustment.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.stock-adjustments.update", [$stockAdjustment->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="medicine_id">{{ trans('cruds.stockAdjustment.fields.medicine') }}</label>
                <select class="form-control select2 {{ $errors->has('medicine') ? 'is-invalid' : '' }}" name="medicine_id" id="medicine_id">
                    @foreach($medicines as $id => $entry)
                        <option value="{{ $id }}" {{ (old('medicine_id') ? old('medicine_id') : $stockAdjustment->medicine->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('medicine'))
                    <div class="invalid-feedback">
                        {{ $errors->first('medicine') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockAdjustment.fields.medicine_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.stockAdjustment.fields.type') }}</label>
                <select class="form-control {{ $errors->has('type') ? 'is-invalid' : '' }}" name="type" id="type">
                    <option value disabled {{ old('type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\StockAdjustment::TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('type', $stockAdjustment->type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockAdjustment.fields.type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="quantity">{{ trans('cruds.stockAdjustment.fields.quantity') }}</label>
                <input class="form-control {{ $errors->has('quantity') ? 'is-invalid' : '' }}" type="number" name="quantity" id="quantity" value="{{ old('quantity', $stockAdjustment->quantity) }}" step="1">
                @if($errors->has('quantity'))
                    <div class="invalid-feedback">
                        {{ $errors->first('quantity') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockAdjustment.fields.quantity_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="reason">{{ trans('cruds.stockAdjustment.fields.reason') }}</label>
                <textarea class="form-control {{ $errors->has('reason') ? 'is-invalid' : '' }}" name="reason" id="reason">{{ old('reason', $stockAdjustment->reason) }}</textarea>
                @if($errors->has('reason'))
                    <div class="invalid-feedback">
                        {{ $errors->first('reason') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockAdjustment.fields.reason_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="adjusted_at">{{ trans('cruds.stockAdjustment.fields.adjusted_at') }}</label>
                <input class="form-control datetime {{ $errors->has('adjusted_at') ? 'is-invalid' : '' }}" type="text" name="adjusted_at" id="adjusted_at" value="{{ old('adjusted_at', $stockAdjustment->adjusted_at) }}">
                @if($errors->has('adjusted_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('adjusted_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.stockAdjustment.fields.adjusted_at_helper') }}</span>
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