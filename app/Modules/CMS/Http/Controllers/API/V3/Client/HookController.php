<?php

namespace App\Modules\CMS\Http\Controllers\API\V3\Client;

use App\Criteria\OrWhereCriteria;
use App\Criteria\RequestCriteria;
use App\Criteria\WhereCriteria;
use App\Http\Controllers\BaseClientAPIController;
use App\Modules\CMS\Events\HookDownloads\HookDownloadCreated;
use App\Modules\CMS\Http\Requests\V3\Client\HookDownloadStoreRequest;
use App\Modules\CMS\Repositories\HookDownloadRepository;
use App\Modules\CMS\Repositories\HookRepository;
use App\Modules\CMS\Http\Transformers\V3\Client\HookTransformer;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class HookController extends BaseClientAPIController
{
    private HookDownloadRepository $hookDownloadRepository;

    public function __construct()
    {
        $this->hookDownloadRepository = resolve(HookDownloadRepository::class);
        parent::__construct(resolve(HookRepository::class), resolve(HookTransformer::class));
    }

    public function download($id, HookDownloadStoreRequest $request)
    {
        $hook = $this->repository->find($id);
        if (!$hook) {
            return $this->response->notFound('Hook not found');
        }

        $user = auth()->user();

        if (!$user && $hook->fields['conditions']['required_login']) {
            return $this->response->badRequest('ابتدا لاگین کنید');
        }

        $downloadedHookFileByUser = $this->hookDownloadRepository
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'hook_id', 'value' => $hook->id
            ]))
            ->pushCriteria(resolve(WhereCriteria::class, [
                'column' => 'user_id', 'value' => $user?->id
            ]))
            ->pushCriteria(resolve(OrWhereCriteria::class, [
                'column' => 'mobile', 'value' => $request->get('mobile')
            ]))
            ->pushCriteria(resolve(OrWhereCriteria::class, [
                'column' => 'email', 'value' => $request->get('email')
            ]))
            ->first();

        if ($downloadedHookFileByUser) {
            $downloadedHookFileByUser->count = ++$downloadedHookFileByUser->count;
            $downloadedHookFileByUser->referrers = [
                'page' => $request->get('page'),
                'date' => Carbon::now()->format('Y-m-d H:i:s'),
            ];
            $downloadedHookFileByUser->save();

            event(new HookDownloadCreated($hook, $downloadedHookFileByUser));

            return $this->response->success();
        }

        $hookDownload = $this->hookDownloadRepository->create([
            'hook_id' => $hook->id,
            'user_id' => $user?->id,
            'new_user' => $request->get('new_user') == true,
            'name' => $request->get('full_name'),
            'email' => $request->get('email'),
            'mobile' => $request->get('mobile'),
            'count' => 1,
            'referrers' => [
                [
                    'page' => $request->get('page'),
                    'date' => Carbon::now()->format('Y-m-d H:i:s'),
                ]
            ]
        ]);

        event(new HookDownloadCreated($hook, $hookDownload));

        return $this->response->success();
    }

    public function show(string|int $slug, Request $request): JsonResponse
    {
        $this->repository->pushCriteria(new RequestCriteria($this->transformer, $request));

        $model = $this->repository->findWhere([
            'slug' => $slug,
        ]);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    /* // in base controller we have index method
       // If you want to overwrite index method un-comment it:
    public function index(Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::index($request);
    }
    */

    /* // in base controller we have keyValList method
       // If you want to overwrite keyValList method un-comment it:
    public function keyValList(string $field, Request $request): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::keyValList($field, $request);
    }
    */

    /* // in base controller we have store method
       // If you want to overwrite store method un-comment it:
    public function store(FormRequest $request): JsonResponse
    {
        $model = $this->repository->create($request->validated());

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function update(int $id, HookUpdateRequest $request): JsonResponse
    {
        $model = $this->repository->update($request->validated(), $id);

        return $this->response->success($this->transformer->transformOne($model)->toArray());
    }

    public function delete(int $id): JsonResponse
    {
        $this->repository->delete($id);

        return $this->response->success();
    }

    /* // in base controller we have signal method
       // If you want to overwrite signal method un-comment it:
    public function signal(int $id, string $type): JsonResponse
    {
       // You can get response and work on it by un-comment:
       // $response = parent::signal($id, $type);
    }
    */
}
