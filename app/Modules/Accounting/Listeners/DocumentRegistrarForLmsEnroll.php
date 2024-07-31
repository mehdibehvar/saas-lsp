<?php

declare(strict_types = 1);

/*
 * This file is part of the LSP API and Panels projects
 *
 * Copyright (c) >= 2023 LSP
 *
 * file that was distributed with this source code.
 *
 * Feel free to edit as you please, and have fun.
 * Please follow OOP, SOLID and linux philosophy in development and becarefull about anti-patterns
 *
 * @CTO Mehrdad Dadkhah <dadkhah.ir@gmail.com>
 */

namespace App\Modules\Accounting\Listeners;

use App\Core\User\Entities\User;
use App\Modules\Accounting\DTOs\DocumentDto;
use App\Modules\Accounting\DTOs\RecordDto;
use App\Modules\Accounting\Entities\AccountingDocument;
use App\Modules\Accounting\Entities\AccountingRecord;
use App\Modules\Accounting\Enums\DocumentType;
use App\Modules\Accounting\Mappers\DocumentMapper;
use App\Modules\Accounting\Mappers\RecordMapper;
use App\Modules\LMS\Faculty\Enums\FacultyType;
use App\Modules\LMS\Product\Entities\Product as LMSProduct;
use App\Modules\SalesFlow\Cart\Entities\CartItem;
use App\Modules\SalesFlow\Payment\Entities\Gateway;
use App\Modules\SalesFlow\Payment\Entities\Payment;
use App\Modules\SalesFlow\Payment\Enums\PaymentStatus;
use App\Modules\SalesFlow\Payment\Utilities\GatewayConfigs;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Foundation\Bus\Dispatchable;

class DocumentRegistrarForLmsEnroll
{
    use Dispatchable;

    public function __construct(
        protected CartItem $item,
        protected User $user
    ) {
    }

    public function handle(): void
    {
        $amount = $this->item->final_price;
        if ($amount <= 0) {
            return;
        }

        $this->issuePayDocument($amount);
    }

    private function issuePayDocument(float $amount): void
    {
        $document = $this->registerDocument($amount);

        // Value added tax percentage
        $vat           = $this->getVat();
        $amountVat     = $this->getAmountVat($amount, $vat);
        $price         = $amount - $amountVat;
        $feePercentage = GatewayConfigs::getFeePercentage($this->getGateway());
        if ($feePercentage > 0) {
            $installmentSalesFee = $price * ($feePercentage / 100);
            $price -= $installmentSalesFee;
        }

        $this->registrationPaymentGatewayDebtorRecord($document, $amount);
        $this->registrationUserCreditedRecord($document, $amount);
        $this->registrationUserDebtorRecord($document, $amount);
        $this->registrationLmsProductCreditedRecord($document, $price);
        $this->registrationTaxCreditedRecord($document, $amountVat);
        if (isset($installmentSalesFee)) {
            $this->registrationGatewayCreditedRecord($document, $installmentSalesFee);
        }

        $this->registrationTeacherRecords($price, $document);
    }

    private function registerDocument(float $amount): AccountingDocument
    {
        $data = new DocumentDto(
            item: $this->item,
            user: $this->user,
            type: DocumentType::Sale,
            amount: $amount
        );
        $data->description1 = sprintf('سند پرداخت %s', $this->item->entity_title);
        $document           = DocumentMapper::entityMap(new AccountingDocument(), $data);
        $document->save();

        return $document;
    }

    private function getUserMorphClass(): string
    {
        return (new User())->getMorphClass();
    }

    private function getSuccessPayment(): ?Payment
    {
        return $this->item->cart->payments
            ->where('status', '=', PaymentStatus::PAID)
            ->first()
        ;
    }

    private function getGateway(): ?Gateway
    {
        return $this->getSuccessPayment()?->gateway;
    }

    private function getVerifiedAt(): ?Carbon
    {
        return $this->getSuccessPayment()?->verified_at;
    }

    private function getVat(): float
    {
        return (int) setting('value_added_tax_percentage', 9) / 100;
    }

    private function getAmountVat(float $amount, float $vat): float
    {
        return round(($amount / (1 + $vat)) * $vat);
    }

    private function registrationPaymentGatewayDebtorRecord(
        AccountingDocument $document,
        float $amount
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 6 code 11010301 is 'درگاه زرین پال'
            accountId     : 6,
            creditorAmount: 0,
            debtorAmount  : $amount
        );
        $data->paymentAt  = $this->getVerifiedAt();
        $data->entityType = $this->getGateway()?->getMorphClass();
        $data->entityId   = $this->getGateway()?->getKey();
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save()
        ;
    }

    private function registrationUserCreditedRecord(
        AccountingDocument $document,
        float $amount
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 9 code 11020101 is 'حساب کاربر'
            accountId     : 9,
            creditorAmount: $amount,
            debtorAmount  : 0
        );
        $data->paymentAt  = $this->getVerifiedAt();
        $data->entityType = $this->getUserMorphClass();
        $data->entityId   = $this->user->getKey();
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save()
        ;
    }

    private function registrationUserDebtorRecord(
        AccountingDocument $document,
        float $amount
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 9 code 11020101 is 'حساب کاربر'
            accountId     : 9,
            creditorAmount: 0,
            debtorAmount  : $amount
        );
        $data->paymentAt  = $this->getVerifiedAt();
        $data->entityType = $this->getUserMorphClass();
        $data->entityId   = $this->user->getKey();
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save()
        ;
    }

    private function registrationLmsProductCreditedRecord(
        AccountingDocument $document,
        float $price
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 61 code 410101 is 'درآمد فروش دوره LMS'
            accountId     : 61,
            creditorAmount: $price,
            debtorAmount  : 0
        );
        $data->paymentAt  = $this->getVerifiedAt();
        $data->entityType = $this->item->entity->getMorphClass();
        $data->entityId   = $this->item->entity_id;
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save()
        ;
    }

    private function registrationTaxCreditedRecord(
        AccountingDocument $document,
        float $amountVat
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 42 code 210205 is 'مالیات بر ارزش افزوده پرداختنی'
            accountId     : 42,
            creditorAmount: $amountVat,
            debtorAmount  : 0
        );
        $data->paymentAt = $this->getVerifiedAt();
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save()
        ;
    }

    private function registrationGatewayCreditedRecord(
        AccountingDocument $document,
        float $installmentSalesFee
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 124 code 610224 is 'هزینه درگاه اینترنتی'
            accountId     : 124,
            creditorAmount: $installmentSalesFee,
            debtorAmount  : 0
        );
        $data->paymentAt  = $this->getVerifiedAt();
        $data->entityType = $this->getGateway()?->getMorphClass();
        $data->entityId   = $this->getGateway()?->id;
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save()
        ;
    }

    private function getTeachers(): Collection
    {
        /** @var LMSProduct $lmsProduct */
        $lmsProduct = $this->item->entity;

        return $lmsProduct
            ->userFaculty()
            ->wherePivot('type', FacultyType::Teacher)
            ->get()
        ;
    }

    private function getTeacherShare(float $price, $teacher): float
    {
        return round($price * ((int) $teacher->pivot->share / 100));
    }

    private function registrationTeacherRecords(
        float $price,
        AccountingDocument $document
    ): void {
        $teachers = $this->getTeachers();
        if (!$teachers->isNotEmpty()) {
            return;
        }

        foreach ($teachers as $teacher) {
            if ($teacher->pivot->share <= 0) {
                continue;
            }
            $teacherShare = $this->getTeacherShare($price, $teacher);
            $this->registrationTeacherShareDebitedRecord($document, $teacherShare, $teacher);
            $this->registrationTeacherShareCreditedRecord($document, $teacherShare, $teacher);
        }
    }

    private function registrationTeacherShareDebitedRecord(
        AccountingDocument $document,
        float $teacherShare,
        User $teacher
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 88 code 61020101 is 'هزینه مدرس'
            accountId     : 88,
            creditorAmount: 0,
            debtorAmount  : $teacherShare
        );
        $data->paymentAt  = $this->getVerifiedAt();
        $data->entityType = $this->getUserMorphClass();
        $data->entityId   = $teacher->id;
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save()
        ;
    }

    private function registrationTeacherShareCreditedRecord(
        AccountingDocument $document,
        float $teacherShare,
        User $teacher
    ): void {
        $data = new RecordDto(
            document      : $document,
            // 30 code 21010101 is 'حساب مدرس'
            accountId     : 30,
            creditorAmount: $teacherShare,
            debtorAmount  : 0
        );
        $data->paymentAt  = $this->getVerifiedAt();
        $data->entityType = $this->getUserMorphClass();
        $data->entityId   = $teacher->id;
        RecordMapper::entityMap(new AccountingRecord(), $data)
            ->save();
    }
}
