<?php

namespace App\Http\Controllers\Apoteker;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class ConsultationController extends Controller
{
    public function index(): View
    {
        return view('apoteker.consultations.index');
    }

    public function show(string $code): View
    {
        return view('apoteker.consultations.show', ['code' => $code]);
    }
}
