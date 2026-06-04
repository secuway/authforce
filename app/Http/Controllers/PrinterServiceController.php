<?php

namespace App\Http\Controllers;

use Illuminate\Http\JsonResponse;
use Illuminate\View\View;
use Illuminate\Support\Str;
use App\Models\Company;
use App\Models\PrinterBrand;
use App\Models\PrinterModel;
use App\Models\PrinterConfig;
use Illuminate\Support\Facades\URL;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use App\Http\Requests\StorePrinterServiceRequest;

class PrinterServiceController extends Controller
{
    private function generateUuid($length = 5): string
    {
        return Str::upper(Str::random($length) . '-' . Str::random($length) . '-' . Str::random($length) . '-' . Str::random($length));
    }

    private function uploadDriver($driver): string
    {
        $fileName = strtolower(str_replace(' ', '_', $driver->getClientOriginalName()));

        // Store driver in storage
        Storage::disk('local')->putFileAs('drivers', $driver, $fileName);

        return $fileName;
    }

    public function index(): View
    {
        return view('printservice.index', [
            'services' => Company::with('printerConfigs')->get()
        ]);
    }

    public function create(): View
    {
        return view('printservice.create', [
            'uuid' => $this->generateUuid(5),
            'brands' => PrinterBrand::all()
        ]);
    }

    public function show(Company $service): View
    {
        return view('printservice.show', [
            'service' => $service::with('printerConfigs')->find($service->id)
        ]);
    }

    public function store(StorePrinterServiceRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $newCompany = Company::create([
            'name' => $data['name'],
            'location' => $data['location'],
            'uuid' => $data['uuid'],
            'password' => $data['password'],
            'connection_code' => base64_encode($data['uuid'] . ':' . $data['password']),
            'contact_name' => $data['contact_name'],
            'contact_email' => $data['contact_email'],
            'contact_phone' => $data['contact_phone'],
        ]);

        $brand_id = null;
        $model_id = null;

        if ($data['new_printer_brand'] !== null) {
            $brand = PrinterBrand::create([
                'name' => $data['new_printer_brand']
            ]);

            $brand_id = $brand->id;
        } else {
            $brand_id = $data['printer_brand'];
        }

        if ($data['new_printer_model'] !== null) {

            $fileName = $this->uploadDriver($data['new_printer_driver']);

            $model = PrinterModel::create([
                'brand_id' => $brand_id,
                'name' => $data['new_printer_model'],
                'driver' => $fileName,
                'driver_version' => '1.0',
                'driver_url' => URL::to('/') . '/drivers/' . $fileName,
                'driver_file' => $data['new_printer_inf_file'],
            ]);

            $model_id = $model->id;
        } else {
            $model_id = $data['printer_model'];
        }

        PrinterConfig::create([
            'company_id' => $newCompany->id,
            'model_id' => $model_id,
            'name' => $data['printer_name'],
            'location' => $data['printer_location'],
            'ip_address' => $data['printer_ip'],
            'mac_address' => $data['printer_mac'],
            'drawer' => $data['printer_drawer'],
            'status' => $data['printer_status'],
        ]);

        return redirect()->route('print-service.show', ['service' => $newCompany->id]);

    }

    public function getModels($brand): JsonResponse
    {
        $models = PrinterModel::where('brand_id', $brand)->get();

        return response()->json($models);
    }

}
