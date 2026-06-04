<?php

namespace App\Http\Controllers;

use App\Models\PrinterBrand;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PrinterController extends Controller
{
    public function index(): View
    {
        return view('admin.printers.index', [
            'printers' => PrinterBrand::with(['models', 'models.configs'])->get(),
        ]);
    }

    public function show(Request $request): View
    {
        return view('admin.printers.show', [
            'printer' => PrinterBrand::with(['models', 'models.configs'])->find($request->route('printer')),
        ]);
    }

    public function create(): View
    {
        return view('admin.printers.create');
    }

}
