<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyPrescriptionMedicineRequest;
use App\Http\Requests\StorePrescriptionMedicineRequest;
use App\Http\Requests\UpdatePrescriptionMedicineRequest;
use App\Models\Prescription;
use App\Models\PrescriptionMedicine;
use Illuminate\Support\Facades\DB;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class PrescriptionMedicineController extends Controller
{
    use CsvImportTrait;

   public function index()
{
    abort_if(Gate::denies('prescription_medicine_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    // Prescription के साथ visit और patient भी eager load करें
    $prescriptionMedicines = PrescriptionMedicine::with(['prescription.visit.patient'])->get();

    return view('admin.prescriptionMedicines.index', compact('prescriptionMedicines'));
}



  public function create()
{
    abort_if(Gate::denies('prescription_medicine_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

    $prescriptions = Prescription::with(['visit.patient'])
        ->get()
        ->mapWithKeys(function ($prescription) {

            $visit   = $prescription->visit;
            $patient = $visit?->patient;

            $patientUid  = $patient->patient_uid ?? 'No UID';
            $patientName = $patient->first_name ?? 'No Patient';
            $visitDate   = $visit->visit_date ?? 'No Date';
            $prescriptionName = $prescription->name ?? 'No Name';

            return [
                $prescription->id => "{$patientUid} — {$patientName} — {$visitDate} — {$prescriptionName}"
            ];
        })
        ->prepend(trans('global.pleaseSelect'), '');

    return view('admin.prescriptionMedicines.create', compact('prescriptions'));
}

public function store(StorePrescriptionMedicineRequest $request)
{
    $prescriptionId = $request->prescription_id;

    // 1️⃣ Pivot table me save (har medicine alag row me)
    foreach ($request->medicines as $medicine) {
        DB::table('prescription_medicine_pivot')->insert([
            'prescription_id' => $prescriptionId,
            'medicine_name'   => $medicine['medicine_name'],
            'dose'            => $medicine['dose'],
            'frequency'       => $medicine['frequency'],
            'duration'        => $medicine['duration'],
            'instructions'    => $medicine['instructions'],
            'created_at'      => now(),
            'updated_at'      => now(),
        ]);
    }

    // 2️⃣ Purani table me ek hi row me JSON ke roop me save
    $medicinesJson = json_encode($request->medicines);
    // dd($medicinesJson);

    // Check if row already exists for this prescription
    $existing = PrescriptionMedicine::where('prescription_id', $prescriptionId)->first();
    // dd($existing);

    if ($existing) {
        $existing->update([
            'prescription_id' => $prescriptionId,
            'medicines_json' => $medicinesJson,
        ]);
        // dd(['prescription_id' => $prescriptionId,
        //     'medicines_json'  => $medicinesJson,]);
    } else {
        PrescriptionMedicine::create([
            'prescription_id' => $prescriptionId,
            'medicines_json'  => $medicinesJson,
        ]);
        // dd(['prescription_id' => $prescriptionId,
        //     'medicines_json'  => $medicinesJson,]); 
    }
    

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
