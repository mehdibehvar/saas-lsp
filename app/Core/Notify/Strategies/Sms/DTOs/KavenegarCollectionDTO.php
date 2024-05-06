<?php

namespace App\Core\Notify\Strategies\Sms\DTOs;

class KavenegarCollectionDTO
{
    public string $message;
    public string $sender;
    public string $receptor;
    public string $date;


    public static function collection(array $data): array
    {
        $collections = [];
        foreach ($data as $item) {
            $createKavenegarDTO = new self();
            $createKavenegarDTO->message = $item->message ?? '';
            $createKavenegarDTO->sender = $item->sender ??'';
            $createKavenegarDTO->receptor = $item->receptor??'';
            $createKavenegarDTO->date = $item->date ?? '';
            $collections[] = $createKavenegarDTO;
        }

        return $collections;
    }
}
