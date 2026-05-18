<?php

namespace App\Http\Controllers;

use App\Models\Houses;
use App\Models\Residentials;
use Illuminate\Http\Request;


class ResidentialsController extends Controller
{


    public function index()
    {
        $residentials = Residentials::orderBy('name', 'asc')->get();
        $houses = Houses::latest('name')->get(); // default ALL

        return view('apartment.v3', compact('residentials', 'houses'));
    }

    public function listMiniPreview(Request $request)
    {
        $query = Houses::query();

        if ($request->residentials_id && $request->residentials_id != 'all') {
            $query->where('residentials_id', $request->residentials_id);
        }

        $houses = $query->latest()->get();

        return response()->json($houses);
    }
}
