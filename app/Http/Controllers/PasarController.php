<?php

namespace App\Http\Controllers;

use App\Imports\GeneralImport;
use App\Models\Kota;
use App\Models\Pasar;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\GeneralExport;
use App\Exports\PasarExport;

class PasarController extends Controller
{
    public function index(Request $request)
    {
        $search = $request->query('search');
        
        if (Auth::guard('local_admin')->check() ) {
            $localAdmin = Auth::guard('local_admin')->user();
            $query = Pasar::where('kota', $localAdmin->kota->id);
        } else {
            $query = Pasar::query();
        }
        
        if ($search) {
            $query->where(function($q) use ($search) {
                $q->where('nama', 'like', '%' . $search . '%')
                  ->orWhere('alamat', 'like', '%' . $search . '%')
                  ->orWhere('kode_pasar', 'like', '%' . $search . '%');
            });
        }

        $pasars = $query->get();

        $headers = ['ID', 'Nama', 'Alamat', 'Kota', 'Latitude', 'Longitude', 'Kode Pasar', 'Created By', 'Edited By', 'Actions'];
        $data = [];
        foreach ($pasars as $pasar) {
            $kota = Kota::where('id', $pasar->kota)->first();
            $data[] = [
                $pasar->id,
                $pasar->nama,
                $pasar->alamat,
                $kota->nama,    
                $pasar->latitude,
                $pasar->longitude,
                $pasar->kode_pasar,
                optional($pasar->createdBy)->name,
                optional($pasar->editedBy)->name,
                $pasar->id,
            ];
        }

        $routePrefix = 'pasar';
        $relatedModels = $this->getRelatedModels($headers);

        return view('dashboard.general.index', compact('headers', 'data', 'routePrefix', 'relatedModels', 'search'));
    }

    public function create()
    {
        $routePrefix = 'pasar';
        $fields = ['nama', 'alamat', 'kota', 'latitude', 'longitude', 'kode_pasar'];
        $modelName = 'pasar';
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.create', compact('routePrefix', 'fields', 'modelName', 'relatedModels'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'kota' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'kode_pasar' => 'required|string|unique:pasar,kode_pasar',
        ]);

        $pasar = new Pasar([
            'nama' => $request->input('nama'),
            'alamat' => $request->input('alamat'),
            'kota' => $request->input('kota'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'kode_pasar' => $request->input('kode_pasar'),
            'created_by' => Auth::id(),
        ]);
        $pasar->save();

        session()->flash('success', 'Data created successfully!');

        return redirect()->route('pasar.index');
    }

    public function edit($id)
    {
        $datas = Pasar::findOrFail($id);
        $fields = ['nama', 'alamat', 'kota', 'latitude', 'longitude', 'kode_pasar'];
        $routePrefix = 'pasar';
        $relatedModels = $this->getRelatedModels($fields);

        return view('dashboard.general.edit', compact('datas', 'routePrefix', 'fields', 'relatedModels'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'nama' => 'required|string',
            'alamat' => 'required|string',
            'kota' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'kode_pasar' => 'required|string|unique:pasar,kode_pasar,' . $id,
        ]);

        $pasar = Pasar::findOrFail($id);
        $pasar->update([
            'nama' => $request->input('nama'),
            'alamat' => $request->input('alamat'),
            'kota' => $request->input('kota'),
            'latitude' => $request->input('latitude'),
            'longitude' => $request->input('longitude'),
            'kode_pasar' => $request->input('kode_pasar'),
            'edited_by' => Auth::id(),
        ]);
        
        session()->flash('success', 'Data updated successfully!');

        return redirect()->route('pasar.index');
    }

    public function show($id)
    {
        $pasar = Pasar::findOrFail($id);

        return view('dashboard.general.show', compact('pasar'));
    }

    public function destroy($id)
    {
        Pasar::destroy($id);
        session()->flash('success', 'Data deleted successfully!');

        return redirect()->route('pasar.index');
    }

    public function chart()
    {
        $chartTitle = 'Pasar per Kota';
    
        // Fetch data for the chart
        $pasarCount = Pasar::select('kota', \DB::raw('count(*) as total'))
            ->groupBy('kota')
            ->with('kota')
            ->get();
    
        // Transform data for the chart
        $chartData = $pasarCount->map(function($item) {
            $kotaName = Kota::where('id', $item->kota)->first()->nama;
    
            return [
                'label' => $kotaName,
                'value' => $item->total
            ];
        });
    
        $chartLabel = 'Jumlah Pasar';
    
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
    
    
    

    public function export()
    {   
        $pasars = Pasar::all();
        $headings = ['ID', 'Nama', 'Alamat', 'Kota', 'Latitude', 'Longitude', 'Kode Pasar', 'Created By', 'Edited By', 'Created At', 'Updated At'];

        $data = $pasars->map(function ($pasar) {
            $kota = Kota::where('id', $pasar->kota)->first();
            return [
                $pasar->id,
                $pasar->nama,
                $pasar->alamat,
                $kota->nama,
                $pasar->latitude,
                $pasar->longitude,
                $pasar->kode_pasar,
                optional($pasar->createdBy)->name,
                optional($pasar->editedBy)->name,
                $pasar->created_at,
                $pasar->updated_at

            ];
        });

        return Excel::download(new GeneralExport($data, $headings), 'pasars.xlsx');
    }

    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:xls,xlsx'
        ]);

        Excel::import(new GeneralImport(new Pasar), $request->file('file'));

        session()->flash('success', 'Data imported successfully!');

        return redirect()->route('pasar.index');
    }

    public function bas() {
        return redirect()->route('pasar.index');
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

}
