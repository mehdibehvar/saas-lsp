<?php

namespace App\Core\Notify\Strategies\Sms\DTOs;

class SmsIrCollectionDTO
{
    public string $message;
    public string $sender;
    public string $receptor;
    public string $date;


    public static function collection(array $data): array
    {
        $collections = [];
        foreach ($data as $item) {
            $createSmsIrDTO = new self();
            $createSmsIrDTO->message = $item->MessageText ?? '';
            $createSmsIrDTO->sender = $item->Mobile ??'';
            $createSmsIrDTO->receptor = $item->Number??'';
            $createSmsIrDTO->date = $item->ReceivedDateTime ?? '';
            $collections[] = $createSmsIrDTO;
        }

        return $collections;
    }
}
