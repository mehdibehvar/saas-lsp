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

namespace App\Core\Language\Http\Controllers\V1\Client;

use App\Core\General\Services\ResponseFactory\JsonResponse as JsonResponseUtility;
use App\Core\Language\Http\Requests\V1\Client\LanguageStore;
use App\Core\Language\Http\Requests\V1\Client\LanguageUpdate;
use App\Core\Language\Repositories\LanguageRepository;
use Illuminate\Http\JsonResponse;
use Prettus\Validator\Exceptions\ValidatorException;

class LanguageApiController
{
    public function __construct(
        protected LanguageRepository $languageRepository
    ) {
    }

    /**
     * Display a listing of the active languages.
     */
    public function index(): JsonResponse
    {
        $languages = $this->languageRepository->getActiveLanguages();

        return JsonResponseUtility::success('', $languages->toArray());
    }

    /**
     * Store a newly created resource in storage.
     *
     * @throws ValidatorException
     */
    public function store(LanguageStore $request): JsonResponse
    {
        $language = $this->languageRepository->create($request->validated());
        if (empty($language)) {
            return JsonResponseUtility::error(
                'متاسفانه امکان ذخیره کردن اطلاعات نیست. خطایی در سرور رخ داده است. لطفا مجددا تلاش کنید یا با پشتیبانی تماس بگیرید.'
            );
        }

        return JsonResponseUtility::success('', $language->toArray());
    }

    /**
     * Show the specified resource.
     */
    public function show(int $key): JsonResponse
    {
        $language = $this->languageRepository->find($key);

        if (empty($language)) {
            return JsonResponseUtility::error('Language not found');
        }

        return JsonResponseUtility::success('', $language->toArray());
    }

    /**
     * Update the specified resource in storage.
     *
     * @throws ValidatorException
     */
    public function update(LanguageUpdate $request, int $key): JsonResponse
    {
        $language = $this->languageRepository->find($key);
        if (empty($language)) {
            return JsonResponseUtility::notFound('UserRevenues not found');
        }
        $language = $this->languageRepository->update($request->validated(), $language->id);

        return JsonResponseUtility::success('', $language->toArray());
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(int $key): JsonResponse
    {
        $language = $this->languageRepository->find($key);

        if (empty($language)) {
            return JsonResponseUtility::notFound('language not found');
        }
        $language->delete();

        return JsonResponseUtility::success('');
    }

    /**
     * Get panel images in multi language mode.
     *
     * @return mixed
     */
    public function getMultiLangImages()
    {
        return JsonResponseUtility::success('', config('language.images', []));
    }
}
