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
use Illuminate\Contracts\Events\Dispatcher;

class UpdatePayment extends BaseSnapAction
{
    protected object $client;

    public function __construct(
        private readonly Dispatcher $dispatcher,
    ) {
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
        $gateway = $this->resolveSnapPay($payment->gateway);
        $request = new Request(
            method: 'POST',
            uri: config('payment.drivers.snappay.updateUrl'),
            headers: $this->getHeaders($gateway),
            body: json_encode($paymentDetails)
        );
        $response = $this->client->sendAsync($request)->wait();
        $response = json_decode($response->getBody()->getContents(), true);
        $this->dispatcher->dispatch(
            new GatewayResponseReceived(
                payment: $payment,
                response: $response,
                description: 'Payment updated at: '.Carbon::now()->format('Y-m-d H:i:s')
            )
        );

        if (!isset($response['successful']) || !$response['successful'] || !isset($response['response']['transactionId'])) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? 'در حال حاضر درگاه اسنپ پی پاسخگو نمی باشد.'
            );
        }

        return $response;
    }
}
