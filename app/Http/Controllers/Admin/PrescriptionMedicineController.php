<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPrescriptionMedicineRequest;
use App\Http\Requests\StorePrescriptionMedicineRequest;
use App\Http\Requests\UpdatePrescriptionMedicineRequest;
use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PrescriptionMedicineController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('prescription_medicine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescriptionMedicines = PrescriptionMedicine::with(['prescription'])->get();

        return view('admin.prescriptionMedicines.index', compact('prescriptionMedicines'));
    }

    public function create()
    {
        abort_if(Gate::denies('prescription_medicine_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescriptions = Prescription::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.prescriptionMedicines.create', compact('prescriptions'));
    }

    public function store(StorePrescriptionMedicineRequest $request)
    {
        $prescriptionMedicine = PrescriptionMedicine::create($request->all());

        return redirect()->route('admin.prescription-medicines.index');
    }

    public function edit(PrescriptionMedicine $prescriptionMedicine)
    {
        abort_if(Gate::denies('prescription_medicine_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescriptions = Prescription::pluck('name', 'id')->prepend(trans('global.pleaseSelect'), '');

        $prescriptionMedicine->load('prescription');

        return view('admin.prescriptionMedicines.edit', compact('prescriptionMedicine', 'prescriptions'));
    }

    public function update(UpdatePrescriptionMedicineRequest $request, PrescriptionMedicine $prescriptionMedicine)
    {
        $prescriptionMedicine->update($request->all());

        return redirect()->route('admin.prescription-medicines.index');
    }

    public function show(PrescriptionMedicine $prescriptionMedicine)
    {
        abort_if(Gate::denies('prescription_medicine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescriptionMedicine->load('prescription');

        return view('admin.prescriptionMedicines.show', compact('prescriptionMedicine'));
    }

    public function destroy(PrescriptionMedicine $prescriptionMedicine)
    {
        abort_if(Gate::denies('prescription_medicine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescriptionMedicine->delete();

        return back();
    }

    public function massDestroy(MassDestroyPrescriptionMedicineRequest $request)
    {
        $prescriptionMedicines = PrescriptionMedicine::find(request('ids'));

        foreach ($prescriptionMedicines as $prescriptionMedicine) {
            $prescriptionMedicine->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
