<?php

namespace App\Http\Controllers\Api\V1\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StorePrescriptionMedicineRequest;
use App\Http\Requests\UpdatePrescriptionMedicineRequest;
use App\Http\Resources\Admin\PrescriptionMedicineResource;
use App\Models\PrescriptionMedicine;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PrescriptionMedicineApiController extends Controller
{
    public function index()
    {
        abort_if(Gate::denies('prescription_medicine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PrescriptionMedicineResource(PrescriptionMedicine::with(['prescription'])->get());
    }

    public function store(StorePrescriptionMedicineRequest $request)
    {
        $prescriptionMedicine = PrescriptionMedicine::create($request->all());

        return (new PrescriptionMedicineResource($prescriptionMedicine))
            ->response()
            ->setStatusCode(Response::HTTP_CREATED);
    }

    public function show(PrescriptionMedicine $prescriptionMedicine)
    {
        abort_if(Gate::denies('prescription_medicine_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return new PrescriptionMedicineResource($prescriptionMedicine->load(['prescription']));
    }

    public function update(UpdatePrescriptionMedicineRequest $request, PrescriptionMedicine $prescriptionMedicine)
    {
        $prescriptionMedicine->update($request->all());

        return (new PrescriptionMedicineResource($prescriptionMedicine))
            ->response()
            ->setStatusCode(Response::HTTP_ACCEPTED);
    }

    public function destroy(PrescriptionMedicine $prescriptionMedicine)
    {
        abort_if(Gate::denies('prescription_medicine_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $prescriptionMedicine->delete();

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
