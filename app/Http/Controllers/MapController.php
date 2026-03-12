<?php

namespace App\Http\Controllers;

use App\Models\LocalAdmin;
use Illuminate\Http\Request;
use App\Models\Tenant;
use App\Models\Pasar;
use Illuminate\Support\Facades\Auth;



class MapController extends Controller
{
    public function map()
    {
        $markers = [];
        $pasarMarkers = [];
        $polygons = [];
        $admin = false;

        $location = false;

        if (Auth::guard('local_admin')->check() ) {
            $admin = true;
            $location =  Auth::guard('local_admin')->user()->kota->nama;
        }
        $tenants = Tenant::all();
        foreach ($tenants as $tenant) {
            // Ambil semua marker berdasarkan tenant_id
            $tenantMarkers = Tenant::all();

            foreach ($tenantMarkers as $marker) {
                $markers[] = [
                    'latitude_tenant' => $marker->latitude_tenant,
                    'longitude_tenant' => $marker->longitude_tenant,
                    'annotation_tenant' => $marker->nama
                ];
            }
        }

        $pasars = Pasar::all();
        foreach ($pasars as $pasar) {
            // Ambil semua marker berdasarkan pasar_id
            $pasarM = Pasar::all();

            foreach ($pasarM as $marker) {
                $pasarMarkers[] = [
                    'latitude_pasar' => $marker->latitude,
                    'longitude_pasar' => $marker->longitude,
                    'annotation_pasar' => $marker->nama
                ];
            }
        }

        // $pasar = Pasar::all();
        // foreach ($pasar as $pasar) {
        //     // Ambil semua marker berdasarkan tenant_id
        //     $pasarMarkers = Pasar::where('id', $pasar->id)->get();

        //     $color = 'Chartreuse';
            
        //         // Jika kurang dari 3, tambahkan ke markers
        //         foreach ($pasarMarkers as $marker) {
        //             $markers[] = [
        //                 'latitude_tenant' => $marker->latitude_tenant,
        //                 'longitude_tenant' => $marker->longitude_tenant,
        //                 'status' => $marker->status
        //             ];
                    
                    
        //         }
        //     }
        

        return view('map.index', compact('markers', 'polygons', 'pasarMarkers', 'admin', 'location'));
    }
}
