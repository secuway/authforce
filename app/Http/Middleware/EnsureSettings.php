<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureSettings
{

    private array $settings = [
        'bitdefender_push_status' => [
            'label' => 'Bitdefender Push Notificaties',
            'value' => 0,
            'type' => 'boolean',
        ],
        'bitdefender_notification_email' => [
            'label' => 'Bitdefender Notificatie E-mail',
            'value' => 'jeffrey@jellema.it',
            'type' => 'string',
        ],
        'bitdefender_notification_from_email' => [
            'label' => 'Bitdefender Notificatie Van E-mail',
            'value' => 'gravityzone@jellema.it',
            'type' => 'string',
        ],
        'bitdefender_notification_from_name' => [
            'label' => 'Bitdefender Notificatie Van Naam',
            'value' => 'Jellema IT - GravityZone',
            'type' => 'string',
        ],
        'bitdefender_notification_subject' => [
            'label' => 'Bitdefender Notificatie Onderwerp',
            'value' => 'Bitdefender GravityZone Notificatie',
            'type' => 'string',
        ],
        'also_account_id' => [
            'label' => 'ALSO Account ID',
            'value' => '205773',
            'type' => 'string',
        ],
    ];

    /**
     * Handle an incoming request.
     *
     * @param Closure(Request): (Response) $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        foreach ($this->settings as $key => $setting) {
            if (getSetting($key) === null) {

                Setting::create([
                    'key' => $key,
                    'label' => $setting['label'],
                    'value' => $setting['value'],
                    'type' => $setting['type'],
                ]);

            }
        }


        return $next($request);
    }
}
