<?php

namespace App\Http\Controllers;


use App\Http\Controllers\Controller;
use App\Models\Contact;
use App\Models\Houses;
use App\Models\Residentials;

class ContactController extends Controller
{
    public function index()
    {
        $contacts = Contact::query()->first();
        $residentials = Residentials::orderBy('name', 'asc')->get();
        $houses = Houses::latest('name')->get();

        return view('pages.contact', compact(
            'contacts',
            'residentials',
            'houses'
        ));
    }


}
