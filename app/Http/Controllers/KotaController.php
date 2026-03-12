<?php

namespace App\Http\Controllers;

use App\Imports\GeneralImport;
use App\Models\Kota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;

class KotaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Kota::query();
    
        if ($search) {
            $query->where('nama', 'like', '%' . $search . '%');
        }
    
        $kotas = $query->get();
        $headers = ['ID', 'Nama', 'Actions'];
        $data = [];
    
        foreach ($kotas as $kota) {
            $data[] = [
                $kota->id,
                $kota->nama,
                $kota->id,
            ];
        }
    
        $routePrefix = 'kota';
    
        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'search'));
    }
    

    public function create()
    {
        $routePrefix = 'kota';
        $fields = ['nama'];
        $modelName = 'kota';
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName', 'relatedModels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|unique:kota,nama',
        ]);

        $kota = new Kota([
            'nama' => $request->input('nama'),
            'created_by' => Auth::id(),
        ]);
        $kota->save();

        session()->flash('success', 'Data created successfully!');

        return redirect()->route('kota.index');
    }

    public function edit($id)
    {
        $datas = Kota::findOrFail($id);
        $fields = ['nama'];
        $routePrefix = 'kota';
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.edit', compact('datas', 'routePrefix', 'fields', 'relatedModels'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|unique:kota,nama,' . $id,
        ]);

        $kota = Kota::findOrFail($id);
        $kota->update([
            'nama' => $request->input('nama'),
            'edited_by' => Auth::id(),
        ]);

        session()->flash('success', 'Data updated successfully!');

        return redirect()->route('kota.index');
    }

    public function show($id)
    {
        $kota = Kota::findOrFail($id);

        return view('dashboard.general.show', compact('kota'));
    }

    public function destroy($id)
    {
        Kota::destroy($id);
        session()->flash('success', 'Data deleted successfully!');

        return redirect()->route('kota.index');
    }

    public function export()
    {
        $kotas = Kota::all();
        $headings = ['ID', 'Nama', 'Created At', 'Updated At'];

        $data = $kotas->map(function ($kota) {
            return [
                $kota->id,
                $kota->nama,
                $kota->created_at,
                $kota->updated_at
            ];
        });

        return Excel::download(new GeneralExport($data, $headings), 'kotas.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new Kota), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('kota.index');
    }

    protected function getRelatedModels($fields)
    {
        $relatedModels = [];
        foreach ($fields as $field) {
            $relatedModels[$field] = collect(); // no related models for 'kota'
        }
        return $relatedModels;
    }
}
