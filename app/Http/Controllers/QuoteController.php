<?php

namespace App\Http\Controllers;


use App\Models\Quote;
use Illuminate\Http\Request;

class QuoteController extends Controller
{
    public function create()
    {
        return view('quote');
    }

   public function store(Request $request)
{
    $data = $request->validate([
        'name' => 'required|string',
        'phone' => 'required|string',
        'email' => 'nullable|email',

        'from_city' => 'required|string',
        'to_city' => 'required|string',
        'move_date' => 'required|date',
        'housing_type' => 'required|string',

        'floor' => 'nullable|integer|min:0',
        'has_elevator' => 'required|boolean',

        'description_fr' => 'nullable|string',
        'description_ar' => 'nullable|string',
    ]);

    Quote::create($data);

    return redirect()->back()
        ->with('success', 'Votre demande a été envoyée avec succès');
}
}

