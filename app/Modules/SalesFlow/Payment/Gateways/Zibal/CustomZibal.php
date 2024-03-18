<?php

namespace App\Modules\SalesFlow\Payment\Gateways\Zibal;

use App\Modules\SalesFlow\Payment\Events\GatewayResponseReceived;
use GuzzleHttp\Client;
use GuzzleHttp\Exception\GuzzleException;
use Shetabit\Multipay\Abstracts\Driver;
use Shetabit\Multipay\Contracts\ReceiptInterface;
use Shetabit\Multipay\Exceptions\InvalidPaymentException;
use Shetabit\Multipay\Exceptions\PurchaseFailedException;
use Shetabit\Multipay\Invoice;
use Shetabit\Multipay\Receipt;
use Shetabit\Multipay\RedirectionForm;
use Shetabit\Multipay\Request;

class CustomZibal extends Driver
{
    protected Client $client;

    /**
     * Invoice
     *
     * @var Invoice
     */
    protected $invoice;

    /**
     * Driver settings
     *
     * @var object
     */
    protected $settings;

    /**
     * Zibal constructor.
     * Construct the class with the relevant settings.
     *
     * @param Invoice $invoice
     * @param $settings
     */
    public function __construct(Invoice $invoice, $settings)
    {
        $this->invoice($invoice);
        $this->settings = (object)$settings;
        $this->client = new Client();
    }

    /**
     * Purchase Invoice.
     *
     * @return string
     *
     * @throws GuzzleException
     * @throws PurchaseFailedException
     */
    public function purchase()
    {
        $details = $this->invoice->getDetails();

        $amount = $this->invoice->getAmount() * ($this->settings->currency == 'T' ? 10 : 1); // convert to rial

        $orderId = $this->getOrderId($details);

        // Pass current $data array to add existing optional details
        $data = $this->checkOptionalDetails([
            "merchant" => $this->settings->merchantId, //required
            "callbackUrl" => $this->settings->callbackUrl, //required
            "amount" => $amount, //required
            "orderId" => $orderId, //optional
        ]);

        $response = $this->client->request(
            'POST',
            $this->settings->apiPurchaseUrl,
            ["json" => $data, "http_errors" => false]
        );

        $body = json_decode($response->getBody()->getContents(), false);
        $payment = $this->invoice->getDetail('payment');
        if (null !== $payment) {
            event(new GatewayResponseReceived($payment, $body, 'Purchase response'));
        }

        if ($body->result != 100) {
            // some error has happened
            throw new PurchaseFailedException($body->message);
        }

        $this->invoice->transactionId($body->trackId);

        // return the transaction's id
        return $this->invoice->getTransactionId();
    }

    /**
     * @param array $details
     * @return mixed|string
     */
    public function getOrderId(array $details): mixed
    {
        if (!empty($details['orderId'])) {
            return $details['orderId'];
        }

        if (!empty($details['order_id'])) {
            return $details['order_id'];
        }

        return crc32($this->invoice->getUuid()) . time();
    }

    /**
     * Checks optional parameters existence (except orderId) and
     * adds them to the given $data array and returns new array
     * with optional parameters for api call.
     *
     * To avoid errors and have a cleaner api call log, `null`
     * parameters are not sent.
     *
     * To add new parameter support in the future, all that
     * is needed is to add parameter name to $optionalParameters
     * array.
     *
     * @param $data
     *
     * @return array
     */
    private function checkOptionalDetails($data)
    {
        $optionalParameters = [
            'mobile',
            'description',
            'allowedCards',
            'feeMode',
            'percentMode',
            'multiplexingInfos'
        ];

        foreach ($optionalParameters as $parameter) {
            $value = $this->invoice->getDetail($parameter);
            if (null === $value) {
                continue;
            }
            $data = array_merge($data, [$parameter => $value]);
        }

        return $data;
    }

    /**
     * Pay the Invoice
     *
     * @return RedirectionForm
     */
    public function pay(): RedirectionForm
    {
        $payUrl = $this->settings->apiPaymentUrl . $this->invoice->getTransactionId();

        if (strtolower($this->settings->mode) == 'direct') {
            $payUrl .= '/direct';
        }

        return $this->redirectWithForm($payUrl);
    }

    /**
     * Verify payment
     *
     * @return ReceiptInterface
     *
     * @throws GuzzleException
     * @throws InvalidPaymentException
     */
    public function verify(): ReceiptInterface
    {
        $successFlag = Request::input('success');
        $status = Request::input('status');
        $orderId = Request::input('orderId');
        $transactionId = $this->invoice->getTransactionId() ?? Request::input('trackId');

        if ($successFlag != 1) {
            $message = $this->getVerifyErrorMessage($status);
            $this->notVerified($message, $status);
        }

        //start verfication
        $data = [
            "merchant" => $this->settings->merchantId, //required
            "trackId" => $transactionId, //required
        ];

        $response = $this->client->request(
            'POST',
            $this->settings->apiVerificationUrl,
            ["json" => $data, "http_errors" => false]
        );

        $body = json_decode($response->getBody()->getContents(), false);
        $payment = $this->invoice->getDetail('payment');
        if (null !== $payment) {
            event(new GatewayResponseReceived($payment, $body, 'Verify response'));
        }

        /**
         * Result 100 for verified
         * Result 201 for already verified.
         */
        if (!in_array($body->result, [100, 201])) {
            $this->notVerified($body->message, $body->result);
        }

        return $this->createReceipt($body->refNumber);
    }

    private function getVerifyErrorMessage(mixed $status)
    {
        return match ($status) {
            -2, '-2' => 'خطای داخلی',
            -1, '-1' => 'در انتظار پردخت',
            2, '2' => 'پرداخت شده - تاییدنشده',
            3, '3' => 'تراکنش توسط کاربر لغو شد.',
            4, '4' => '‌شماره کارت نامعتبر می‌باشد.',
            5, '5' => 'موجودی حساب کافی نمی‌باشد.',
            6, '6' => 'رمز واردشده اشتباه می‌باشد.',
            7, '7' => 'تعداد درخواست‌ها بیش از حد مجاز می‌باشد.',
            8, '8' => '‌تعداد پرداخت اینترنتی روزانه بیش از حد مجاز می‌باشد.',
            9, '9' => 'مبلغ پرداخت اینترنتی روزانه بیش از حد مجاز می‌باشد.',
            10, '10' => '‌صادرکننده‌ی کارت نامعتبر می‌باشد.',
            11, '11' => '‌خطای سوییچ',
            12, '12' => 'کارت قابل دسترسی نمی‌باشد.',
            default => 'خطای ناشناخته ای رخ داده است.',
        };
    }

    /**
     * Trigger an exception
     *
     * @param string $message
     * @param int $code
     * @throws InvalidPaymentException
     */
    private function notVerified(string $message, int $code = 0)
    {
        if (!empty($message)) {
            throw new InvalidPaymentException($message, $code);
        }

        throw new InvalidPaymentException('خطای ناشناخته ای رخ داده است.', $code);
    }

    /**
     * Generate the payment's receipt
     *
     * @param $referenceId
     *
     * @return Receipt
     */
    protected function createReceipt($referenceId)
    {
        return new Receipt('Zibal', $referenceId);
    }
}
