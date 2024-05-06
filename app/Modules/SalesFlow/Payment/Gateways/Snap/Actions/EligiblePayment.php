<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Actions;

use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;

class EligiblePayment
{
    protected object $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * @param float $amount
     * @return array
     * @throws SnapPayException
     * @throws GuzzleException
     */
    public function sendRequest(float $amount): array
    {
        $settings = config('payment.drivers.snappay');
        $gatewayModel = Gateway::query()
            ->where('is_active', '=', true)
            ->where('driver', '=', 'snappay')
            ->first();
        if (null === $gatewayModel) {
            throw SnapPayException::failedResponse('امکان پرداخت اقساطی وجود ندارد.');
        }
        $settings = array_merge($settings, $gatewayModel->auth_info->toArray());
        $gateway = resolve(SnapPay::class, ['settings' => $settings]);

        $response = $this->client->request(
            'GET',
            config('payment.drivers.snappay.merchantEligibleUrl'),
            [
                'headers' => [
                    'Authorization' => "Bearer {$gateway->getBearerToken()}",
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'query' => [
                    // Convert to rial.
                    'amount' => $amount * 10
                ]
            ]
        );
        $response = json_decode($response->getBody()->getContents(), true);

        if (!isset($response['successful']) || !$response['successful']) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? 'امکان پرداخت اقساطی وجود ندارد.'
            );
        }

        if (!isset($response['response']['eligible']) || !$response['response']['eligible']) {
            throw SnapPayException::failedResponse(
                $response['response']['title_message'] ?? 'امکان پرداخت اقساطی وجود ندارد.'
            );
        }

        return $response;
    }
}
