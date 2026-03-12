<?php

namespace App\Http\Controllers;

use App\Imports\GeneralImport;
use App\Models\LocalAdmin;
use App\Models\Pasar;
use App\Models\Pengelola;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;

class PengelolaController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        $query = Pengelola::query();

        if ($search) {
            $query->whereHas('admin', function($q) use ($search) {
                $q->where('name', 'like', '%' . $search . '%');
            })->orWhereHas('pasar', function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%');
            });
        }

        $pengelolas = $query->get();

        $headers = ['ID', 'Admin', 'Pasar', 'Created By', 'Edited By', 'Actions'];
        $data = [];

        foreach ($pengelolas as $pengelola) {
            $data[] = [
                $pengelola->id,
                optional($pengelola->admin)->name ?? 'N/A',
                optional($pengelola->pasar)->nama ?? 'N/A',
                optional($pengelola->createdBy)->name ?? 'N/A',
                optional($pengelola->editedBy)->name ?? 'N/A',
                $pengelola->id,
            ];
        }

        $routePrefix = 'pengelola';

        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'search'));
    }

    public function create()
    {
        $routePrefix = 'pengelola'; 
        $fields = ['id_admin', 'id_pasar']; 
        $modelName = 'pengelola'; 

        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName', 'relatedModels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'id_admin' => 'required|exists:local_admin,id',
            'id_pasar' => 'required|exists:pasar,id',
        ]);

        
        $admin_post = [
            'id_admin' =>(int) $request->input('id_admin'),
            'id_pasar' =>(int) $request->input('id_pasar'),
            'created_by' => Auth::id(), 
        ];
        
        // dd($admin_post);

        $kotaPasarId = Pasar::where('id', $request->input('id_pasar'))->first()->kota;
        $localAdminKotaId = LocalAdmin::where('id', $request->input('id_admin'))->first()->kota->id;

        if ($kotaPasarId != $localAdminKotaId) {
            session()->flash('error', 'Kota pasar harus sama dengan kota admin!');
            return redirect()->route('pengelola.index');
        }

        $pengelola = new Pengelola([
            'id_admin' =>(int) $request->input('id_admin'),
            'id_pasar' =>(int) $request->input('id_pasar'),
            'created_by' => Auth::id(), 
        ]);
        $pengelola->save();

        session()->flash('success', 'Data created successfully!');

        return redirect()->route('pengelola.index');
    }
    public function edit($id)
    {
        $datas = Pengelola::findOrFail($id);
        $routePrefix = 'pengelola';
        $fields = ['id_admin', 'id_pasar']; 
    
        // Dynamically fetch related models
        $relatedModels = $this->getRelatedModels($fields);
        session()->flash('success', 'Data updated successfully!');
    
        return view('dashboard.general.edit', compact('datas', 'routePrefix', 'fields', 'relatedModels'));
    }
    
    // Helper function to fetch related model data

    protected function getRelatedModels($fields)
    {
        $relatedModels = [];
        foreach ($fields as $field) {
            $relatedModels[$field] = match ($field) {
                'id_admin' => \App\Models\LocalAdmin::all()->pluck('name', 'id'),
                'id_pasar' => \App\Models\Pasar::all()->pluck('nama', 'id'),
                default => collect(),
            };
        }
        return $relatedModels;
    }
    public function update(Request $request, $id)
    {
        $request->validate([
            'id_admin' => 'required|exists:local_admin,id',
            'id_pasar' => 'required|exists:pasar,id',
        ]);

        $pengelola = Pengelola::findOrFail($id);
        $pengelola->update([
            'id_admin' => $request->input('id_admin'),
            'id_pasar' => $request->input('id_pasar'),
            'edited_by' => Auth::id(), 
        ]);

        session()->flash('success', 'Data updated successfully!');

        return redirect()->route('pengelola.index');
    }


    public function destroy($id)
    {
        Pengelola::destroy($id);

        session()->flash('success', 'Data deleted successfully!');

        return redirect()->route('pengelola.index');
    }

    public function export()
    {   
        $pengelolas = Pengelola::all();
        $headings = ['ID', 'Admin', 'Pasar', 'Created By', 'Edited By', 'Actions'];

        $data = $pengelolas->map(function ($pengelola) {
            return [
                $pengelola->id,
                optional($pengelola->admin)->name ?? 'N/A',
                optional($pengelola->pasar)->nama ?? 'N/A',
                optional($pengelola->createdBy)->name ?? 'N/A',
                optional($pengelola->editedBy)->name ?? 'N/A',
                $pengelola->id, 
            ];
        });

        return Excel::download(new GeneralExport($data, $headings), 'pengelola.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new Pengelola), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('pengelola.index');
    }
}
