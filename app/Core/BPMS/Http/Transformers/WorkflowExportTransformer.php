<?php

declare(strict_types=1);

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

use App\Http\Resources\BaseResourceTransformer;
use Illuminate\Support\Facades\Storage;

class WorkflowExportTransformer extends BaseResourceTransformer
{
    public function transform(): array
    {
        $disableDownloadHour = config('workflow.workflow_export_disable_download_hour');

        return [
            'user_name' => $this->user->full_name,
            'download_url' => route('bpms.workflowExport.download', $this->id),
            'record_count' => $this->record_count.' رکورد',
            'created_at' => verta($this->created_at)->format('%d %B %Y ساعت H:i'),
            'disableDownload' => ! Storage::disk('public')->exists($this->filePath) ||
                $this->created_at->addHours($disableDownloadHour)->isPast(),
        ];
    }
}
