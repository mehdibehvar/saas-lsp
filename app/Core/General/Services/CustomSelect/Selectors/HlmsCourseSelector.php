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
use App\Modules\HLMS\Entities\Course;

class HlmsCourseSelector extends BaseSelector
{
    public function getPaginateItems(int $perPage, ?string $searchKey = null): array
    {
        $data        = [];
        $courseTable = (new Course())->getTable();
        $result      = Course::search($searchKey)
            ->select(['id', 'name_fa as title'])
            ->paginate($perPage)
        ;
        foreach ($result->items() as $course) {
            $data[] = [
                'key'   => "{$courseTable}{$this->keySeparator}{$course->id}",
                'value' => "{$this->prefix}{$this->valueSeparator}{$course->title}",
            ];
        }

        return $data;
    }

    public function getDefaultItems(array $defaults): array
    {
        $courseTable = (new Course())->getTable();
        $data   = [];
        $result = Course::query()
            ->select(['id as key', 'name_fa as value'])
            ->whereIn('id', $defaults)
            ->pluck('value', 'key')
            ->toArray();

        foreach ($result as $key => $value) {
            $data["{$courseTable}{$this->keySeparator}{$key}"] = "{$this->prefix}{$this->valueSeparator}{$value}";
        }

        return $data;
    }

    // TODO: implement findUserIds method.
    public function findUserIds(array $userIds): array
    {
        return [];
    }

    // TODO: implement findUserInfo method.
    public function findUserInfo(array $ids): array
    {
        return [];
    }

}
