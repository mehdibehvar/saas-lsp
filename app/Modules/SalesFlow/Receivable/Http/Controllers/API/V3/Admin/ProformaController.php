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

namespace App\Modules\SalesFlow\Receivable\Http\Controllers\API\V3\Admin;

use App\Core\User\DTOs\UserDTO;
use App\Core\User\Entities\User;
use App\Core\User\Repositories\UserRepository;
use App\Core\User\Services\CreateUser;
use App\Http\Controllers\BaseAdminAPIController;
use App\Modules\SalesFlow\Cart\Http\Transformers\V3\Admin\CartTransformer;
use App\Modules\SalesFlow\Cart\Repositories\CartRepository;
use App\Modules\SalesFlow\Receivable\Exceptions\ProformaException;
use App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin\ProformaFormDataRequest;
use App\Modules\SalesFlow\Receivable\Http\Requests\V3\Admin\ProformaStoreRequest;
use App\Modules\SalesFlow\Receivable\Mappers\ProformaMapper;
use App\Modules\SalesFlow\Receivable\Services\Proforma\CreateProforma;
use App\Modules\SalesFlow\Receivable\Services\Proforma\PrepareProformaFormData;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class ProformaController extends BaseAdminAPIController
{
    public function __construct(
        private readonly CartRepository $cartRepository,
        private readonly CartTransformer $cartTransformer
    ) {
        parent::__construct($this->cartRepository, $this->cartTransformer);
    }

    public function formData(
        ProformaFormDataRequest $request,
        PrepareProformaFormData $proformaFormData
    ): JsonResponse {
        $response = $proformaFormData->prepareData(
            $request->route('mobile')
        );

        return $this->response->success(
            $response->toArray()
        );
    }

    public function store(
        ProformaStoreRequest $request,
        CreateProforma       $createProforma
    ): JsonResponse {
        $creator = Auth::user();
        $mobile = $request->get('mobile');
        /** @var null|User $user */
        $user = resolve(UserRepository::class)
            ->findByMobile($mobile)
        ;

        if (empty($user)) {
            $user = (new CreateUser())->execute(
                new UserDTO($mobile, true)
            );
        }

        try {
            $proformaData = ProformaMapper::requestMap($request, $creator, $user);
            $proforma = $createProforma->execute($proformaData);
            $proforma->loadCount(['payments']);
            $proforma->load(['items', 'user', 'payments']);
            unset($proforma->creator);
        } catch (ProformaException $exception) {
            return $this->response->failed($exception->getMessage());
        } catch (\Throwable $exception) {
            Log::error($exception->getMessage(), compact('exception'));

            return $this->response->failed('اطلاعات پیش فاکتور شما صحیح نمی باشد.');
        }

        return $this->response->success(
            $this->transformer
                ->transformOne($proforma)
                ->toArray()
        );
    }
}
