<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function create(): View
    {
        return view('consultations.create');
    }

    public function index(): View
    {
        return view('consultations.index');
    }

    public function show(string $code): View
    {
        return view('consultations.show', ['code' => $code]);
    }
}
