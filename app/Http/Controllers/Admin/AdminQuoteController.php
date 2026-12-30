<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Quote;
use Illuminate\Http\Request;

class AdminQuoteController extends Controller
{
    public function index()
    {
        $quotes = Quote::latest()->paginate(10);

        return view('admin.quotes.index', compact('quotes'));
    }
    public function updateStatus(Request $request, Quote $quote)
{
    $request->validate([
        'status' => 'required|in:accepted,refused'
    ]);

    $quote->update([
        'status' => $request->status
    ]);

    return back()->with('success', 'Statut mis à jour');
}
}
