@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.labTest.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.lab-tests.update", [$labTest->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="category_id">{{ trans('cruds.labTest.fields.category') }}</label>
                <select class="form-control select2 {{ $errors->has('category') ? 'is-invalid' : '' }}" name="category_id" id="category_id">
                    @foreach($categories as $id => $entry)
                        <option value="{{ $id }}" {{ (old('category_id') ? old('category_id') : $labTest->category->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('category'))
                    <div class="invalid-feedback">
                        {{ $errors->first('category') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labTest.fields.category_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="name">{{ trans('cruds.labTest.fields.name') }}</label>
                <input class="form-control {{ $errors->has('name') ? 'is-invalid' : '' }}" type="text" name="name" id="name" value="{{ old('name', $labTest->name) }}">
                @if($errors->has('name'))
                    <div class="invalid-feedback">
                        {{ $errors->first('name') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labTest.fields.name_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="code">{{ trans('cruds.labTest.fields.code') }}</label>
                <input class="form-control {{ $errors->has('code') ? 'is-invalid' : '' }}" type="text" name="code" id="code" value="{{ old('code', $labTest->code) }}">
                @if($errors->has('code'))
                    <div class="invalid-feedback">
                        {{ $errors->first('code') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labTest.fields.code_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="price">{{ trans('cruds.labTest.fields.price') }}</label>
                <input class="form-control {{ $errors->has('price') ? 'is-invalid' : '' }}" type="number" name="price" id="price" value="{{ old('price', $labTest->price) }}" step="0.01">
                @if($errors->has('price'))
                    <div class="invalid-feedback">
                        {{ $errors->first('price') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labTest.fields.price_helper') }}</span>
            </div>
            <div class="form-group">
                <label>{{ trans('cruds.labTest.fields.sample_type') }}</label>
                <select class="form-control {{ $errors->has('sample_type') ? 'is-invalid' : '' }}" name="sample_type" id="sample_type">
                    <option value disabled {{ old('sample_type', null) === null ? 'selected' : '' }}>{{ trans('global.pleaseSelect') }}</option>
                    @foreach(App\Models\LabTest::SAMPLE_TYPE_SELECT as $key => $label)
                        <option value="{{ $key }}" {{ old('sample_type', $labTest->sample_type) === (string) $key ? 'selected' : '' }}>{{ $label }}</option>
                    @endforeach
                </select>
                @if($errors->has('sample_type'))
                    <div class="invalid-feedback">
                        {{ $errors->first('sample_type') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labTest.fields.sample_type_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="instructions">{{ trans('cruds.labTest.fields.instructions') }}</label>
                <textarea class="form-control {{ $errors->has('instructions') ? 'is-invalid' : '' }}" name="instructions" id="instructions">{{ old('instructions', $labTest->instructions) }}</textarea>
                @if($errors->has('instructions'))
                    <div class="invalid-feedback">
                        {{ $errors->first('instructions') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.labTest.fields.instructions_helper') }}</span>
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