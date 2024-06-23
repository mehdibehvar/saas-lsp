<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Actions;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Transformers\PaymentDetailsForSnap;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;

class UpdatePayment
{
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
        $paymentDetails = (array)PaymentDetailsForSnap::make(request(), $payment);
        $paymentDetails['paymentToken'] = $payment->transaction_id;
        $settings = config('payment.drivers.snappay');
        $settings = array_merge($settings, $payment->gateway->auth_info->toArray());
        $gateway = resolve(SnapPay::class, ['settings' => $settings]);
        $headers = [
            'Authorization' => "Bearer {$gateway->getBearerToken()}",
            'Content-Type' => 'application/json',
        ];
        $request = new Request(
            'POST',
            config('payment.drivers.snappay.updateUrl'),
            $headers,
            json_encode($paymentDetails)
        );
        $response = $this->client->sendAsync($request)->wait();
        $response = json_decode($response->getBody()->getContents(), true);
        event(new GatewayResponseReceived(
            $payment,
            $response,
            'Update payment response at: '.Carbon::now()->format('Y-m-d H:i:s')
        ));

        if (!isset($response['successful']) || !$response['successful'] || !isset($response['response']['transactionId'])) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? 'در حال حاضر درگاه اسنپ پی پاسخگو نمی باشد.'
            );
        }

        return $response;
    }
}
