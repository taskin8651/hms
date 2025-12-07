<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Controllers\Traits\CsvImportTrait;
use App\Http\Requests\MassDestroyBedRequest;
use App\Http\Requests\StoreBedRequest;
use App\Http\Requests\UpdateBedRequest;
use App\Models\Bed;
use App\Models\Room;
use Gate;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class BedController extends Controller
{
    use CsvImportTrait;

    public function index()
    {
        abort_if(Gate::denies('bed_access'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $beds = Bed::with(['room'])->get();

        return view('admin.beds.index', compact('beds'));
    }

    public function create()
    {
        abort_if(Gate::denies('bed_create'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $rooms = Room::pluck('room_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        return view('admin.beds.create', compact('rooms'));
    }

    public function store(StoreBedRequest $request)
    {
        $bed = Bed::create($request->all());

        return redirect()->route('admin.beds.index');
    }

    public function edit(Bed $bed)
    {
        abort_if(Gate::denies('bed_edit'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $rooms = Room::pluck('room_number', 'id')->prepend(trans('global.pleaseSelect'), '');

        $bed->load('room');

        return view('admin.beds.edit', compact('bed', 'rooms'));
    }

    public function update(UpdateBedRequest $request, Bed $bed)
    {
        $bed->update($request->all());

        return redirect()->route('admin.beds.index');
    }

    public function show(Bed $bed)
    {
        abort_if(Gate::denies('bed_show'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bed->load('room');

        return view('admin.beds.show', compact('bed'));
    }

    public function destroy(Bed $bed)
    {
        abort_if(Gate::denies('bed_delete'), Response::HTTP_FORBIDDEN, '403 Forbidden');

        $bed->delete();

        return back();
    }

    public function massDestroy(MassDestroyBedRequest $request)
    {
        $beds = Bed::find(request('ids'));

        foreach ($beds as $bed) {
            $bed->delete();
        }

        return response(null, Response::HTTP_NO_CONTENT);
    }
}
