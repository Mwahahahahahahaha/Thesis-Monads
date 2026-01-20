<?php

namespace App\Http\Controllers;

use App\Models\GoogleFormResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class GoogleFormController extends Controller
{
    //uses eloquent
    //GoogleFormResponse is a model
    //this function retrieves google form responses and stores it to the database as a "payload" using json
    public function store(Request $request){
        GoogleFormResponse::create([
            'payload' => $request->all(),
        ]);

        return response()->json(['ok' => true]);
    }

    //this function is used to display the content of the database
    public function index(): View{
        $responses = GoogleFormResponse::latest()->get();

        return view('tutees', compact('responses'));
    }
}
