<?php

namespace App\Modules\Calendar\Http\Controllers\API;

use App\Core\General\DTOs\APIDTO;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use App\Core\User\Facades\UserService;
use App\Http\Controllers\Controller;
use App\Modules\Calendar\Http\Filters\OccasionFilter;
use App\Modules\Calendar\Http\Resources\Api\V1\OccasionResource;
use App\Modules\Calendar\Validators\API\V1\CreateOrUpdateOccasionValidator;
use App\Modules\CMS\Entities\Post;
use App\Modules\CMS\Enums\PostStatus;
use App\Modules\CMS\Http\Filters\PostFilter;
use App\Modules\CMS\Http\Resources\PostResource;
use App\Modules\CMS\Validators\SignalValidator;
use App\Modules\Shop\Enums\ProductStatus;
use App\Modules\Shop\Http\Filters\ProductFilter;
use App\Modules\Shop\Http\Resources\Api\V1\ProductResource;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class OccasionController extends Controller
{
    public function list(Request $request)
    {
        $apiDTO = APIDTO::fromRequest($request);
        $occasionsFilter = (new OccasionFilter());
        $occasionsFilter->byUserId(auth()->id());
        $occasions = $apiDTO->filterInstance($occasionsFilter);

        if ($request->has('order_by')) {
            $occasions = $occasions->orderBy('id', $request->get('order_by'));
        } else {
            $occasions = $occasions->orderByDesc('id');
        }

        $occasionArray = OccasionResource::collection($occasions->get())->toArray($request);

        return JsonResponse::success('', $occasionArray);
    }

    public function create(Request $request)
    {
        $storeOccasionValidator = CreateOrUpdateOccasionValidator::fromRequest($request->all());

        if ($storeOccasionValidator->hasErrors() or $storeOccasionValidator->hasCustomError()) {
            return JsonResponse::unprocessableEntity($storeOccasionValidator->errorsForApi()[0]);
        }

        try {
            auth()->user()->occasions()->create($storeOccasionValidator->validated());

        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }
        return JsonResponse::success('مناسبت با موفقیت ذخیره شد.');
    }

    public function edit($id,Request $request)
    {
        $occasion = auth()->user()->occasions()->findOrFail($id);
        $occasion = OccasionResource::make($occasion)->toArray($request);
        return JsonResponse::success('',$occasion );
    }

    public function update(Request $request, $id)
    {
        $occasion = auth()->user()->occasions()->findOrFail($id);

        $updateOccasionValidators = CreateOrUpdateOccasionValidator::fromRequest($request->all());

        if ($updateOccasionValidators->hasErrors() or $updateOccasionValidators->hasCustomError()) {
            return JsonResponse::unprocessableEntity($updateOccasionValidators->errorsForApi()[0]);
        }

        try {
            $occasion->update($updateOccasionValidators->validated());
        } catch (\Exception $exception) {
            return JsonResponse::unprocessableEntity($exception->getMessage());
        }

        return JsonResponse::success('مناسبت با موفقیت ویرایش شد.');
    }

    public function delete($id)
    {
        $occasion = auth()->user()->occasions()->findOrFail($id);
        $occasion->delete();
        return JsonResponse::success('مناسبت با موفقیت حذف شد.');
    }
}
