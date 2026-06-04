<?php

namespace App\Console\Commands;

use App\Models\Company;
use App\Models\Usage;
use App\Services\AlsoApi;
use App\Services\DattoApi;
use App\Services\GravityZone;
use DateTime;
use GuzzleHttp\RequestOptions;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;
use Throwable;

class UsageSynchronization extends Command
{
    protected $signature = 'app:usage-sync {month?} {year?} {--debug : Show detailed debug output}';

    protected $description = 'Sync data from multiple sources to the usage table';

    protected float $bitdefender_price = 1.50000;

    protected float $datto_price = 3.00000;

    protected string $also_account_id = '';

    private bool $debugOutput = false;

    private array $stats = [
        'deleted_usage' => 0,
        'companies_created' => 0,
        'companies_updated' => 0,
        'usage_created' => 0,
        'skipped' => 0,
        'errors' => 0,

        'also_usage_created' => 0,
        'adobe_usage_created' => 0,
        'bitdefender_usage_created' => 0,
        'datto_usage_created' => 0,
        'subscription_usage_created' => 0,
    ];

    private function logInfo(string $message, array $context = []): void
    {
        $this->info($message);
        Log::info('[UsageSync] ' . $message, $context);
    }

    private function logLine(string $message, array $context = []): void
    {
        $this->line($message);
        Log::info('[UsageSync] ' . $message, $context);
    }

    private function logDebug(string $message, array $context = []): void
    {
        if ($this->debugOutput) {
            $this->line('<fg=gray>' . $message . '</>');
        }

        Log::debug('[UsageSync] ' . $message, $context);
    }

    private function logWarning(string $message, array $context = []): void
    {
        $this->warn($message);
        Log::warning('[UsageSync] ' . $message, $context);
    }

    private function logError(string $message, array $context = []): void
    {
        $this->error($message);
        Log::error('[UsageSync] ' . $message, $context);

        $this->stats['errors']++;
    }

    private function increaseUsageCounter(string $vendorKey): void
    {
        $this->stats['usage_created']++;

        if (isset($this->stats[$vendorKey])) {
            $this->stats[$vendorKey]++;
        }
    }

    private function decimalValue($value, int $decimals = 5): string
    {
        $value = str_replace(',', '.', (string) $value);

        return number_format((float) $value, $decimals, '.', '');
    }

    private function getValueByName(array $array, string $name): ?string
    {
        foreach ($array as $item) {
            if (isset($item['Name']) && $item['Name'] === $name) {
                return $item['Value'] ?? null;
            }
        }

        return null;
    }

    private function runAlso($month, $year): void
    {
        $this->logInfo('Starting ALSO usage synchronization...', [
            'month' => $month,
            'year' => $year,
        ]);

        $this->also_account_id = getSetting('also_account_id');

        if (!$this->also_account_id) {
            $this->logWarning('ALSO account id setting is empty. Skipping ALSO sync.');
            return;
        }

        $alsoApi = new AlsoApi(null);

        try {
            $invoices = $alsoApi->execute('GetLatestInvoicesForPeriod', 'POST', [
                RequestOptions::JSON => [
                    'year' => $year,
                    'month' => $month,
                    'parentAccountId' => $this->also_account_id,
                ],
            ]);
        } catch (Throwable $e) {
            $this->logError('Failed to fetch ALSO invoices: ' . $e->getMessage());
            return;
        }

        $this->logLine('ALSO invoices found: ' . count($invoices));

        foreach ($invoices as $invoice) {
            $this->logDebug('Processing ALSO invoice...', [
                'company_account_id' => $invoice['CompanyAccountId'] ?? null,
                'company_name' => $invoice['CompanyName'] ?? null,
                'charges_count' => count($invoice['Charges'] ?? []),
            ]);

            $company = Company::where('also_id', $invoice['CompanyAccountId'])->first();

            if (!$company) {
                $company = Company::where('name', 'like', '%' . $invoice['CompanyName'] . '%')->first();

                if ($company) {
                    $company->update([
                        'also_id' => $invoice['CompanyAccountId'],
                    ]);

                    $this->stats['companies_updated']++;

                    $this->logDebug('Updated existing company with ALSO id.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'also_id' => $invoice['CompanyAccountId'],
                    ]);
                } else {
                    $company = Company::create([
                        'name' => $invoice['CompanyName'],
                        'uuid' => Str::uuid(),
                        'also_id' => $invoice['CompanyAccountId'],
                    ]);

                    $this->stats['companies_created']++;

                    $this->logDebug('Created new company from ALSO invoice.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'also_id' => $company->also_id,
                    ]);
                }
            }

            foreach ($invoice['Charges'] ?? [] as $charge) {
                if (
                    ($charge['SalesPrice'] ?? 0.0) === 0.0 ||
                    !isset($charge['UDRCValue']) ||
                    ($charge['VendorName'] ?? null) === 'Adobe'
                ) {
                    $this->stats['skipped']++;

                    $this->logDebug('Skipped ALSO charge.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'service_name' => $charge['ServiceName'] ?? null,
                        'sales_price' => $charge['SalesPrice'] ?? null,
                        'udrc_value' => $charge['UDRCValue'] ?? null,
                        'vendor_name' => $charge['VendorName'] ?? null,
                    ]);

                    continue;
                }

                $dates = explode('-', $charge['ActualChargeInterval'] ?? '');

                $from_date = null;
                $to_date = null;
                $daysCount = 0;

                try {
                    if (count($dates) >= 2) {
                        $from_date = new DateTime(trim($dates[0]));
                        $to_date = new DateTime(trim($dates[1]));
                        $daysCount = $from_date->diff($to_date)->days;
                    }
                } catch (Throwable $e) {
                    $this->logWarning('Could not parse ALSO charge date interval.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'actual_charge_interval' => $charge['ActualChargeInterval'] ?? null,
                        'error' => $e->getMessage(),
                    ]);
                }

                $totalPrice = str_replace(',', '.', $charge['SalesPrice']);
                $quantity = str_replace(',', '.', $charge['UDRCValue']);
                $description = $charge['ServiceName'];

                if ((float) $quantity === 0.0) {
                    $this->stats['skipped']++;

                    $this->logWarning('Skipped ALSO charge because quantity is zero.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'description' => $description,
                    ]);

                    continue;
                }

                $price = $this->decimalValue((float) $totalPrice / (float) $quantity);
                $totalPrice = $this->decimalValue($totalPrice);

                if (($charge['Costs'] ?? 0.0) === 0.0) {
                    $description .= ' - TRIAL';
                    $price = '0.00000';
                    $totalPrice = '0.00000';
                }

                Usage::create([
                    'company_id' => $company->id,
                    'month' => $month,
                    'year' => $year,
                    'from_date' => $from_date?->format('U'),
                    'to_date' => $to_date?->format('U'),
                    'days_count' => $daysCount,
                    'vendor' => 'ALSO',
                    'description' => $description,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $totalPrice,
                ]);

                $this->increaseUsageCounter('also_usage_created');

                $this->logDebug('Created ALSO usage record.', [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'description' => $description,
                    'quantity' => $quantity,
                    'price' => $price,
                    'total' => $totalPrice,
                ]);
            }
        }

        $this->logInfo('Finished ALSO usage synchronization.', [
            'created' => $this->stats['also_usage_created'],
        ]);
    }

    private function runAdobeAlso($month, $year): void
    {
        $this->logInfo('Starting Adobe ALSO synchronization...');

        $companies = Company::where('also_id', '!=', null)->get();
        $alsoApi = new AlsoApi(null);

        $this->logLine('Companies with ALSO id: ' . $companies->count());

        foreach ($companies as $company) {
            if ($company->also_id === '') {
                $this->stats['skipped']++;
                $this->logDebug('Skipped company because ALSO id is empty.', [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                ]);
                continue;
            }

            try {
                $subscriptions = $alsoApi->execute('GetSubscriptions', 'POST', [
                    RequestOptions::JSON => [
                        'parentAccountId' => $company->also_id,
                        'excludeUserLevel' => true,
                    ],
                ]);
            } catch (Throwable $e) {
                $this->logError('Failed to fetch Adobe ALSO subscriptions: ' . $e->getMessage(), [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'also_id' => $company->also_id,
                ]);
                continue;
            }

            $this->logDebug('Adobe ALSO subscriptions fetched.', [
                'company_id' => $company->id,
                'company_name' => $company->name,
                'subscriptions_count' => count($subscriptions),
            ]);

            foreach ($subscriptions as $subscription) {
                foreach ($subscription['PriceableItems'] ?? [] as $priceItem) {
                    if (($priceItem['PriceableItemType'] ?? null) !== 'Prepaid') {
                        $this->stats['skipped']++;
                        continue;
                    }

                    $quantity = $this->getValueByName($subscription['Fields'] ?? [], $priceItem['FieldName']);

                    if ($quantity === null || $quantity === '0') {
                        $this->stats['skipped']++;

                        $this->logDebug('Skipped Adobe ALSO price item because quantity is empty or zero.', [
                            'company_id' => $company->id,
                            'company_name' => $company->name,
                            'service' => $subscription['ServiceDisplayName'] ?? null,
                            'field_name' => $priceItem['FieldName'] ?? null,
                            'quantity' => $quantity,
                        ]);

                        continue;
                    }

                    $from_date = date('U', strtotime($year . '-' . $month . '-01'));
                    $to_date = date('U', strtotime($year . '-' . $month . '-01 +1 month -1 day'));
                    $daysCount = cal_days_in_month(CAL_GREGORIAN, (int) $month, (int) $year);

                    $price = str_replace(',', '.', $priceItem['SalesPrice']);
                    $quantity = str_replace(',', '.', $quantity);
                    $total = $this->decimalValue((float) $price * (float) $quantity);

                    Usage::create([
                        'company_id' => $company->id,
                        'month' => $month,
                        'year' => $year,
                        'from_date' => $from_date,
                        'to_date' => $to_date,
                        'days_count' => $daysCount,
                        'vendor' => 'ALSO',
                        'description' => $subscription['ServiceDisplayName'],
                        'quantity' => $quantity,
                        'price' => $this->decimalValue($price),
                        'total' => $total,
                    ]);

                    $this->increaseUsageCounter('adobe_usage_created');

                    $this->logDebug('Created Adobe ALSO usage record.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'description' => $subscription['ServiceDisplayName'],
                        'quantity' => $quantity,
                        'price' => $price,
                        'total' => $total,
                    ]);
                }
            }

            usleep(500000);
        }

        $this->logInfo('Finished Adobe ALSO synchronization.', [
            'created' => $this->stats['adobe_usage_created'],
        ]);
    }

    private function runBitdefender($month, $year): void
    {
        $this->logInfo('Starting Bitdefender synchronization...');

        $gz = new GravityZone(null);

        try {
            $data = $gz->getNetwork();
        } catch (Throwable $e) {
            $this->logError('Failed to fetch Bitdefender network: ' . $e->getMessage());
            return;
        }

        $networkCompanies = $data['result'] ?? [];

        $this->logLine('Bitdefender network companies found: ' . count($networkCompanies));

        foreach ($networkCompanies as $company) {
            $existing = Company::where('bitdefender_id', $company['id'])
                ->orWhere('name', 'like', '%' . $company['name'] . '%')
                ->first();

            if (!$existing) {
                Company::create([
                    'name' => $company['name'],
                    'uuid' => Str::uuid(),
                    'bitdefender_id' => $company['id'],
                ]);

                $this->stats['companies_created']++;

                $this->logDebug('Created new Bitdefender company.', [
                    'company_name' => $company['name'],
                    'bitdefender_id' => $company['id'],
                ]);
            }

            if ($existing && ($existing->bitdefender_id === null || $existing->bitdefender_id === '')) {
                $existing->update([
                    'bitdefender_id' => $company['id'],
                ]);

                $this->stats['companies_updated']++;

                $this->logDebug('Updated existing company with Bitdefender id.', [
                    'company_id' => $existing->id,
                    'company_name' => $existing->name,
                    'bitdefender_id' => $company['id'],
                ]);
            }
        }

        $companies = Company::where('bitdefender_id', '!=', null)->get();
        $bitdefender_price = getSetting('bitdefender_price');
        $vendor = 'Bitdefender';

        if ($bitdefender_price) {
            $this->bitdefender_price = (float) str_replace(',', '.', $bitdefender_price);
        }

        $this->logLine('Companies with Bitdefender id: ' . $companies->count());
        $this->logLine('Bitdefender price: ' . $this->decimalValue($this->bitdefender_price));

        foreach ($companies as $company) {
            try {
                $data = $gz->getMonthlyUsage($company->bitdefender_id);
            } catch (Throwable $e) {
                $this->logError('Failed to fetch Bitdefender monthly usage: ' . $e->getMessage(), [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'bitdefender_id' => $company->bitdefender_id,
                ]);
                continue;
            }

            $usageResult = $data['result'] ?? [];

            $bitdefenderProducts = [
                [
                    'key' => 'endpointMonthlyUsage',
                    'description' => 'Bitdefender - Endpoint Security',
                ],
                [
                    'key' => 'atsMonthlyUsage',
                    'description' => 'Bitdefender - Advanced Threat Security',
                ],
            ];

            $createdForCompany = 0;

            foreach ($bitdefenderProducts as $product) {
                $usageKey = $product['key'];
                $description = $product['description'];

                if (!isset($usageResult[$usageKey])) {
                    $this->stats['skipped']++;

                    $this->logDebug('Skipped Bitdefender product because usage key is missing.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'bitdefender_id' => $company->bitdefender_id,
                        'usage_key' => $usageKey,
                        'description' => $description,
                        'available_keys' => array_keys($usageResult),
                    ]);

                    continue;
                }

                $quantity = $usageResult[$usageKey];

                if ((float) $quantity === 0.0) {
                    $this->stats['skipped']++;

                    $this->logDebug('Skipped Bitdefender product because quantity is zero.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'bitdefender_id' => $company->bitdefender_id,
                        'usage_key' => $usageKey,
                        'description' => $description,
                        'quantity' => $quantity,
                    ]);

                    continue;
                }

                $totalPrice = $this->decimalValue((float) $quantity * $this->bitdefender_price);
                $daysCount = cal_days_in_month(CAL_GREGORIAN, (int) $month, (int) $year);

                Usage::create([
                    'company_id' => $company->id,
                    'month' => $month,
                    'year' => $year,
                    'days_count' => $daysCount,
                    'vendor' => $vendor,
                    'description' => $description,
                    'quantity' => $quantity,
                    'price' => $this->decimalValue($this->bitdefender_price),
                    'total' => $totalPrice,
                ]);

                $createdForCompany++;

                $this->increaseUsageCounter('bitdefender_usage_created');

                $this->logDebug('Created Bitdefender usage record.', [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'bitdefender_id' => $company->bitdefender_id,
                    'usage_key' => $usageKey,
                    'description' => $description,
                    'quantity' => $quantity,
                    'price' => $this->bitdefender_price,
                    'total' => $totalPrice,
                ]);
            }

            if ($createdForCompany === 0) {
                $this->logDebug('No Bitdefender usage records created for company.', [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'bitdefender_id' => $company->bitdefender_id,
                    'usage_result' => $usageResult,
                ]);
            }

            usleep(500000);
        }

        $this->logInfo('Finished Bitdefender synchronization.', [
            'created' => $this->stats['bitdefender_usage_created'],
        ]);
    }

    private function runDatto($month, $year): void
    {
        $this->logInfo('Starting Datto synchronization...');

        $datto = new DattoApi(null);

        try {
            $domains = $datto->execute('saas/domains');
        } catch (Throwable $e) {
            $this->logError('Failed to fetch Datto domains: ' . $e->getMessage());
            return;
        }

        $this->logLine('Datto domains found: ' . count($domains));

        foreach ($domains as $domain) {
            $existing = Company::where('datto_id', $domain['saasCustomerId'])
                ->orWhere('name', 'like', '%' . $domain['saasCustomerName'] . '%')
                ->first();

            if (!$existing) {
                Company::create([
                    'name' => $domain['saasCustomerName'],
                    'uuid' => Str::uuid(),
                    'datto_id' => $domain['saasCustomerId'],
                ]);

                $this->stats['companies_created']++;

                $this->logDebug('Created new Datto company.', [
                    'company_name' => $domain['saasCustomerName'],
                    'datto_id' => $domain['saasCustomerId'],
                ]);
            }

            if ($existing && ($existing->datto_id === null || $existing->datto_id === '')) {
                $existing->update([
                    'datto_id' => $domain['saasCustomerId'],
                ]);

                $this->stats['companies_updated']++;

                $this->logDebug('Updated existing company with Datto id.', [
                    'company_id' => $existing->id,
                    'company_name' => $existing->name,
                    'datto_id' => $domain['saasCustomerId'],
                ]);
            }
        }

        $companies = Company::where('datto_id', '!=', null)->get();
        $datto_price = getSetting('datto_price');
        $vendor = 'Datto';

        if ($datto_price) {
            $this->datto_price = (float) str_replace(',', '.', $datto_price);
        }

        $this->logLine('Companies with Datto id: ' . $companies->count());
        $this->logLine('Datto price: ' . $this->decimalValue($this->datto_price));

        foreach ($companies as $company) {
            $requestPath = 'saas/' . $company->datto_id . '/seats';

            try {
                $seats = $datto->execute($requestPath);
            } catch (Throwable $e) {
                $this->logError('Failed to fetch Datto seats: ' . $e->getMessage(), [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'datto_id' => $company->datto_id,
                ]);
                continue;
            }

            $quantity = 0;

            foreach ($seats as $seat) {
                if (($seat['billable'] ?? '') !== '') {
                    $quantity += (int) $seat['billable'];
                }
            }

            if ($quantity === 0) {
                $this->stats['skipped']++;

                $this->logDebug('Skipped Datto company because billable quantity is zero.', [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'datto_id' => $company->datto_id,
                    'seats_count' => count($seats),
                ]);

                continue;
            }

            $totalPrice = $this->decimalValue($quantity * $this->datto_price);
            $daysCount = cal_days_in_month(CAL_GREGORIAN, (int) $month, (int) $year);

            Usage::create([
                'company_id' => $company->id,
                'month' => $month,
                'year' => $year,
                'days_count' => $daysCount,
                'vendor' => $vendor,
                'description' => 'Datto SaaS Protection',
                'quantity' => $quantity,
                'price' => $this->decimalValue($this->datto_price),
                'total' => $totalPrice,
            ]);

            $this->increaseUsageCounter('datto_usage_created');

            $this->logDebug('Created Datto usage record.', [
                'company_id' => $company->id,
                'company_name' => $company->name,
                'quantity' => $quantity,
                'price' => $this->datto_price,
                'total' => $totalPrice,
            ]);
        }

        $this->logInfo('Finished Datto synchronization.', [
            'created' => $this->stats['datto_usage_created'],
        ]);
    }

    public function runSubscriptions($month, $year): void
    {
        $this->logInfo('Starting manual subscription synchronization...');

        $companies = Company::with('subscriptions')->get();
        $daysCount = cal_days_in_month(CAL_GREGORIAN, (int) $month, (int) $year);

        $this->logLine('Companies loaded for subscriptions: ' . $companies->count());

        foreach ($companies as $company) {
            foreach ($company->subscriptions as $subscription) {
                if ($subscription->end_date && $subscription->end_date < date('Y-m-d')) {
                    $this->stats['skipped']++;

                    $this->logDebug('Skipped expired subscription.', [
                        'company_id' => $company->id,
                        'company_name' => $company->name,
                        'subscription_id' => $subscription->id,
                        'end_date' => $subscription->end_date,
                    ]);

                    continue;
                }

                $totalPrice = $this->decimalValue($subscription->price * $subscription->quantity);

                Usage::create([
                    'company_id' => $company->id,
                    'month' => $month,
                    'year' => $year,
                    'days_count' => $daysCount,
                    'vendor' => $subscription->vendor,
                    'description' => $subscription->description,
                    'quantity' => $subscription->quantity,
                    'price' => $this->decimalValue($subscription->price),
                    'total' => $totalPrice,
                ]);

                $this->increaseUsageCounter('subscription_usage_created');

                $this->logDebug('Created manual subscription usage record.', [
                    'company_id' => $company->id,
                    'company_name' => $company->name,
                    'subscription_id' => $subscription->id,
                    'vendor' => $subscription->vendor,
                    'description' => $subscription->description,
                    'quantity' => $subscription->quantity,
                    'price' => $subscription->price,
                    'total' => $totalPrice,
                ]);
            }
        }

        $this->logInfo('Finished manual subscription synchronization.', [
            'created' => $this->stats['subscription_usage_created'],
        ]);
    }

    public function handle()
    {
        $this->debugOutput = (bool) $this->option('debug');

        $inputMonth = $this->argument('month');
        $inputYear = $this->argument('year');

        $month = $inputMonth ?? date('m', strtotime('-1 month'));
        $year = $inputYear ?? date('Y', strtotime('-1 month'));

        $this->logInfo('Usage synchronization started.', [
            'month' => $month,
            'year' => $year,
            'debug' => $this->debugOutput,
        ]);

        $this->newLine();

        $deleted = Usage::where('month', $month)
            ->where('year', $year)
            ->delete();

        $this->stats['deleted_usage'] = $deleted;

        $this->logWarning("Deleted existing usage records for {$month}-{$year}: {$deleted}");

        $this->newLine();

        $this->runAlso($month, $year);
        $this->newLine();

        $this->runAdobeAlso($month, $year);
        $this->newLine();

        $this->runBitdefender($month, $year);
        $this->newLine();

        $this->runDatto($month, $year);
        $this->newLine();

        $this->runSubscriptions($month, $year);
        $this->newLine();

        $this->logInfo('Usage synchronization finished.');

        $this->table(
            ['Metric', 'Value'],
            [
                ['Deleted old usage records', $this->stats['deleted_usage']],
                ['Companies created', $this->stats['companies_created']],
                ['Companies updated', $this->stats['companies_updated']],
                ['Usage records created', $this->stats['usage_created']],
                ['Skipped items', $this->stats['skipped']],
                ['Errors', $this->stats['errors']],
                ['ALSO records', $this->stats['also_usage_created']],
                ['Adobe ALSO records', $this->stats['adobe_usage_created']],
                ['Bitdefender records', $this->stats['bitdefender_usage_created']],
                ['Datto records', $this->stats['datto_usage_created']],
                ['Subscription records', $this->stats['subscription_usage_created']],
            ]
        );

        Log::info('[UsageSync] Final synchronization stats.', $this->stats);

        if ($this->stats['errors'] > 0) {
            $this->warn('Usage data synchronized with errors. Check storage/logs/laravel.log');
            return Command::FAILURE;
        }

        $this->info('Usage data has been synchronized.');

        return Command::SUCCESS;
    }
}
