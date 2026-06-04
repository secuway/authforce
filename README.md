<p align="center"><a href="https://laravel.com" target="_blank"><img src="https://secuway.jellema.net/assets/logo/logo.png" width="250" alt="Jellema Logo"></a></p>

<p align="center">
<a href="https://github.com/laravel/framework/actions"><img src="https://github.com/laravel/framework/workflows/tests/badge.svg" alt="Build Status"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/dt/laravel/framework" alt="Total Downloads"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/v/laravel/framework" alt="Latest Stable Version"></a>
<a href="https://packagist.org/packages/laravel/framework"><img src="https://img.shields.io/packagist/l/laravel/framework" alt="License"></a>
</p>

## Secuway Jellema

Secuway Jellema is a Laravel-based web application designed to provide a secure and efficient platform for managing and monitoring security systems. It leverages the power of the Laravel framework to deliver a robust, scalable, and user-friendly experience.

## ENV
```dotenv
POSTCODE_API_KEY=""
BITDEFENDER_API_KEY=""
BITDEFENDER_API_URL=https://cloudgz.gravityzone.bitdefender.com/api/v1.0/jsonrpc/

DATTO_PUBLIC_KEY=""
DATTO_SECRET_KEY=""
DATTO_API_URL=https://api.datto.com/v1/

ALSO_USERNAME=""
ALSO_PASSWORD=""
ALSO_API_URL=https://marketplace.also.nl/SimpleAPI/SimpleAPIService.svc/rest/

CERT_PATH="certs/deterministic_password_generator.p12"
CERT_PASSWORD="YourPassword"
```

## Creating a certificate

```bash
mkdir -p storage/app/certs
```
```bash
cd storage/app/certs
```
```bash
openssl genpkey -algorithm RSA -out private.key -pkeyopt rsa_keygen_bits:2048
```
```bash
openssl req -new -key private.key -out request.csr -subj "/C=NL/ST=Overijssel/L=Nieuwleusen/O=Jellema Automatisering/OU=IT/CN=secuway.jellema.net"
```
```bash
openssl x509 -req -in request.csr -signkey private.key -out certificate.crt -days 24855
```
```bash
openssl pkcs12 -export -inkey private.key -in certificate.crt -name "Deterministic Password Generator" -out deterministic_password_generator.p12 -passout pass:YourPassword
```


