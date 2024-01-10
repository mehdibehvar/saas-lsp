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

namespace App\Modules\HR\Shared\Http\Controllers;

use App\Core\Access\Entities\Role;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\General\Services\ResponseFactory\WebResponse;
use App\Core\User\Entities\User;
use App\Http\Controllers\Controller;
use App\Modules\HR\Shared\Entities\Position;
use App\Modules\HR\Shared\Entities\Team;
use App\Modules\HR\Shared\Validators\AddCareerPositionValidator;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;

class CareerPositionController extends Controller
{
    public function index(Request $request)
    {
        $positions = Position::all();

        return WebResponse::view('modules.hr.position.list', compact('positions'));
    }

    public function addOrEdit(Request $request, Position $position)
    {
        $positions = Position::all();
        $teams     = Team::all();
        $roles     = Role::all();

        return WebResponse::view('modules.hr.position.form-add', compact('positions', 'teams', 'position', 'roles'));
    }

    public function createOrUpdate(Request $request)
    {
        $addCareerPositionValidator = AddCareerPositionValidator::validateOrFail($request->all());

        try {
            $data = [
                'name_fa'  => $addCareerPositionValidator->get('name_fa'),
                'name_en'  => $addCareerPositionValidator->get('name_en'),
                'team_ids' => $addCareerPositionValidator->get('team_ids'),
                'meta'     => [
                    'icon'       => $addCareerPositionValidator->get('icon')[0],
                    'color'      => $addCareerPositionValidator->get('color')[0],
                    'min_salary' => $addCareerPositionValidator->get('min_salary'),
                    'max_salary' => $addCareerPositionValidator->get('min_salary'),
                    'work_hours' => $addCareerPositionValidator->get('work_hours'),
                ],
                'is_hiring' => 'on' === $addCareerPositionValidator->get('is_hiring'),
                'roles'     => $addCareerPositionValidator->get('roles'),
            ];

            if (null !== $addCareerPositionValidator->get('parent_id')) {
                $data['parent'] = $addCareerPositionValidator->get('parent_id')[0];
            }

            if ($addCareerPositionValidator->get('position_id')) {
                $position = Position::find($addCareerPositionValidator->get('position_id'));
                $position->update($data);
                $updatedPosition = Position::find($addCareerPositionValidator->get('position_id'));
                User::updateUserRolesWhoHasThePosition($updatedPosition, $updatedPosition->roles);

                return JsonResponse::success('عنوان شغلی بروزرسانی شد');
            }

            $position = Position::create($data);

            User::updateUserRolesWhoHasThePosition($position, $addCareerPositionValidator->get('roles'));
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::successfullyCreated('فرصت شغلی ایجاد شد');
    }

    public function getForSelect(Request $request)
    {
        $searchKey = $request->get('s');
        $key       = $request->get('key', 'name_en');
        $value     = $request->get('value', 'name_fa');

        $data = Position::query()
            ->select(["{$key} as key", "{$value} as value"])
            ->when($searchKey, static function (Builder $query) use ($searchKey): void {
                $query->where('name_en', 'LIKE', "%{$searchKey}%")
                    ->orWhere('name_fa', 'LIKE', "%{$searchKey}%")
                ;
            })
            ->paginate(config('pagination.default_per_page'))
        ;

        return JsonResponse::success('', compact('data'));
    }
}
