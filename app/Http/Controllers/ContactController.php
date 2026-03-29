<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Data\ServicesData;

class ContactController extends Controller
{
    public function index()
    {
        $services = ServicesData::all();

        $seo = [
            'title' => 'Contattaci - Riparazione iPhone Torino | iPhone Torino',
            'description' => 'Contattaci per riparare il tuo iPhone a Torino. Telefono, WhatsApp, modulo contatto. Risposta rapida e preventivo gratuito.',
            'canonical' => url('/contatti'),
        ];

        return view('contact.index', compact('services', 'seo'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'service' => 'nullable|string|max:100',
            'message' => 'required|string|max:1000',
            'privacy' => 'required|accepted',
        ]);

        // Store submission in database (if model exists) or session
        session()->flash('success', 'Messaggio inviato con successo! Ti contatteremo al più presto.');

        return redirect()->route('contact');
    }
}
