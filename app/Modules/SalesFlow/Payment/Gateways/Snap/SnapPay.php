<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Snap;

use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;
use App\Modules\SalesFlow\Payment\Gateways\Snap\Exceptions\SnapPayException;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\Cache;
use Shetabit\Multipay\Abstracts\Driver;
use Shetabit\Multipay\Contracts\ReceiptInterface;
use Shetabit\Multipay\Invoice;
use Shetabit\Multipay\RedirectionForm;

class SnapPay extends Driver
{
    protected object $client;

    public function __construct(Invoice $invoice, $settings)
    {
        $this->invoice($invoice);
        $this->settings = (object)$settings;
        $this->client = new Client();
    }

    /**
     * @throws GuzzleException
     * @throws SnapPayException
     */
    public function isMerchantEligible(): bool
    {
        $eligibleData = $this->sendEligibilityRequest();
        if (!isset($eligibleData['successful']) || !$eligibleData['successful']) {
            throw SnapPayException::failedResponse(
                $eligibleData['errorData']['message'] ?? 'امکان پرداخت اقساطی وجود ندارد.'
            );
        }

        if (!isset($eligibleData['response']['eligible']) || !$eligibleData['response']['eligible']) {
            throw SnapPayException::failedResponse(
                $eligibleData['response']['title_message'] ?? 'امکان پرداخت اقساطی وجود ندارد.'
            );
        }

        return true;
    }

    /**
     * @throws SnapPayException
     * @throws GuzzleException
     */
    public function purchase()
    {
        $this->isMerchantEligible();
        $paymentDetails = (array)$this->invoice->getDetail('payment_details');
        $paymentDetails['returnURL'] = $this->settings->callbackUrl;
        $paymentDetails['paymentMethodTypeDto'] = 'INSTALLMENT';
        $response = $this->sendPaymentTokenRequest($paymentDetails);
        if (!isset($response['successful']) || !$response['successful'] | !isset($response['response']['paymentToken'])) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? 'در حال حاضر درگاه اسنپ پی پاسخگو نمی باشد.'
            );
        }

        $payUrl = $response['response']['paymentPageUrl'];
        $this->invoice->detail('basePayUrl', strtok($payUrl, '?'));

        $queries = parse_url($payUrl, PHP_URL_QUERY);
        parse_str($queries, $parameters);
        $this->invoice->detail('payUrlQueries', $parameters);

        return $response['response']['paymentToken'];
    }

    public function pay(): RedirectionForm
    {
        $payUrl = $this->invoice->getDetail('basePayUrl');
        $queries = $this->invoice->getDetail('payUrlQueries') ?? [];

        return $this->redirectWithForm($payUrl, $queries, 'GET');
    }

    /**
     * @throws GuzzleException
     * @throws SnapPayException
     */
    public function verify(): ReceiptInterface
    {
        $response = $this->sendPaymentVerifyRequest();
        if (!isset($response['successful']) || !$response['successful']) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? 'پرداخت تایید نشد!'
            );
        }
        $response = $this->settle();

        return $this->createReceipt($response['response']['transactionId']);
    }

    /**
     * @throws SnapPayException
     * @throws GuzzleException
     */
    public function settle(): array
    {
        $response = $this->sendPaymentSettleRequest();
        if (!isset($response['successful']) || !$response['successful']) {
            throw SnapPayException::failedResponse(
                $response['errorData']['message'] ?? 'پرداخت تایید نشد!'
            );
        }

        return $response;
    }

    private function getBasicToken(): string
    {
        $secret = str_replace('amp;', '', $this->settings->client_secret);

        return base64_encode("{$this->settings->client_id}:$secret");
    }

    /**
     * @throws GuzzleException
     * @throws SnapPayException
     */
    private function getBearerToken(): string
    {
        $tokenData = $this->getBearerTokenDataWithCache();
        if (!isset($tokenData['access_token'])) {
            throw new SnapPayException($tokenData['error'] ?? 'Bearer token not found!');
        }

        return $tokenData['access_token'];
    }

    /**
     * @throws GuzzleException
     */
    private function getBearerTokenDataWithCache(): array
    {
        $tokenData = Cache::get('snap_pay_bearer_token');
        if (!empty($tokenData)) {
            return $tokenData;
        }

        $tokenData = $this->sendBearerTokenRequest();
        Cache::add('snap_pay_bearer_token', $tokenData, $tokenData['expires_in'] ?? 3600);
        return $tokenData;
    }

    /**
     * @return array
     *
     * @throws GuzzleException
     */
    private function sendBearerTokenRequest(): array
    {
        $headers = [
            'Authorization' => "Basic {$this->getBasicToken()}",
            'Content-Type' => 'application/x-www-form-urlencoded'
        ];
        $options = [
            'form_params' => [
                'grant_type' => 'password',
                'scope' => 'online-merchant',
                'username' => $this->settings->username,
                'password' => str_replace('amp;', '', $this->settings->password)
            ]
        ];
        $request = new Request('POST', $this->settings->merchantAuthenticationUrl, $headers);
        $response = $this->client->sendAsync($request, $options)->wait();
        $response = json_decode($response->getBody()->getContents(), true);
        $payment = $this->invoice->getDetail('payment');
        if (null !== $payment) {
            event(new GatewayResponseReceived(
                $payment,
                $response,
                'Bearer token response at: '.Carbon::now()->format('Y-m-d H:i:s')
            ));
        }

        return $response;
    }

    /**
     * @return array
     * @throws GuzzleException
     * @throws SnapPayException
     */
    private function sendEligibilityRequest(): array
    {
        $response = $this->client->request(
            'GET',
            $this->settings->merchantEligibleUrl,
            [
                'headers' => [
                    'Authorization' => "Bearer {$this->getBearerToken()}",
                    'Content-Type' => 'application/x-www-form-urlencoded',
                ],
                'query' => [
                    // Convert to rial.
                    'amount' => $this->invoice->getAmount() * 10
                ]
            ]
        );
        $response = json_decode($response->getBody()->getContents(), true);
        $payment = $this->invoice->getDetail('payment');
        if (null !== $payment) {
            event(new GatewayResponseReceived(
                $payment,
                $response,
                'Eligibility response at: '.Carbon::now()->format('Y-m-d H:i:s')
            ));
        }

        return $response;
    }

    /**
     * @throws GuzzleException
     * @throws SnapPayException
     */
    private function sendPaymentTokenRequest(array $paymentDetails): array
    {
        $headers = [
            'Authorization' => "Bearer {$this->getBearerToken()}",
            'Content-Type' => 'application/json',
        ];
        $request = new Request(
            'POST',
            $this->settings->getPaymentTokenUrl,
            $headers,
            json_encode($paymentDetails)
        );
        $response = $this->client->sendAsync($request)->wait();
        $response = json_decode($response->getBody()->getContents(), true);
        $payment = $this->invoice->getDetail('payment');
        if (null !== $payment) {
            event(new GatewayResponseReceived(
                $payment,
                $response,
                'Payment token response at: '.Carbon::now()->format('Y-m-d H:i:s')
            ));
        }

        return $response;
    }

    /**
     * @return mixed
     * @throws GuzzleException
     * @throws SnapPayException
     */
    private function sendPaymentVerifyRequest(): mixed
    {
        $paymentToken = $this->invoice->getTransactionId();
        $headers = [
            'Authorization' => "Bearer {$this->getBearerToken()}",
            'Content-Type' => 'application/json',
        ];
        $body = compact('paymentToken');
        $request = new Request('POST', $this->settings->verificationUrl, $headers, json_decode($body));
        $response = $this->client->sendAsync($request)->wait();
        $response = json_decode($response->getBody()->getContents(), true);
        $payment = $this->invoice->getDetail('payment');
        if (null !== $payment) {
            event(new GatewayResponseReceived(
                $payment,
                $response,
                'Verify payment response at: '.Carbon::now()->format('Y-m-d H:i:s')
            ));
        }

        return $response;
    }

    /**
     * @return mixed
     * @throws GuzzleException
     * @throws SnapPayException
     */
    private function sendPaymentSettleRequest(): mixed
    {
        $paymentToken = $this->invoice->getTransactionId();
        $headers = [
            'Authorization' => "Bearer {$this->getBearerToken()}",
            'Content-Type' => 'application/json',
        ];
        $body = compact('paymentToken');
        $request = new Request('POST', $this->settings->settleUrl, $headers, json_decode($body));
        $response = $this->client->sendAsync($request)->wait();
        $response = json_decode($response->getBody()->getContents(), true);
        $payment = $this->invoice->getDetail('payment');
        if (null !== $payment) {
            event(new GatewayResponseReceived(
                $payment,
                $response,
                'Settle payment response at: '.Carbon::now()->format('Y-m-d H:i:s')
            ));
        }

        return $response;
    }
}
