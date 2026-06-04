<?php

namespace App\Services;

use Exception;
use Illuminate\Support\Facades\Storage;

/**
 * Class DeterministicPasswordGenerator
 * Generates deterministic passwords based on a PKCS#12 certificate and input parameters.
 *
 * Creating a certificate:
 * ```bash
 * openssl genpkey -algorithm RSA -out private.key -pkeyopt rsa_keygen_bits:2048
 * openssl req -new -key private.key -out request.csr -subj "/C=NL/ST=Overijssel/L=Nieuwleusen/O=Jellema Automatisering/OU=IT/CN=secuway.jellema.net"
 * openssl x509 -req -in request.csr -signkey private.key -out certificate.crt -days 24855
 * openssl pkcs12 -export -inkey = private.key -in certificate.crt -name "Deterministic Password Generator" -out deterministic_password_generator.p12 -passout pass:YourPassword
 * ```
 *
 *
 */

class DeterministicPasswordGenerator
{
    protected string $certPath;
    protected string $certPassword;
    protected $privateKey;

    /**
     * DeterministicPasswordGenerator constructor.
     * @param string $certPath Path to the PKCS#12 certificate file
     * @param string $certPassword Password for the PKCS#12 certificate
     * @throws Exception
     */
    public function __construct(string $certPath, string $certPassword)
    {
        $this->certPath = $certPath;
        $this->certPassword = $certPassword;
        $this->loadPrivateKey();
    }

    /**
     * Loads the private key from the PKCS#12 certificate file.
     * @throws Exception
     */
    protected function loadPrivateKey(): void
    {
        $file = Storage::disk('local')->path($this->certPath);
        $pkcs12 = @file_get_contents($file);

        if ($pkcs12 === false) {
            throw new Exception("Certificate file not found at {$this->certPath}");
        }

        if (! openssl_pkcs12_read($pkcs12, $certs, $this->certPassword)) {
            throw new Exception("Unable to read PKCS#12 certificate at {$this->certPath}");
        }

        $this->privateKey = openssl_pkey_get_private($certs['pkey']);
        if ($this->privateKey === false) {
            throw new Exception("Invalid private key in certificate");
        }
    }

    public function generate(
        string $zipCode,
        string $houseNumber,
        ?string $addition = '',
        ?string $genKey = '',
        int $length = 12,
        $minimalSpecial = false
    ): string {

        $data = implode('|', [$genKey, $zipCode, $houseNumber, $addition]);

        if (! openssl_sign($data, $signature, $this->privateKey, OPENSSL_ALGO_SHA256)) {
            throw new Exception("Failed to sign the data");
        }

        $hex = hash('sha256', $signature);

        $bytes = [];
        for ($i = 0; $i < strlen($hex); $i += 2) {
            $bytes[] = hexdec(substr($hex, $i, 2));
        }

        $upper      = 'ABCDEFGHJKMNPQRSTUVWXYZ';
        $lower      = 'abcdefghjkmnpqrstuvwxyz';
        $digits     = '123456789';
        $special    = '!@#$%&()=+[]{};:,.<>?';

        if ($minimalSpecial) {
            $special = '!@#$&()=+';
        }

        $allChars   = $upper . $lower . $digits . $special;
        $allLen     = strlen($allChars);

        $posUpper   = $bytes[0] % $length;
        $posSpecial = $bytes[1] % $length;

        if ($posUpper === $posSpecial) {
            $posSpecial = $bytes[2] % $length;
        }

        $pw = array_fill(0, $length, '');
        for ($i = 0; $i < $length; $i++) {
            $b = $bytes[3 + $i];
            $pw[$i] = $allChars[$b % $allLen];
        }

        $pw[$posUpper]   = $upper[   $bytes[3 + $length]   % strlen($upper)  ];
        $pw[$posSpecial] = $special[ $bytes[4 + $length]   % strlen($special)];

        return implode('', $pw);
    }


}
