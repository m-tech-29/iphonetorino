<?php

namespace App\Http\Controllers;

use App\Data\ServicesData;
use App\Data\ModelsData;
use Illuminate\Http\Request;

class PageController extends Controller
{
    public function about()
    {
        $seo = [
            'title' => 'Chi Siamo - Centro Riparazione iPhone Torino | iPhone Torino',
            'description' => 'Scopri chi siamo: tecnici certificati con oltre 10 anni di esperienza nella riparazione iPhone a Torino. Oltre 5000 riparazioni completate con successo.',
            'canonical' => url('/chi-siamo'),
        ];

        return view('pages.about', compact('seo'));
    }

    public function pricing()
    {
        $services = ServicesData::all();
        $models = ModelsData::all();

        $seo = [
            'title' => 'Prezzi Riparazione iPhone Torino - Listino Completo | iPhone Torino',
            'description' => 'Prezzi trasparenti per la riparazione iPhone a Torino. Schermo, batteria, fotocamera per tutti i modelli. Nessuna sorpresa, preventivo gratuito.',
            'canonical' => url('/prezzi'),
        ];

        return view('pages.pricing', compact('services', 'models', 'seo'));
    }

    public function quote()
    {
        $services = ServicesData::all();

        $seo = [
            'title' => 'Richiedi Preventivo Riparazione iPhone Torino | iPhone Torino',
            'description' => 'Richiedi un preventivo gratuito per la riparazione del tuo iPhone a Torino. Risposta in meno di 30 minuti durante l\'orario di lavoro.',
            'canonical' => url('/preventivo'),
        ];

        return view('pages.quote', compact('services', 'seo'));
    }

    public function storeQuote(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:100',
            'phone' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'model' => 'required|string|max:50',
            'service' => 'required|string|max:100',
            'description' => 'nullable|string|max:500',
            'privacy' => 'required|accepted',
        ]);

        session()->flash('success', 'Preventivo richiesto con successo! Ti contatteremo entro 30 minuti.');

        return redirect()->route('quote');
    }
}
