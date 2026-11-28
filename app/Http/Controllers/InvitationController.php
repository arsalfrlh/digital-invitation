<?php

namespace App\Http\Controllers;

use App\Models\GuestMessage;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Validator;

class InvitationController extends Controller
{
    public function index(Request $request){
        $guestMessages = GuestMessage::latest()->get();
        $guestName = $request->query('name', '');
        // Memastikan nilai berupa string
        if (!is_string($guestName)) {
            $guestName = '';
        }
        // Membersihkan spasi dan membatasi panjang nama
        $guestName = mb_substr(trim($guestName), 0, 100);
        return view("invitation.index", ['guest_messages' => $guestMessages, 'guest_name' => $guestName,]);
    }

    public function saveMessage(Request $request){
        $validated = $request->validate([
            'guest_name' => [
                'required',
                'string',
                'max:100'
            ],

            'attendance' => [
                'required',
                'in:hadir,tidak_hadir'
            ],

            'message' => [
                'nullable',
                'string',
                'max:500'
            ]
        ]);

        GuestMessage::create($validated);
        return redirect('/#guestbook')->with('success', 'Pesan atau doa Anda berhasil dikirim. Terima kasih!');
    }
}
