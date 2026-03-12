<?php

namespace App\Http\Controllers;

use App\Models\Kota;
use App\Models\LocalAdmin;
use App\Models\Pemilik;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;
use App\Imports\GeneralImport;


class PemilikController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->input('search');
        
        if (Auth::guard('local_admin')->check()) {
            $localAdmin = Auth::guard('local_admin')->user();
            $query = Pemilik::where('kota', $localAdmin->kota->id);
        } else {
            $query = Pemilik::query();
        }
    
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'LIKE', "%$search%")
                  ->orWhere('alamat', 'LIKE', "%$search%")
                  ->orWhere('nik', 'LIKE', "%$search%")
                  ->orWhere('no_wa', 'LIKE', "%$search%")
                  ->orWhere('no_telp', 'LIKE', "%$search%");
            });
        }
    
        $pemiliks = $query->get();
        
        $headers = ['ID', 'Nama', 'Alamat', 'Kota', 'NIK', 'No WA', 'No Telp', 'Created By', 'Edited By', 'Actions'];
        $data = [];
    
        foreach ($pemiliks as $pemilik) {
            $kota = Kota::where('id', $pemilik->kota)->first();
            $createdById =  $pemilik->created_by;
            $editedById =  $pemilik->edited_by;
            $isSuperCreated = $pemilik->created_by_superadmin;
            if ($isSuperCreated) {
                $createdBy = User::where('id', $createdById)->first()->name;
            } else {
                $createdBy = LocalAdmin::where('id', $createdById)->first()->name;
            }
            $isSuperEdited = $pemilik->edited_by;
            
            // if ($pemilik->id == 12) {
            //     dd($isSuperEdited);
            // }
            $editedBy = null;
            if (!is_null($isSuperEdited)){
                if ($pemilik->edited_by_superadmin) {
                    $editedBy = User::where('id', $editedById)->first()->name;
                } else {
                    $editedBy = LocalAdmin::where('id', $editedById)->first()->name;
                }
            }
            
        
            $data[] = [
                $pemilik->id,
                $pemilik->nama,
                $pemilik->alamat,
                $kota->nama,
                $pemilik->nik,
                $pemilik->no_wa,
                $pemilik->no_telp,
                $createdBy,
                $editedBy ?? 'N/A',
                // optional($pemilik->edited_by)->name ?? 'N/A',
                $pemilik->id,
            ];
        }
    
        $routePrefix = 'pemilik';
    
        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'search'));
    }
    

    public function create()
    {
        $routePrefix = 'pemilik'; 
        $fields = ['nama', 'alamat', 'kota', 'nik', 'no_wa', 'no_telp']; 
        $modelName = 'pemilik'; 

        $relatedModels = $this->getRelatedModels($fields);

    
        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName', 'relatedModels'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'kota' => 'required|string',
            'nik' => 'required|string',
            'no_wa' => 'required|string',
            'no_telp' => 'required|string',
        ]);

        
        if (Auth::guard('local_admin')->check()) {
            $created_by_id = Auth::guard('local_admin')->user()->id;
            $created_by_superadmin = false;
        } else {
            $created_by_id = Auth::id();
            $created_by_superadmin = true;
        }

        $pemilik = new Pemilik([
            'nama' => $request->input('nama'),
            'alamat' => $request->input('alamat'),
            'nik' => $request->input('nik'),
            'kota' => $request->input('kota'),
            'no_wa' => $request->input('no_wa'),
            'no_telp' => $request->input('no_telp'),
            'created_by' => $created_by_id, 
            'created_by_superadmin' => $created_by_superadmin
        ]);

        // $pemilik->created_by_type = get_class($created_by_id); 
        // dd($created_by_id);

        $pemilik->save();

        session()->flash('success', 'Data created successfully!');

        return redirect()->route('pemilik.index');
    }

    public function edit($id)
    {
        $datas = Pemilik::findOrFail($id);
        $fields = ['nama', 'alamat', 'kota', 'nik', 'no_wa', 'no_telp']; 
        $routePrefix = 'pemilik';

        $relatedModels = $this->getRelatedModels($fields);
        session()->flash('success', 'Data updated successfully!');
    
        return view('dashboard.general.edit', compact('datas', 'routePrefix', 'fields', 'relatedModels'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'kota' => 'required|exists:kota,id',
            'nik' => 'required|string',
            'no_wa' => 'required|string',
            'no_telp' => 'required|string',
        ]);

        
        if (Auth::guard('local_admin')->check()) {
            $edited_by_id = Auth::guard('local_admin')->user()->id;
            $edited_by_superadmin = 0;
        } else {
            $edited_by_id = Auth::id();
            $edited_by_superadmin = 1;
        }

        // dd($edited_by_superadmin);


        $pemilik = Pemilik::findOrFail($id);
        $pemilik->update([
            'nama' => $request->input('nama'),
            'alamat' => $request->input('alamat'),
            'kota' => $request->input('kota'),
            'nik' => $request->input('nik'),
            'no_wa' => $request->input('no_wa'),
            'no_telp' => $request->input('no_telp'),
            'edited_by' => $edited_by_id, 
            'edited_by_superadmin' => $edited_by_superadmin, 
        ]);

        session()->flash('success', 'Data updated successfully!');

        return redirect()->route('pemilik.index');
    }

    public function export()
    {   
        $pemiliks = Pemilik::all();
        $headings = ['ID', 'Nama', 'Alamat', 'NIK', 'No WA', 'No Telp', 'Created By', 'Edited By', 'Created At', 'Updated At'];
        $data = [];

        $data = $pemiliks->map(function ($pemilik) {
            return [
                $pemilik->id,
                $pemilik->nama,
                $pemilik->alamat,
                "'" . $pemilik->nik,
                $pemilik->no_wa,
                $pemilik->no_telp,
                optional($pemilik->createdBy)->name ?? 'N/A',
                optional($pemilik->editedBy)->name ?? 'N/A',
                $pemilik->created_at,
                $pemilik->updated_at
            ];
        });


        return Excel::download(new GeneralExport($data, $headings), 'pemiiliks.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new Pemilik), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('pemilik.index');
    }

    protected function getRelatedModels($fields)
    {
        $relatedModels = [];
        if (Auth::guard('local_admin')->check() ) {
            $localAdminKotaId = Auth::guard('local_admin')->user()->kota->id;
            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'kota' => Kota::where('id', $localAdminKotaId)->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        } else {
            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'kota' => Kota::all()->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        }
        return $relatedModels;
    }


    public function destroy($id)
    {
        Pemilik::destroy($id);

        session()->flash('success', 'Data deleted successfully!');

        return redirect()->route('pemilik.index');
    }
}
