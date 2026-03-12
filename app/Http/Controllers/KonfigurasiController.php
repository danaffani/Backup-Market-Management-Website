<?php

namespace App\Http\Controllers;

use App\Imports\GeneralImport;
use App\Models\Konfigurasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;
use App\Exports\KonfigurasiExport;


class KonfigurasiController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        $query = Konfigurasi::query();

        if ($search) {
            $query->where('name', 'like', '%' . $search . '%')
                ->orWhere('value', 'like', '%' . $search . '%');
        }

        $konfigurasis = $query->get();
        $headers = ['ID', 'Name', 'Value', 'Created By', 'Edited By', 'Actions'];
        $data = [];

        foreach ($konfigurasis as $konfigurasi) {
            $data[] = [
                $konfigurasi->id,
                $konfigurasi->name,
                $konfigurasi->value,
                optional($konfigurasi->createdBy)->name ?? 'N/A', 
                optional($konfigurasi->editedBy)->name ?? 'N/A', 
                $konfigurasi->id, 
            ];
        }

        $routePrefix = 'konfigurasi';

        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'search'));
    }


    public function create()
    {
        $routePrefix = 'konfigurasi';
        $fields = ['name', 'value']; 
        $modelName = 'konfigurasi'; 

        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string',
            'value' => 'required|string',
        ]);

        $konfigurasi = new Konfigurasi([
            'name' => $request->input('name'),
            'value' => $request->input('value'),
            'created_by' => Auth::id(), 
        ]);
        $konfigurasi->save();

        return redirect()->route('konfigurasi.index');
    }

    public function edit($id)
    {
        $datas = Konfigurasi::findOrFail($id);
        $fields = ['name', 'value']; 
        $routePrefix = 'konfigurasi';
        return view('dashboard.general.edit', compact('datas', 'fields', 'routePrefix'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'name' => 'required|string',
            'value' => 'required|string',
        ]);

        $konfigurasi = Konfigurasi::findOrFail($id);
        $konfigurasi->update([
            'name' => $request->input('name'),
            'value' => $request->input('value'),
            'edited_by' => Auth::id(), // Get the ID of the currently authenticated user
        ]);

        return redirect()->route('konfigurasi.index');
    }


    public function destroy($id)
    {
        Konfigurasi::destroy($id);
        return redirect()->route('konfigurasi.index');
    }

    public function export()
    {   
        $konfigurasis = Konfigurasi::all();
        $headings = ['ID', 'Name', 'Value', 'Created By', 'Edited By'];


        $data = $konfigurasis->map(function ($konfigurasi) {
            return [
                $konfigurasi->id,
                $konfigurasi->name,
                $konfigurasi->value,
                optional($konfigurasi->createdBy)->name, 
                optional($konfigurasi->editedBy)->name, 
            ];
        });

        return Excel::download(new GeneralExport($data, $headings), 'konfigurasis.xlsx');
    }    
    
    
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new Konfigurasi), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('konfigurasi.index');
    }
}
