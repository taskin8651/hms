<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyMedicineCategoryRequest;
use App\Http\Requests\StoreMedicineCategoryRequest;
use App\Http\Requests\UpdateMedicineCategoryRequest;
use App\Models\MedicineCategory;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class MedicineCategoryController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('medicine_category_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $medicineCategories = MedicineCategory::all();

        return view('admin.medicineCategories.index', compact('medicineCategories'));
    }

    public function create()
    {
        abort_if(Gate::denies('medicine_category_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.medicineCategories.create');
    }

    public function store(StoreMedicineCategoryRequest $request)
    {
        $medicineCategory = MedicineCategory::create($request->all());

        return redirect()->route('admin.medicine-categories.index');
    }

    public function edit(MedicineCategory $medicineCategory)
    {
        abort_if(Gate::denies('medicine_category_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.medicineCategories.edit', compact('medicineCategory'));
    }

    public function update(UpdateMedicineCategoryRequest $request, MedicineCategory $medicineCategory)
    {
        $medicineCategory->update($request->all());

        return redirect()->route('admin.medicine-categories.index');
    }

    public function show(MedicineCategory $medicineCategory)
    {
        abort_if(Gate::denies('medicine_category_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        return view('admin.medicineCategories.show', compact('medicineCategory'));
    }

    public function destroy(MedicineCategory $medicineCategory)
    {
        abort_if(Gate::denies('medicine_category_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $medicineCategory->delete();

        return back();
    }

    public function massDestroy(MassDestroyMedicineCategoryRequest $request)
    {
        $medicineCategories = MedicineCategory::find(request('ids'));

        foreach ($medicineCategories as $medicineCategory) {
            $medicineCategory->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
