<?php

namespace Database\Seeders;

use App\Models\BitdefenderEvent;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BitdefenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $groups = [
            'Systeem & modules' => [
                ['key' => 'modules', 'label' => 'Modules', 'description' => 'Wijzigingen of updates in de geïnstalleerde beveiligingsmodules op een endpoint.'],
                ['key' => 'sva', 'label' => 'SVA', 'description' => 'Status- of prestatiegebeurtenissen van de Security Virtual Appliance.'],
                ['key' => 'registration', 'label' => 'Registratie', 'description' => '(Her)registratie van een endpoint in de GravityZone-console.'],
                ['key' => 'supa-update-status', 'label' => 'SUPA-update-status', 'description' => 'Status van updates voor de Security Update Protection Agent (handtekeningen/modules).'],
                ['key' => 'sva-load', 'label' => 'SVA laden', 'description' => 'De Security Virtual Appliance wordt geladen, gestart of herstart.'],
                ['key' => 'task-status', 'label' => 'Taakstatus', 'description' => 'Voortgang/voltooiing van beheertaken zoals scans, updates of beleidsdistributie.'],
            ],
            'Beveiliging & detecties' => [
                ['key' => 'av', 'label' => 'Antivirus (AV)', 'description' => 'Detectie, quarantaine of verwijdering van malware.'],
                ['key' => 'aph', 'label' => 'Antiphishing (APH)', 'description' => 'Detectie van phishing- of frauduleuze URL’s.'],
                ['key' => 'fw', 'label' => 'Firewall (FW)', 'description' => 'Geblokkeerde netwerkverbindingen of wijzigingen in netwerkregels.'],
                ['key' => 'avc', 'label' => 'Advanced Threat Control (AVC)', 'description' => 'Detectie van verdacht/abnormaal gedrag of exploit-activiteit.'],
                ['key' => 'uc', 'label' => 'Update Controller (UC)', 'description' => 'Succes/fouten bij het bijwerken van beveiligingsonderdelen.'],
                ['key' => 'dp', 'label' => 'Data Protection (DP)', 'description' => 'Overtredingen van DLP-regels of pogingen om gevoelige data te verzenden.'],
                ['key' => 'antiexploit', 'label' => 'Antiexploit', 'description' => 'Pogingen tot misbruik van kwetsbaarheden geblokkeerd.'],
                ['key' => 'network-monitor', 'label' => 'Network Monitor', 'description' => 'Ongewoon/verdacht netwerkverkeer of -activiteiten.'],
                ['key' => 'ransomware-mitigation', 'label' => 'Ransomware-mitigatie', 'description' => 'Detectie/blokkering van ransomware en eventuele herstelacties.'],
                ['key' => 'security-container-update-available', 'label' => 'Beveiligingscontainer-update', 'description' => 'Er is een nieuwe beveiligingscontainer/componentupdate beschikbaar.'],
            ],
            'Integraties & analyse' => [
                ['key' => 'exchange-malware', 'label' => 'Exchange – Malware', 'description' => 'Malware gedetecteerd in Microsoft Exchange e-mailverkeer.'],
                ['key' => 'exchange-user-credentials', 'label' => 'Exchange – Gebruikersgegevens', 'description' => 'Meldingen rond authenticatie/credentials binnen Exchange-integratie.'],
                ['key' => 'network-sandboxing', 'label' => 'Network Sandboxing', 'description' => 'Bestanden/processen geanalyseerd in (cloud/lokale) sandbox.'],
                ['key' => 'adcloud', 'label' => 'Advanced Detection Cloud', 'description' => 'Activiteit/statuswijziging in de cloud-gedreven dreigingsanalyse.'],
            ],
            'Endpoints & lifecycle' => [
                ['key' => 'endpoint-moved-out', 'label' => 'Endpoint verplaatst (uit)', 'description' => 'Endpoint verplaatst naar andere groep of buiten huidig beleid.'],
                ['key' => 'endpoint-moved-in', 'label' => 'Endpoint verplaatst (in)', 'description' => 'Endpoint toegevoegd/verplaatst naar nieuwe groep.'],
                ['key' => 'uninstall', 'label' => 'De-installatie', 'description' => 'Bitdefender-agent of module is verwijderd.'],
                ['key' => 'install', 'label' => 'Installatie', 'description' => 'Bitdefender-agent of module is geïnstalleerd.'],
                ['key' => 'hwid-change', 'label' => 'HWID-wijziging', 'description' => 'Hardware-ID van een endpoint is gewijzigd (hardware/VM-wijziging).'],
            ],
            'Incidenten & support' => [
                ['key' => 'new-incident', 'label' => 'Nieuw incident', 'description' => 'Nieuw beveiligingsincident (dreiging, beleidsovertreding of verdachte activiteit).'],
                ['key' => 'troubleshooting-activity', 'label' => 'Troubleshooting-activiteit', 'description' => 'Diagnostische/probleemoplossingsacties uitgevoerd door beheerder of systeem.'],
            ],
        ];

        foreach ($groups as $category => $items) {
            foreach ($items as $item) {
                BitdefenderEvent::updateOrCreate(
                    ['key' => $item['key']],
                    [
                        'label'       => $item['label'],
                        'category'    => $category,
                        'description' => $item['description'] ?? null,
                    ]
                );
            }
        }

    }
}
