<?php

namespace App\Http\Controllers;

use Inertia\Inertia;
use Laravel\Fortify\Features;
use Illuminate\Http\Request;

class WelcomeController extends Controller
{
    public function index(){
        return Inertia::render('Welcome', [
        'canRegister' => Features::enabled(Features::registration()),
    ]);
    }
}
