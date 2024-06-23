<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Actions;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;

class CancelPayment
{
    private const SNAPPAY_NOT_RESPOND = 'در حال حاضر درگاه اسنپ پی پاسخگو نمی باشد.';

    protected object $client;

    public function __construct()
    {
        $this->client = new Client();
    }

    /**
     * @throws GuzzleException
     * @throws SnapPayException
     */
    public function sendRequest(Payment $payment): array
    {
        $paymentToken = $payment->transaction_id;
        $settings = config('payment.drivers.snappay');
        $settings = array_merge($settings, $payment->gateway->auth_info->toArray());
        $gateway = resolve(SnapPay::class, ['settings' => $settings]);
        $headers = [
            'Authorization' => "Bearer {$gateway->getBearerToken()}",
            'Content-Type' => 'application/json',
        ];
        $body = compact('paymentToken');
        $request = new Request(
            'POST',
            config('payment.drivers.snappay.cancelUrl'),
            $headers,
            json_encode($body)
        );
        $response = $this->client->sendAsync($request)->wait();
        $response = json_decode($response->getBody()->getContents(), true);
        event(new GatewayResponseReceived(
            $payment,
            $response,
            'Cancel payment response at: '.Carbon::now()->format('Y-m-d H:i:s')
        ));

        if (!isset($response['successful']) || !$response['successful'] || !isset($response['response']['transactionId'])) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? self::SNAPPAY_NOT_RESPOND
            );
        }

        return $response;
    }
}
