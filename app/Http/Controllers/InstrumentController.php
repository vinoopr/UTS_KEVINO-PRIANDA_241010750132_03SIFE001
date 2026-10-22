<?php

namespace App\Http\Controllers;

use App\Models\Instrument;
use Illuminate\Http\Request;

class InstrumentController extends Controller
{
    public function index()
    {
        $instruments = Instrument::all();
        return view('instruments.index', compact('instruments'));
    }

    public function show($id)
    {
        $instrument = Instrument::findOrFail($id);
        return view('instruments.show', compact('instrument'));
    }
}
