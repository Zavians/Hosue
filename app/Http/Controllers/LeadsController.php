<?php

namespace App\Http\Controllers;

use App\Models\Leads;
use App\Models\Messages;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class LeadsController extends Controller
{
    public function createLeadMessage(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'phone' => 'required',
            'email' => 'required',
            'message' => 'required',
            'subject' => 'required'
        ]);

        $lead = Leads::query()
            ->where('phone', $request->phone)
            ->first();

        if (!$lead) {
            $lead = Leads::create([
                'name'  => $request->name,
                'phone' => $request->phone,
                'email' => $request->email,
            ]);
        }

        $message = Messages::create([
            'lead_id'       => $lead->id,
            'house_id' => $request->house_id ?? null,
            'type'          => $request->type ?? null,
            'status'        => 'New Consumen',
            'subject'       => $request->subject,
            'message'       => $request->message,
        ]);

        $text =
            "*Vee Property - Website Inquiry*\n\n" .
            "━━━━━━━━━━━━━━\n\n" .

            "*Customer Information*\n\n" .
            "Name     : {$request->name}\n" .
            "Phone    : {$request->phone}\n" .
            "Email    : {$request->email}\n\n" .

            "*Project Information*\n\n" .
            "Project  : {$request->subject}\n\n" .

            "*Message*\n" .
            "{$request->message}\n\n" .

            "━━━━━━━━━━━━━━\n" .
            "Date     : " . now()->format('d M Y H:i');

        // kirim whatsapp
        Http::withHeaders([
            'Authorization' => 'BpVcb94EWmzBbsp9QTnK'
        ])->post('https://api.fonnte.com/send', [
            'target'  => '082299962824',
            'message' => $text,
        ]);

        if ($message) {
            return response()->json([
                'status'  => true,
                'message' => 'Pesan berhasil dikirim',
            ]);
        }
    }
}
