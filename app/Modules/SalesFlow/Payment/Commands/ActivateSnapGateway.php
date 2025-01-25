<?php

namespace App\Modules\SalesFlow\Payment\Commands;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;
use Illuminate\Console\Command;

class ActivateSnapGateway extends Command
{
    protected $signature = 'gateway:active-snap {--username=} {--password=} {--clientId=} {--clientSecret=} {--feePercentage=}';

    protected $description = 'Activate snap gateway';

    public function handle(): void
    {
        $this->info(' ');
        $this->info('Starting ...');

        $authInfo = $this->getAuthInfo();
        $snapGateway = Gateway::query()
            ->firstOrCreate(
                ['driver' => SnapPay::DRIVER_NAME],
                [
                    'name_fa' => 'اسنپ',
                    'name_en' => 'snap',
                    'is_active' => true,
                    'is_default' => false,
                    'auth_info' => $authInfo,
                ]
            );

        $snapGateway->auth_info = $authInfo;
        $snapGateway->is_active = true;
        $snapGateway->save();

        $this->info('Done.');
    }

    private function getAuthInfo(): array
    {
        return [
            'username' => $this->option('username') ?? config('payment.drivers.snappay.username'),
            'password' => $this->option('password') ?? config('payment.drivers.snappay.password'),
            'clientId' => $this->option('clientId') ?? config('payment.drivers.snappay.client_id'),
            'clientSecret' => $this->option('clientSecret') ?? config('payment.drivers.snappay.client_secret'),
            'feePercentage' => $this->option('feePercentage') ?? config('payment.drivers.snappay.fee_percentage'),
            'isInstallmentPaymentAvailable' => 'on',
        ];
    }
}
