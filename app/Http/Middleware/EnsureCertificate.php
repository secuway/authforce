<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\Response;

class EnsureCertificate
{
    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $certificatePath = Storage::disk('local')->path('cert/certificate.pem');

        if (!file_exists($certificatePath)) {
            // Generate a new certificate
            $certificate = openssl_pkey_new([
                'private_key_bits' => 4096,
                'private_key_type' => OPENSSL_KEYTYPE_RSA,
            ]);

            openssl_pkey_export_to_file($certificate, $certificatePath);

            $details = openssl_pkey_get_details($certificate);

            file_put_contents(Storage::disk('local')->path('cert/public.pem'), $details['key']);

        }

        return $next($request);
    }
}
