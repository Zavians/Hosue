<?php

namespace App\Http\Controllers;

use App\Helpers\RichTextHelper;
use App\Models\Houses;
use App\Models\Residentials;


class HouseController extends Controller
{
    public function detailHome($houseSlug)
    {
        $detailHouse = Houses::with('residential')
            ->where('slug', $houseSlug)
            ->firstOrFail();

        $json = $detailHouse->description;
        if (!$json) {
            $html = '';
        } else {
            $html = RichTextHelper::renderTiptap($json);
        }
        $residentials = Residentials::orderBy('name', 'asc')->get();
        $houses = Houses::latest('name')->get(); // default ALL

        return view('apartment.single', compact('detailHouse', 'html','houses'));
    }
}
