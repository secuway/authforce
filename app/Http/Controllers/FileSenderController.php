<?php

namespace App\Http\Controllers;

use App\Models\SendFile;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\View\View;

class FileSenderController extends Controller
{
    public function app(): View
    {
         return view('file-sender.app');
    }

    public function index(): View
    {
        return view('file-sender.index', [
            'files' => SendFile::with('user')->get(),
        ]);
    }

    public function create(): View
    {
        $max_file_size = min(
            (int)ini_get('upload_max_filesize'),
            (int)ini_get('post_max_size')
        );

        return view('file-sender.create', [
            'max_file_size' => $max_file_size,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $file_paths = $request->file_paths;
        $zip_path = 'senderFiles/' . Str::random(45) . '.zip';
        $file_list = [];

        foreach ($file_paths as $key => $path) {
            $file_paths[$key] = storage_path('app/private/' . $path);
            $file_list[] = $key;
        }

        $zip = new \ZipArchive();
        $zip->open(storage_path('app/private/' . $zip_path), \ZipArchive::CREATE | \ZipArchive::OVERWRITE);

        foreach ($file_paths as $file) {
            $zip->addFile($file, basename($file));
        }

        if ($request->has('password')) {
            $zip->setPassword($request->password);
        }

        $zip->close();

        SendFile::create([
            'user_id' => auth()->id(),
            'customer_name' => $request->customer_name,
            'customer_email' => $request->customer_email,
            'message' => $request->message,
            'file_name' => basename($zip_path),
            'file_path' => $zip_path,
            'file_list' => $file_list,
            'file_size' => Storage::size($zip_path),
            'total_files' => count($file_paths),
            'max_downloads' => $request->max_downloads,
            'expires_at' => $request->expires_at,
            'token' => Str::random(45),
            'password' => encrypt($request->password),
        ]);

        return redirect()->route('file-sender');
    }

    public function uploadFile(Request $request): JsonResponse
    {
        $request->validate([
            'file' => 'required|file',
        ]);

        try {

            $file = $request->file('file');
            $path = $file->store('senderUploads', 'local');

            return response()->json([
                'status' => 'success',
                'file_name' => $file->getClientOriginalName(),
                'path' => $path,
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'failed',
                'error' => $e->getMessage(),
            ], 500);
        }
    }

    public function checkAccess(Request $request): JsonResponse
    {
        $request->validate([
            'token' => 'required|exists:send_files,token',
            'customer_email' => 'required|email',
        ]);

        $email = $request->customer_email;

        $file = SendFile::where('token', $request->token)
            ->where('customer_email', $email)
            ->first();

        if (!$file) {
            return response()->json([
                'status' => 'failed',
                'error' => 'File not found',
            ], 404);
        }

        if ($file->downloads >= $file->max_downloads) {
            return response()->json([
                'status' => 'failed',
                'error' => 'Max downloads reached',
            ], 403);
        }

        if ($file->expires_at < now()) {
            return response()->json([
                'status' => 'failed',
                'error' => 'File expired',
            ], 403);
        }

        $download_token = Str::random(45);
        cache()->put($download_token, $file->id, now()->addMinutes(15));

        return response()->json([
            'status' => 'success',
            'details' => $file,
            'download_token' => $download_token,
        ]);
    }

    public function downloadFile(Request $request): JsonResponse
    {
        $request->validate([
            'download_token' => 'required',
        ]);

        $file_id = cache()->pull($request->download_token);

        if (!$file_id) {
            return response()->json([
                'status' => 'failed',
                'error' => 'Invalid download token',
            ], 403);
        }

    }

}
