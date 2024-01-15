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

namespace App\Modules\CMS\Services;

use App\Core\General\Services\Sparkline\Sparkline;
use App\Modules\CMS\Entities\Hook;
use App\Modules\CMS\Entities\HookDownload;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

class HookSparkChartGeneratorService
{
    private Carbon $startDate;

    private Carbon $endDate;

    private Sparkline $sparkline;

    public function __construct(
        private Hook $hook
    ) {
        $this->startDate = Carbon::now()->subMonth();
        $this->endDate   = Carbon::now();
        $this->sparkline = new Sparkline();
    }

    public function generate(): string
    {
        $data = $this->getData();

        return $this->generateSparklineChart($data);
    }

    private function getData(): Collection
    {
        return HookDownload::query()
            ->where('hook_id', $this->hook->id)
            ->whereBetween('created_at', [
                $this->startDate,
                $this->endDate,
            ])
            ->select(DB::raw('DATE(created_at) as date'), DB::raw('COUNT(*) as count'))
            ->groupBy('date')
            ->orderBy('date')
            ->get()
        ;
    }

    private function generateSparklineChart(Collection $data): string
    {
        $data = $data->keyBy('date')->toArray();
        $currentDate = $this->startDate;
        while ($currentDate <= $this->endDate) {
            $toDateString        = $currentDate->toDateString();
            $data[$toDateString] = [
                'date'  => $toDateString,
                'count' => $data[$toDateString]['count'] ?? 0.1,
            ];

            $currentDate->addDay();
        }

        $chartNumbers = collect($data)->sortBy('date')->pluck('count')->toArray();

        return $this->sparkline->setLineColor('var(--primary-70)')->generate('sparkline', [$chartNumbers]);
    }
}
