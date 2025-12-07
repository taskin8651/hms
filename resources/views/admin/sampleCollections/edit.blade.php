@extends('layouts.admin')
@section('content')

<div class="card">
    <div class="card-header">
        {{ trans('global.edit') }} {{ trans('cruds.sampleCollection.title_singular') }}
    </div>

    <div class="card-body">
        <form method="POST" action="{{ route("admin.sample-collections.update", [$sampleCollection->id]) }}" enctype="multipart/form-data">
            @method('PUT')
            @csrf
            <div class="form-group">
                <label for="test_order_item_id">{{ trans('cruds.sampleCollection.fields.test_order_item') }}</label>
                <select class="form-control select2 {{ $errors->has('test_order_item') ? 'is-invalid' : '' }}" name="test_order_item_id" id="test_order_item_id">
                    @foreach($test_order_items as $id => $entry)
                        <option value="{{ $id }}" {{ (old('test_order_item_id') ? old('test_order_item_id') : $sampleCollection->test_order_item->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('test_order_item'))
                    <div class="invalid-feedback">
                        {{ $errors->first('test_order_item') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.sampleCollection.fields.test_order_item_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="collected_by_id">{{ trans('cruds.sampleCollection.fields.collected_by') }}</label>
                <select class="form-control select2 {{ $errors->has('collected_by') ? 'is-invalid' : '' }}" name="collected_by_id" id="collected_by_id">
                    @foreach($collected_bies as $id => $entry)
                        <option value="{{ $id }}" {{ (old('collected_by_id') ? old('collected_by_id') : $sampleCollection->collected_by->id ?? '') == $id ? 'selected' : '' }}>{{ $entry }}</option>
                    @endforeach
                </select>
                @if($errors->has('collected_by'))
                    <div class="invalid-feedback">
                        {{ $errors->first('collected_by') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.sampleCollection.fields.collected_by_helper') }}</span>
            </div>
            <div class="form-group">
                <label for="collected_at">{{ trans('cruds.sampleCollection.fields.collected_at') }}</label>
                <input class="form-control datetime {{ $errors->has('collected_at') ? 'is-invalid' : '' }}" type="text" name="collected_at" id="collected_at" value="{{ old('collected_at', $sampleCollection->collected_at) }}">
                @if($errors->has('collected_at'))
                    <div class="invalid-feedback">
                        {{ $errors->first('collected_at') }}
                    </div>
                @endif
                <span class="help-block">{{ trans('cruds.sampleCollection.fields.collected_at_helper') }}</span>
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