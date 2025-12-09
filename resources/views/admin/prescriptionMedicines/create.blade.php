@extends('layouts.admin')

@section('content')
<div class="card">
    <div class="card-header">
        Add Prescription Medicines
    </div>

    <div class="card-body">

        <form method="POST" action="{{ route('admin.prescription-medicines.store') }}">
            @csrf

            {{-- Prescription --}}
            <div class="form-group">
                <label for="prescription_id">Prescription *</label>
                <select name="prescription_id" class="form-control" required>
                    @foreach($prescriptions as $id => $entry)
                        <option value="{{ $id }}">{{ $entry }}</option>
                    @endforeach
                </select>
            </div>

            <hr>

            <h4>Medicines</h4>

            <div id="medicine-wrapper">

                <div class="medicine-group border p-3 mb-3">
                    <div class="form-group">
                        <label>Medicine Name *</label>
                        <input type="text" name="medicines[0][medicine_name]" class="form-control" required>
                    </div>

                    <div class="form-group">
                        <label>Dose</label>
                        <input type="text" name="medicines[0][dose]" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Frequency</label>
                        <input type="text" name="medicines[0][frequency]" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Duration</label>
                        <input type="text" name="medicines[0][duration]" class="form-control">
                    </div>

                    <div class="form-group">
                        <label>Instructions</label>
                        <textarea name="medicines[0][instructions]" class="form-control"></textarea>
                    </div>

                    <button type="button" class="btn btn-danger remove-medicine">Remove</button>
                </div>

            </div>

            <button type="button" id="add-medicine" class="btn btn-info">+ Add More Medicine</button>

            <hr>

            <button class="btn btn-primary" type="submit">Save</button>

        </form>
    </div>
</div>

@endsection

@section('scripts')
<script>
let index = 1;

document.getElementById('add-medicine').addEventListener('click', function () {

    let wrapper = document.getElementById('medicine-wrapper');

    let html = `
        <div class="medicine-group border p-3 mb-3">

            <div class="form-group">
                <label>Medicine Name *</label>
                <input type="text" name="medicines[${index}][medicine_name]" class="form-control" required>
            </div>

            <div class="form-group">
                <label>Dose</label>
                <input type="text" name="medicines[${index}][dose]" class="form-control">
            </div>

            <div class="form-group">
                <label>Frequency</label>
                <input type="text" name="medicines[${index}][frequency]" class="form-control">
            </div>

            <div class="form-group">
                <label>Duration</label>
                <input type="text" name="medicines[${index}][duration]" class="form-control">
            </div>

            <div class="form-group">
                <label>Instructions</label>
                <textarea name="medicines[${index}][instructions]" class="form-control"></textarea>
            </div>

            <button type="button" class="btn btn-danger remove-medicine">Remove</button>
        </div>
    `;

    wrapper.insertAdjacentHTML('beforeend', html);
    index++;
});

// Remove medicine group
document.addEventListener('click', function (e) {
    if (e.target.classList.contains('remove-medicine')) {
        e.target.parentElement.remove();
    }
});
</script>
@endsection
