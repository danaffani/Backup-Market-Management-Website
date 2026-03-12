<?php

namespace App\Http\Controllers;

use App\Imports\GeneralImport;
use App\Models\Kota;
use App\Models\LocalAdmin;
use App\Models\Pasar;
use App\Models\RiwayatIuran;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;

class RiwayatIuranController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');

        if (Auth::guard('local_admin')->check()) {
            $localAdmin = Auth::guard('local_admin')->user();
            $kotaId = $localAdmin->kota->id;
            $pasars = Pasar::where('kota', $kotaId)->pluck('id');
            $tenants = Tenant::whereIn('id_pasar', $pasars)->pluck('id');
            // dd($tenants);
            $query = RiwayatIuran::whereIn('id_tenant', $tenants);
        } else {
            $query = RiwayatIuran::query();
        }
        

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('tenant', function($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })->orWhere('tahun_bulan', 'like', '%' . $search . '%')
                  ->orWhere('jml_bayar', 'like', '%' . $search . '%')
                  ->orWhere('tgl_bayar', 'like', '%' . $search . '%');
            });
        }

        $riwayatIurans = $query->get();
        $headers = ['ID', 'Tenant', 'Tahun Bulan', 'Jumlah Bayar', 'Tanggal Bayar', 'Created By', 'Edited By', 'Actions'];
        $data = [];

        foreach ($riwayatIurans as $riwayatIuran) {
            $createdById =  $riwayatIuran->created_by;
            $editedById =  $riwayatIuran->edited_by;
            $isSuperCreated = $riwayatIuran->created_by_superadmin;
            if ($isSuperCreated) {
                $createdBy = User::where('id', $createdById)->first()->name;
            } else {
                $createdBy = LocalAdmin::where('id', $createdById)->first()->name;
            }
            $isSuperEdited = $riwayatIuran->edited_by;
            
            // if ($riwayatIuran->id == 12) {
            //     dd($isSuperEdited);
            // }
            $editedBy = null;
            if (!is_null($isSuperEdited)){
                if ($riwayatIuran->edited_by_superadmin) {
                    $editedBy = User::where('id', $editedById)->first()->name;
                } else {
                    $editedBy = LocalAdmin::where('id', $editedById)->first()->name;
                }
            }

            $data[] = [
                $riwayatIuran->id,
                optional($riwayatIuran->tenant)->nama ?? 'N/A',
                $riwayatIuran->tahun_bulan,
                $riwayatIuran->jml_bayar,
                $riwayatIuran->tgl_bayar,
                $createdBy,
                $editedBy ?? 'N/A',
                $riwayatIuran->id, // Pass the ID for action links
            ];
        }

        $routePrefix = 'riwayatIuran';

        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'search'));
    }

    public function create()
    {
        $routePrefix = 'riwayatIuran'; 
        $fields = ['id_tenant', 'tahun_bulan', 'jml_bayar', 'tgl_bayar']; 
        $modelName = 'riwayatIuran';

        // Dynamically fetch related models
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName', 'relatedModels'));
    }

    protected function getRelatedModels($fields)
    {
        $relatedModels = [];
        if (Auth::guard('local_admin')->check() ) {
            $localAdminKotaId = Auth::guard('local_admin')->user()->kota->id;
            $pasars = Pasar::where('kota', $localAdminKotaId)->pluck('id');
            // dd(Tenant::whereIn('id_pasar', $pasars)->pluck('nama', 'id'));

            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'kota' => Kota::where('id', $localAdminKotaId)->pluck('nama', 'id'),
                    'id_tenant' => Tenant::whereIn('id_pasar', $pasars)->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        } else {
            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'kota' => Kota::all()->pluck('nama', 'id'),
                    'id_tenant' => Tenant::all()->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        }
        return $relatedModels;
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'id_tenant' => 'required|exists:tenant,id',
            'tahun_bulan' => 'required|string',
            'jml_bayar' => 'required|numeric',
            'tgl_bayar' => 'required|date',
        ]);

         
        if (Auth::guard('local_admin')->check()) {
            $created_by_id = Auth::guard('local_admin')->user()->id;
            $created_by_superadmin = false;
        } else {
            $created_by_id = Auth::id();
            $created_by_superadmin = true;
        }


        $riwayatIuran = new RiwayatIuran([
            'id_tenant' => $request->input('id_tenant'),
            'tahun_bulan' => $request->input('tahun_bulan'),
            'jml_bayar' => $request->input('jml_bayar'),
            'tgl_bayar' => $request->input('tgl_bayar'),
            'created_by' => $created_by_id, 
            'created_by_superadmin' => $created_by_superadmin
        ]);
        $riwayatIuran->save();
        session()->flash('success', 'Data created successfully!');

        return redirect()->route('riwayatIuran.index');
    }

    public function edit($id)
    {
        $datas = RiwayatIuran::findOrFail($id);
        $routePrefix = 'riwayatIuran';
        $fields = ['id_tenant', 'tahun_bulan', 'jml_bayar', 'tgl_bayar']; 

        // Dynamically fetch related models
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.edit', compact('datas', 'routePrefix', 'fields', 'relatedModels'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_tenant' => 'required|exists:tenant,id',
            'tahun_bulan' => 'required|string',
            'jml_bayar' => 'required|numeric',
            'tgl_bayar' => 'required|date',
        ]);

        if (Auth::guard('local_admin')->check()) {
            $edited_by_id = Auth::guard('local_admin')->user()->id;
            $edited_by_superadmin = 0;
        } else {
            $edited_by_id = Auth::id();
            $edited_by_superadmin = 1;
        }

        $riwayatIuran = RiwayatIuran::findOrFail($id);
        $riwayatIuran->update([
            'id_tenant' => $request->input('id_tenant'),
            'tahun_bulan' => $request->input('tahun_bulan'),
            'jml_bayar' => $request->input('jml_bayar'),
            'tgl_bayar' => $request->input('tgl_bayar'),
            'edited_by' => $edited_by_id, 
            'edited_by_superadmin' => $edited_by_superadmin, 
        ]);

        session()->flash('success', 'Data updated successfully!');


        return redirect()->route('riwayatIuran.index');
    }

    public function destroy($id)
    {
        RiwayatIuran::destroy($id);
        session()->flash('success', 'Data deleted successfully!');

        return redirect()->route('riwayatIuran.index');
    }

    // Helper function to fetch related model data
    public function export()
    {
        $riwayatIurans = RiwayatIuran::all();
        $headings = ['ID', 'Tenant', 'Tahun Bulan', 'Jumlah Bayar', 'Tanggal Bayar', 'Created By', 'Edited By', 'Actions'];

        $data = $riwayatIurans->map(function ($riwayatIuran) {
            return [
                $riwayatIuran->id,
                optional($riwayatIuran->tenant)->nama ?? 'N/A',
                $riwayatIuran->tahun_bulan,
                $riwayatIuran->jml_bayar,
                $riwayatIuran->tgl_bayar,
                optional($riwayatIuran->createdBy)->name ?? 'N/A',
                optional($riwayatIuran->editedBy)->name ?? 'N/A',
                $riwayatIuran->id, 
            ];
        });

        return Excel::download(new GeneralExport($data, $headings), 'riwayatIurans.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new RiwayatIuran), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('riwayatIuran.index');
    }
}
