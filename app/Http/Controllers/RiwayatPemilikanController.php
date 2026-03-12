<?php

namespace App\Http\Controllers;

use App\Exports\GeneralExport;
use App\Imports\GeneralImport;
use App\Models\Kota;
use App\Models\LocalAdmin;
use App\Models\Pasar;
use App\Models\RiwayatPemilikan;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;


class RiwayatPemilikanController extends Controller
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
            $query = RiwayatPemilikan::whereIn('id_tenant', $tenants);
        } else {
            $query = RiwayatPemilikan::query();
        }
        
    
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->whereHas('tenant', function($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })->orWhere('tgl_transaksi', 'like', '%' . $search . '%')
                  ->orWhereHas('pemilikLama', function($query) use ($search) {
                      $query->where('nama', 'like', '%' . $search . '%');
                  })->orWhereHas('pemilikBaru', function($query) use ($search) {
                      $query->where('nama', 'like', '%' . $search . '%');
                  });
            });
        }
    
        $riwayatPemilikans = $query->get();
        $headers = ['ID', 'Tenant', 'Tanggal Transaksi', 'Pemilik Lama', 'Pemilik Baru', 'Created By', 'Edited By', 'Actions'];
        
        $data = [];
    
        foreach ($riwayatPemilikans as $riwayatPemilikan) {

            $createdById =  $riwayatPemilikan->created_by;
            $editedById =  $riwayatPemilikan->edited_by;
            $isSuperCreated = $riwayatPemilikan->created_by_superadmin;
            if ($isSuperCreated) {
                $createdBy = User::where('id', $createdById)->first()->name;
            } else {
                $createdBy = LocalAdmin::where('id', $createdById)->first()->name;
            }
            $isSuperEdited = $riwayatPemilikan->edited_by;
            
            $editedBy = null;
            if (!is_null($isSuperEdited)){
                if ($riwayatPemilikan->edited_by_superadmin) {
                    $editedBy = User::where('id', $editedById)->first()->name;
                } else {
                    $editedBy = LocalAdmin::where('id', $editedById)->first()->name;
                }
            }
            $data[] = [
                $riwayatPemilikan->id,
                optional($riwayatPemilikan->tenant)->nama ?? 'N/A',
                $riwayatPemilikan->tgl_transaksi,
                optional($riwayatPemilikan->pemilikLama)->nama ?? 'N/A',
                optional($riwayatPemilikan->pemilikBaru)->nama ?? 'N/A',
                $createdBy,
                $editedBy ?? 'N/A',
                $riwayatPemilikan->id, // Pass the ID for action links
            ];
        }
    
        $routePrefix = 'riwayatPemilikan';
    
        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'search'));
    }
    

    public function create()
    {
        $routePrefix = 'riwayatPemilikan'; 
        $fields = ['id_tenant', 'tgl_transaksi', 'id_pemilik_lama', 'id_pemilik_baru'];
        $modelName = 'riwayatPemilikan';

        // Dynamically fetch related models
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName', 'relatedModels'));
    }

    
    
    public function store(Request $request)
    {
        $request->validate([
            'id_tenant' => 'required|exists:tenant,id',
            'tgl_transaksi' => 'required|date',
            'id_pemilik_lama' => 'required|exists:pemilik,id',
            'id_pemilik_baru' => 'required|exists:pemilik,id',
        ]);

              
        if (Auth::guard('local_admin')->check()) {
            $created_by_id = Auth::guard('local_admin')->user()->id;
            $created_by_superadmin = false;
        } else {
            $created_by_id = Auth::id();
            $created_by_superadmin = true;
        }

        $riwayatPemilikan = new RiwayatPemilikan([
            'id_tenant' => $request->input('id_tenant'),
            'tgl_transaksi' => $request->input('tgl_transaksi'),
            'id_pemilik_lama' => (int) $request->input('id_pemilik_lama'),
            'id_pemilik_baru' => (int) $request->input('id_pemilik_baru'),
            'created_by' => $created_by_id, 
            'created_by_superadmin' => $created_by_superadmin
        ]);
        $riwayatPemilikan->save();
        session()->flash('success', 'Data created successfully!');

        return redirect()->route('riwayatPemilikan.index');
    }

    public function edit($id)
    {
        $datas = RiwayatPemilikan::findOrFail($id);
        $fields = ['id_tenant', 'tgl_transaksi', 'id_pemilik_lama', 'id_pemilik_baru'];
        $routePrefix = 'riwayatPemilikan';

        // Dynamically fetch related models
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.edit', compact('datas', 'routePrefix', 'fields', 'relatedModels'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'id_tenant' => 'required|exists:tenant,id',
            'tgl_transaksi' => 'required|date',
            'id_pemilik_lama' => 'required|exists:pemilik,id',
            'id_pemilik_baru' => 'required|exists:pemilik,id',
        ]);

        if (Auth::guard('local_admin')->check()) {
            $edited_by_id = Auth::guard('local_admin')->user()->id;
            $edited_by_superadmin = 0;
        } else {
            $edited_by_id = Auth::id();
            $edited_by_superadmin = 1;
        }

        $riwayatPemilikan = RiwayatPemilikan::findOrFail($id);
        $riwayatPemilikan->update([
            'id_tenant' => $request->input('id_tenant'),
            'tgl_transaksi' => $request->input('tgl_transaksi'),
            'id_pemilik_lama' => $request->input('id_pemilik_lama'),
            'id_pemilik_baru' => $request->input('id_pemilik_baru'),
            'edited_by' => $edited_by_id, 
            'edited_by_superadmin' => $edited_by_superadmin, 
        ]);
        session()->flash('success', 'Data updated successfully!');


        return redirect()->route('riwayatPemilikan.index');
    }

    public function destroy($id)
    {
        RiwayatPemilikan::destroy($id);
        session()->flash('success', 'Data deleted successfully!');

        return redirect()->route('riwayatPemilikan.index');
    }

    // Helper function to fetch related model data
    protected function getRelatedModels($fields)
    {
        $relatedModels = [];

        if (Auth::guard('local_admin')->check() ) {
            $localAdminKotaId = Auth::guard('local_admin')->user()->kota->id;
            $pasars = Pasar::where('kota', $localAdminKotaId)->pluck('id');
            // dd(Tenant::whereIn('id_pasar', $pasars)->pluck('nama', 'id'));

            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'id_tenant' => Tenant::whereIn('id_pasar', $pasars)->pluck('nama', 'id'),
                    'id_pemilik_lama' => \App\Models\Pemilik::all()->pluck('nama', 'id'),
                    'id_pemilik_baru' => \App\Models\Pemilik::all()->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        } else {
            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'id_tenant' => Tenant::all()->pluck('nama', 'id'),
                    'id_pemilik_lama' => \App\Models\Pemilik::all()->pluck('nama', 'id'),
                    'id_pemilik_baru' => \App\Models\Pemilik::all()->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        }
        return $relatedModels;
    }

    public function export()
    {
        $riwayatPemilikans = RiwayatPemilikan::all();
        $headings = ['ID', 'Tenant', 'Tanggal Transaksi', 'Pemilik Lama', 'Pemilik Baru', 'Created By', 'Edited By', 'Actions'];

        $data = $riwayatPemilikans->map(function ($riwayatPemilikan) {
            return [
                $riwayatPemilikan->id,
                optional($riwayatPemilikan->tenant)->nama ?? 'N/A',
                $riwayatPemilikan->tgl_transaksi,
                optional($riwayatPemilikan->pemilikLama)->nama ?? 'N/A',
                optional($riwayatPemilikan->pemilikBaru)->nama ?? 'N/A',
                optional($riwayatPemilikan->createdBy)->name ?? 'N/A',
                optional($riwayatPemilikan->editedBy)->name ?? 'N/A',
                $riwayatPemilikan->id, 
            ];
        });

        return Excel::download(new GeneralExport($data, $headings), 'riwayatPemilikan.xlsx');
    }


    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new RiwayatPemilikan), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('riwayatPemilikan.index');
    }
}
