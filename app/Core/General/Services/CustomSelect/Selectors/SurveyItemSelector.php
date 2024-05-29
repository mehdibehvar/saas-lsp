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

namespace App\Core\General\Services\CustomSelect\Selectors;

use App\Core\General\Services\CustomSelect\Contracts\BaseSelector;
use App\Modules\Survey\Entities\SurveyItem;
use App\Modules\Survey\Enums\SurveyItemType;

class SurveyItemSelector extends BaseSelector
{
    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        $data            = [];
        $surveyItemTable = (new SurveyItem())->getTable();
        $result          = SurveyItem::search($searchKey)
            ->select(['id', 'title'])
            ->where('type', '=', SurveyItemType::Payment)
            ->paginate($perPage)
        ;
        foreach ($result->items() as $item) {
            $data[] = [
                'key'   => "{$surveyItemTable}{$this->keySeparator}{$item->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$item->title}",
            ];
        }

        return $data;
    }

    public function getDefaultItems(array $defaults): array
    {
        $surveyItemTable = (new SurveyItem())->getTable();
        $data   = [];
        $result = SurveyItem::query()
            ->select(['id as key', 'title as value'])
            ->whereIn('id', $defaults)
            ->pluck('value', 'key')
            ->toArray();

        foreach ($result as $key => $value) {
            $data["{$surveyItemTable}{$this->keySeparator}{$key}"] = "{$this->prefix}{$this->valueSeparator}{$value}";
        }

        return $data;
    }

    public function findUserIds(array $userIds): array
    {
        // TODO: Implement findUserIds() method.
        return [];
    }

    public function findUserInfo(array $ids): array
    {
        // TODO: Implement findUserIds() method.
        return [];
    }
}
