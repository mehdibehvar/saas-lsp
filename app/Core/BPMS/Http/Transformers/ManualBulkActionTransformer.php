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

namespace App\Core\BPMS\Http\Transformers;

use App\Core\BPMS\Enums\ManualBulkAction;
use App\Http\Resources\BaseResourceTransformer;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;

/**
 * @property Carbon $created_at
 */
class ManualBulkActionTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');

        $filePathExist = Storage::disk('public')->exists($this->filePath);

        $disableDownload = $this->created_at->addHours($disableDownloadHour)->isPast();

        $diff = $this->created_at->addHours($disableDownloadHour)->shortAbsoluteDiffForHumans(now());

        return [
            'user_name'        => $this->user->full_name,
            'badge'            => $this->action->toPersian(),
            'download_url'     => route('bpms.manualBulkAction.download', $this->id),
            'record_count'     => $this->record_count . ' رکورد',
            'created_at'       => verta($this->created_at)->format('%d %B %Y ساعت H:i'),
            'show_download'    => ManualBulkAction::ExportExcel === $this->action,
            'disable_download' => !$filePathExist || $disableDownload,
            'tooltip'          => $this->getTooltip($filePathExist, $disableDownload, $diff),
        ];
    }

    private function getTooltip(bool $filePathExist, bool $disableDownload, string $diff): string
    {
        if (! $filePathExist && ! $disableDownload) {
            return 'در حال ایجاد فایل اکسل';
        }
        if (! $filePathExist || $disableDownload) {
            return 'منقضی شده';
        }

        return "{$diff} تا منقضی شدن";
    }
}
