<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap\Actions;

use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use App\Modules\SalesFlow\Payment\Gateways\Snap\SnapPay;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Illuminate\Contracts\Events\Dispatcher;
use Illuminate\Support\Carbon;

class GetStatusPayment extends BaseSnapAction
{
    private const SNAPPAY_NOT_RESPOND = 'در حال حاضر درگاه اسنپ پی پاسخگو نمی باشد.';

    protected object $client;

    public function __construct(
        private readonly Dispatcher $dispatcher,
        private readonly Carbon $carbon,
    ) {
        $this->client = new Client();
    }

    /**
     * @throws GuzzleException
     * @throws SnapPayException
     */
    public function sendRequest(Payment $payment): array
    {
        $paymentToken = $payment->transaction_id;
        $gateway = $this->resolveSnapPay($payment->gateway);
        $response = $this->client->request(
            'GET',
            config('payment.drivers.snappay.getStatus'),
            [
                'headers' => $this->getHeaders($gateway),
                'query' => [
                    // Convert to rial.
                    'paymentToken' => $paymentToken,
                ],
            ]
        );
        $response = json_decode($response->getBody()->getContents(), true);
        $this->dispatcher->dispatch(
            new GatewayResponseReceived(
                payment: $payment,
                response: $response,
                description: 'Get payment status at: '.$this->carbon->now()->format('Y-m-d H:i:s')
            )
        );

        if (! isset($response['successful']) || ! $response['successful'] || ! isset($response['response']['transactionId'])) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? self::SNAPPAY_NOT_RESPOND
            );
        }

        return $response;
    }
}
