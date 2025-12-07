@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.medicine.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.medicines.update", [$medicine->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="category_id">{{ trans('cruds.medicine.fields.category') }}</label>
                <select class="form-control select2 {{ $errors->has('category') ? 'is-invalid' : '' }}" name="category_id" id="category_id">
                    @foreach($categories as $id => $entry)
                        <option value="{{ $id }}" {{ (old('category_id') ? old('category_id') : $medicine->category->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('category'))
                    <div class="invalid-feedback">
                        {{ $errors->first('category') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.category_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="name">{{ trans('cruds.medicine.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $medicine->name) }}">
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.medicine.fields.medicine_type') }}</label>
                <select class="form-control {{ $errors->has('medicine_type') ? 'is-invalid' : '' }}" name="medicine_type" id="medicine_type">
                    <option value disabled {{ old('medicine_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\Medicine::MEDICINE_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('medicine_type', $medicine->medicine_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('medicine_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('medicine_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.medicine_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="strength">{{ trans('cruds.medicine.fields.strength') }}</label>
                <input class="form-control {{ $errors->has('strength') ? 'is-invalid' : '' }}" type="text" name="strength" id="strength" value="{{ old('strength', $medicine->strength) }}">
                @if($errors->has('strength'))
                    <div class="invalid-feedback">
                        {{ $errors->first('strength') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.strength_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.medicine.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="text" name="price" id="price" value="{{ old('price', $medicine->price) }}">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="stock">{{ trans('cruds.medicine.fields.stock') }}</label>
                <input class="form-control {{ $errors->has('stock') ? 'is-invalid' : '' }}" type="number" name="stock" id="stock" value="{{ old('stock', $medicine->stock) }}" step="1">
                @if($errors->has('stock'))
                    <div class="invalid-feedback">
                        {{ $errors->first('stock') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.stock_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="reorder_level">{{ trans('cruds.medicine.fields.reorder_level') }}</label>
                <input class="form-control {{ $errors->has('reorder_level') ? 'is-invalid' : '' }}" type="number" name="reorder_level" id="reorder_level" value="{{ old('reorder_level', $medicine->reorder_level) }}" step="1">
                @if($errors->has('reorder_level'))
                    <div class="invalid-feedback">
                        {{ $errors->first('reorder_level') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.reorder_level_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.medicine.fields.status') }}</label>
                <select class="form-control {{ $errors->has('status') ? 'is-invalid' : '' }}" name="status" id="status">
                    <option value disabled {{ old('status', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\Medicine::STATUS_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('status', $medicine->status) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('status'))
                    <div class="invalid-feedback">
                        {{ $errors->first('status') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.medicine.fields.status_helper') }}</span>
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