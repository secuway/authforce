<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use App\Models\PrinterBrand;
use App\Http\Requests\UpdatePrinterBrandRequest;
use Illuminate\Support\Facades\Storage;

class PrinterBrandController extends Controller
{

    public function update(UpdatePrinterBrandRequest $request): RedirectResponse
    {
        $printerBrand = PrinterBrand::find($request->route('brand'));
        $printerBrand->update($request->validated());

        return redirect()->route('admin.printers.show', ['printer' => $request->route('brand')])->with('success', 'Printer bijgewerkt.');
    }

    public function destroy(PrinterBrand $printerBrand): RedirectResponse
    {
        $printerBrand->delete();

        return redirect()->route('admin.printers')->with('success', 'Printer merk verwijderd.');
    }
}
