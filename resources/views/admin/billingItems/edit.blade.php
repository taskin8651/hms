@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.billingItem.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.billing-items.update", [$billingItem->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="name">{{ trans('cruds.billingItem.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $billingItem->name) }}">
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.billingItem.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="description">{{ trans('cruds.billingItem.fields.description') }}</label>
                <textarea class="form-control {{ $errors->has('description') ? 'is-invalid' : '' }}" name="description" id="description">{{ old('description', $billingItem->description) }}</textarea>
                @if($errors->has('description'))
                    <div class="invalid-feedback">
                        {{ $errors->first('description') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.billingItem.fields.description_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.billingItem.fields.charge_type') }}</label>
                <select class="form-control {{ $errors->has('charge_type') ? 'is-invalid' : '' }}" name="charge_type" id="charge_type">
                    <option value disabled {{ old('charge_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\BillingItem::CHARGE_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('charge_type', $billingItem->charge_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('charge_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('charge_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.billingItem.fields.charge_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.billingItem.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="number" name="price" id="price" value="{{ old('price', $billingItem->price) }}" step="0.01">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.billingItem.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.billingItem.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\BillingItem::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $billingItem->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.billingItem.fields.status_helper') }}</span>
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