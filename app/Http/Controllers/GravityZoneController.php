<?php

namespace App\Http\Controllers;

use App\Mail\NotificationMail;
use App\Models\BitdefenderEvent;
use App\Models\Company;
use App\Models\SelectedBitdefenderEvent;
use App\Models\BitdefenderSecurityEvent;
use App\Models\Setting;
use App\Services\GravityZone;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\Response;

class GravityZoneController extends Controller
{
    public function index(): View
    {
        $events = BitdefenderEvent::orderBy('category')->orderBy('label')->get();
        $eventsByCategory = $events->groupBy('category');

        $selectedIds = SelectedBitdefenderEvent::pluck('event_id')->all();
        $selectedKeys = BitdefenderEvent::whereIn('id', $selectedIds)->pluck('key')->all();

        $pushStatus = getSetting('bitdefender_push_status');

        return view('admin.settings.bitdefender', [
            'eventsByCategory' => $eventsByCategory,
            'selectedEvents' => $selectedKeys,
            'pushStatus' => $pushStatus
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $selectedEvents = $request->input('events', []);
        $pushStatus = $request->input('push_status', 0);

        SelectedBitdefenderEvent::query()->delete();

        foreach ($selectedEvents as $eventKey) {
            $event = BitdefenderEvent::where('key', $eventKey)->first();
            if ($event) {
                SelectedBitdefenderEvent::create([
                    'event_id' => $event->id,
                ]);
            }
        }

        setSetting('bitdefender_push_status', $pushStatus);

        $this->register();

        return  redirect()->route('admin.bitdefender')->with('success', 'Bitdefender instellingen zijn succesvol bijgewerkt.');
    }

    public function register(): RedirectResponse
    {
        $gz = new GravityZone(null);

        $selectedIds = SelectedBitdefenderEvent::pluck('event_id')->all();
        $selectedKeys = BitdefenderEvent::whereIn('id', $selectedIds)->pluck('key')->all();
        $status = getSetting('bitdefender_push_status');

        $response = $gz->registerPush($selectedKeys ?? [], $status);

        if (isset($response['error'])) {
            dd($response);
            return redirect()->route('admin.bitdefender')->with('error', 'Er is een fout opgetreden bij het registreren van de push notificaties.');
        }

        Log::channel('gravityzone')->info('Push notificaties geregistreerd', [
            'response' => $response,
        ]);

        return redirect()->route('admin.bitdefender')->with('success', 'Push notificaties zijn succesvol geregistreerd.');
    }

    private function moduleText($module): string
    {
        return match ($module) {
            'modules' => 'Wijziging in beveiligingsmodules op een endpoint.',
            'sva' => 'Evenement met betrekking tot een Security Virtual Appliance (SVA).',
            'registration' => 'Een nieuw apparaat is geregistreerd in GravityZone.',
            'supa-update-status' => 'Statusupdate van de SUPA (Security Update Proxy Appliance).',
            'av' => 'Antivirusdetectie of scanresultaat.',
            'aph' => 'Gedetecteerde geavanceerde heuristische dreiging (APT).',
            'fw' => 'Firewall-gebeurtenis, zoals geblokkeerde verbindingen.',
            'avc' => 'Gedragsdetectie door Advanced Virus Control.',
            'uc' => 'Update Controller status, zoals geslaagde of mislukte updates.',
            'dp' => 'Data Protection-incident, zoals toegang tot gevoelige gegevens.',
            'sva-load' => 'Prestatie- of belastinginformatie van een SVA.',
            'task-status' => 'Statusupdate van een geplande taak (bijv. scan of installatie).',
            'exchange-malware' => 'Malware gedetecteerd in een Exchange-mailbox.',
            'network-sandboxing' => 'Resultaat van bestandssandboxing (detonatie van verdacht bestand).',
            'adcloud' => 'Clouddetectie van Bitdefender Advanced Defense.',
            'exchange-user-credentials' => 'Waarschuwing over misbruik of lek van Exchange-gebruikersgegevens.',
            'endpoint-moved-out' => 'Endpoint is verplaatst uit een groep of beleid.',
            'endpoint-moved-in' => 'Endpoint is toegevoegd aan een groep of beleid.',
            'troubleshooting-activity' => 'Activiteit gelogd voor probleemoplossing (bijv. debuglogs).',
            'uninstall' => 'Een endpoint-agent is verwijderd.',
            'install' => 'Een endpoint-agent is geïnstalleerd.',
            'hwid-change' => 'Hardware-ID van het apparaat is gewijzigd.',
            'new-incident' => 'Nieuw beveiligingsincident geregistreerd.',
            'antiexploit' => 'Exploit-poging gedetecteerd en geblokkeerd.',
            'network-monitor' => 'Verdachte netwerkactiviteit gedetecteerd.',
            'ransomware-mitigation' => 'Ransomware-dreiging gedetecteerd en herstel uitgevoerd.',
            'security-container-update-available' => 'Nieuwe update beschikbaar voor beveiligingscomponenten.',
            default => $module,
        };
    }

    private function sendNotification(): bool
    {

        return true;
    }

    public function handle(Request $request): Response
    {
        $payload = $request->all();

        Log::channel('gravityzone')->info('GravityZone Callback', [
            'payload' => $payload,
        ]);

        $params = $payload['params'] ?? ['events' => []];

        foreach ($params['events'] as $event) {

            $status = 'active';

            if (isset($event['cleaned']) && $event['cleaned'] || isset($event['deleted']) && $event['deleted']) {
                $status = 'closed';
            }

            BitdefenderSecurityEvent::create([
                'module' => $event['module'],
                'bitdefender_id' => $event['companyId'],
                'computer_name' => $event['computer_name'],
                'computer_ip' => $event['computer_ip'],
                'computer_id' => $event['computer_id'],
                'status' => $status,
                'mail_sent' => false,
                'event_response' => json_encode($event),
            ]);

        }


//        $uniqueEvents = [];
//        $eventMail = '';
//        $title = '';
//
//        $lines = flatten_to_lines($payload);
//        $snippet = implode(PHP_EOL, $lines);
//
//        //TODO: Juiste Filter op bedrijfsnaam zodat niet meerdere bedrijven in één mail komen. Plus mail niet versturen indien status deleted.
//
//        foreach ($params['events'] as $event) {
//            $company = Company::where('bitdefender_id', $event['companyId'])->first();
//            $companyName = 'Onbekend';
//
//            if($company){
//                $companyName = $company->name;
//            }
//
//            if (!in_array($event['computer_name'], $uniqueEvents)) {
//                $eventMail .= "Bedrijfsnaam: {$companyName}\n";
//                $eventMail .= "Object: {$event['computer_name']}\n\n";
//            }
//
//            $eventNo = count($uniqueEvents) + 1;
//            $eventMail .= "Melding {$eventNo}: {$this->moduleText($event['module'])}\n";
//
//            $uniqueEvents[] = $event['computer_name'];
//
//            $title = $this->moduleText($event['module']) . ' - ' . $event['computer_name'];
//
//        }
//
//        $notificationAddress = getSetting('bitdefender_notification_email') ?? 'jeffrey@jellema.it';
//        $notificationSubject = getSetting('bitdefender_notification_subject') ?? 'GravityZone Notificatie';
//
//        Mail::to($notificationAddress)->send(
//            new NotificationMail(
//                subject: $notificationSubject,
//                title: $title,
//                intro: $eventMail,
//                snippet: $snippet,
//                appName: "Jellema Automatisering",
//            )
//        );

        return response()->json(['status' => 'success'], 200);
    }
}
