<?php

namespace App\Http\Controllers;

use App\Imports\GeneralImport;
use App\Models\LocalAdmin;
use App\Models\Pasar;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;

class TenantController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        if (Auth::guard('local_admin')->check()) {
            $localAdmin = Auth::guard('local_admin')->user();
            $kotaId = $localAdmin->kota->id;
            $pasars = Pasar::where('kota', $kotaId)->pluck('id');
            $query = Tenant::whereIn('id_pasar', $pasars);
        } else {
            $query = Tenant::query();
        }

        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                ->orWhereHas('pemilik', function($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                })->orWhereHas('pasar', function($query) use ($search) {
                    $query->where('nama', 'like', '%' . $search . '%');
                });
            });
        }

        $tenants = $query->get();
        $headers = ['ID', 'Nama', 'Pemilik', 'Latitude', 'Longitude', 'Harga Iuran', 'Pasar', 'Created By', 'Edited By', 'Actions'];
        $data = [];

        foreach ($tenants as $tenant) {
            $createdById =  $tenant->created_by;
            $editedById =  $tenant->edited_by;
            $isSuperCreated = $tenant->created_by_superadmin;
            if ($isSuperCreated) {
                $createdBy = User::where('id', $createdById)->first()->name;
            } else {
                $createdBy = LocalAdmin::where('id', $createdById)->first()->name;
            }
            $isSuperEdited = $tenant->edited_by;
            
            // if ($tenant->id == 12) {
            //     dd($isSuperEdited);
            // }
            $editedBy = null;
            if (!is_null($isSuperEdited)){
                if ($tenant->edited_by_superadmin) {
                    $editedBy = User::where('id', $editedById)->first()->name;
                } else {
                    $editedBy = LocalAdmin::where('id', $editedById)->first()->name;
                }
            }
            $data[] = [
                $tenant->id,
                $tenant->nama,
                optional($tenant->pemilik)->nama ?? 'N/A',
                $tenant->latitude_tenant,
                $tenant->longitude_tenant,
                $tenant->harga_iuran,
                optional($tenant->pasar)->nama ?? 'N/A',
                $createdBy,
                $editedBy ?? 'N/A',
                $tenant->id, 
            ];
        }

        $routePrefix = 'tenant';

        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'search'));
    }


    public function create()
    {
        $routePrefix = 'tenant'; 
        $fields = ['nama', 'id_pemilik', 'latitude_tenant', 'longitude_tenant', 'harga_iuran', 'id_pasar']; 
        $modelName = 'tenant';

        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName', 'relatedModels'));
    }
    
    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'id_pemilik' => 'required|exists:pemilik,id',
            'latitude_tenant' => 'required|numeric',
            'longitude_tenant' => 'required|numeric',
            'harga_iuran' => 'required|numeric',
            'id_pasar' => 'required|exists:pasar,id',
        ]);

        if (Auth::guard('local_admin')->check()) {
            $created_by_id = Auth::guard('local_admin')->user()->id;
            $created_by_superadmin = false;
        } else {
            $created_by_id = Auth::id();
            $created_by_superadmin = true;
        }

        $tenant = new Tenant([
            'nama' => $request->input('nama'),
            'id_pemilik' => $request->input('id_pemilik'),
            'latitude_tenant' => $request->input('latitude_tenant'),
            'longitude_tenant' => $request->input('longitude_tenant'),
            'harga_iuran' => $request->input('harga_iuran'),
            'id_pasar' => $request->input('id_pasar'),
            'created_by' => $created_by_id, 
            'created_by_superadmin' => $created_by_superadmin
        ]);
        $tenant->save();
        session()->flash('success', 'Data created successfully!');

        return redirect()->route('tenant.index');
    }

    public function edit($id)
    {
        $datas = Tenant::findOrFail($id);
        $routePrefix = 'tenant';
        $fields = ['nama', 'id_pemilik', 'latitude_tenant', 'longitude_tenant', 'harga_iuran', 'id_pasar']; 

        // Dynamically fetch related models
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.edit', compact('datas', 'routePrefix', 'fields', 'relatedModels'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'id_pemilik' => 'required|exists:pemilik,id',
            'latitude_tenant' => 'required|numeric',
            'longitude_tenant' => 'required|numeric',
            'harga_iuran' => 'required|numeric',
            'id_pasar' => 'required|exists:pasar,id',
        ]);

        if (Auth::guard('local_admin')->check()) {
            $edited_by_id = Auth::guard('local_admin')->user()->id;
            $edited_by_superadmin = 0;
        } else {
            $edited_by_id = Auth::id();
            $edited_by_superadmin = 1;
        }

        $tenant = Tenant::findOrFail($id);
        $tenant->update([
            'nama' => $request->input('nama'),
            'id_pemilik' => $request->input('id_pemilik'),
            'latitude_tenant' => $request->input('latitude_tenant'),
            'longitude_tenant' => $request->input('longitude_tenant'),
            'harga_iuran' => $request->input('harga_iuran'),
            'id_pasar' => $request->input('id_pasar'),
            'edited_by' => $edited_by_id, 
            'edited_by_superadmin' => $edited_by_superadmin, 
        ]);

        session()->flash('success', 'Data updated successfully!');
        
        return redirect()->route('tenant.index');
    }

    public function destroy($id)
    {
        Tenant::destroy($id);
        session()->flash('success', 'Data deleted successfully!');
        
        return redirect()->route('tenant.index');
    }

    // Helper function to fetch related model data
    protected function getRelatedModels($fields)
    {
        $relatedModels = [];
        foreach ($fields as $field) {
            $relatedModels[$field] = match ($field) {
                'id_pemilik' => \App\Models\Pemilik::all()->pluck('nama', 'id'),
                'id_pasar' => \App\Models\Pasar::all()->pluck('nama', 'id'),
                // For fields that are not foreign keys, return an empty collection
                default => collect(),
            };
        }

        if (Auth::guard('local_admin')->check() ) {
            $localAdminKotaId = Auth::guard('local_admin')->user()->kota->id;
            $pasars = Pasar::where('kota', $localAdminKotaId)->pluck('id');
            // dd(Tenant::whereIn('id_pasar', $pasars)->pluck('nama', 'id'));

            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'id_pemilik' => \App\Models\Pemilik::all()->pluck('nama', 'id'),
                    'id_pasar' => Pasar::where('kota', $localAdminKotaId)->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        } else {
            foreach ($fields as $field) {
                $relatedModels[$field] = match ($field) {
                    'id_pemilik' => \App\Models\Pemilik::all()->pluck('nama', 'id'),
                    'id_pasar' => Pasar::all()->pluck('nama', 'id'),
                    default => collect(),
                };
            }
        }
        return $relatedModels;
    }

    public function export()
    {
        $tenants = Tenant::all();
        $headings = ['ID', 'Nama', 'Pemilik', 'Latitude', 'Longitude', 'Harga Iuran', 'Pasar', 'Created By',  'Edited By', 'Created At', 'Edited At'];

        $data = $tenants->map(function ($tenant) {
            return [
                $tenant->id,
                $tenant->nama,
                optional($tenant->pemilik)->nama ?? 'N/A',
                $tenant->latitude_tenant,
                $tenant->longitude_tenant,
                $tenant->harga_iuran,
                optional($tenant->pasar)->nama ?? 'N/A',
                optional($tenant->createdBy)->name ?? 'N/A',
                optional($tenant->editedBy)->name ?? 'N/A',
                $tenant->created_at,
                $tenant->updated_at
            ];
        });

        return Excel::download(new GeneralExport($data, $headings), 'tenants.xlsx');
    }

    public function tenantsPerPasar()
    {
        $chartTitle = 'Tenant per Pasar';

        // Check if the user is a local admin and filter by kota if true
        if (Auth::guard('local_admin')->check()) {
            $localAdmin = Auth::guard('local_admin')->user();
            $kotaId = $localAdmin->kota->id;
            $pasars = Pasar::where('kota', $kotaId)->pluck('id');
            $chartData = Tenant::selectRaw('id_pasar, COUNT(*) as total')
                ->whereIn('id_pasar', $pasars)
                ->groupBy('id_pasar')
                ->with('pasar:id,nama')
                ->get()
                ->map(function ($data) {
                    return [
                        'label' => $data->pasar->nama,
                        'value' => $data->total
                    ];
                });
        } else {
            $chartData = Tenant::selectRaw('id_pasar, COUNT(*) as total')
                ->groupBy('id_pasar')
                ->with('pasar:id,nama')
                ->get()
                ->map(function ($data) {
                    return [
                        'label' => $data->pasar->nama,
                        'value' => $data->total
                    ];
                });
        }

        $chartLabel = 'Jumlah Tenant';

        // Generate an array of random colors
        $colors = $chartData->map(function () {
            return sprintf('#%06X', mt_rand(0, 0xFFFFFF));
        });

        return view('dashboard.general.chart', compact(
            'chartTitle',
            'chartLabel',
            'chartData',
            'colors'
        ));
    }

    

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new Tenant), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('tenant.index');
    }
        public function apiIndex()
    {
        return Tenant::all();
    }
}
