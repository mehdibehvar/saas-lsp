<?php

namespace App\Http\Controllers;

use App\Core\Request;
use App\Http\Middlewares\Authorization;
use App\Http\Responses\Responses;
use App\Services\Database\DB;
use App\Utilities\File;
use App\Utilities\Jwt;
use App\Utilities\Kavimo;
use App\Utilities\Url;
use App\Validators\FileValidator;
use Exception;

class FileController
{
    public function upload(Request $request)
    {
        if (! Authorization::checkApiKey($request->get('api_key'))) {
            return Responses::failed('شما دسترسی ندارید.', null, 403);
        }

        $result = FileValidator::validate($request);
        if ($result[0]) {
            return Responses::failed($result[1]);
        }

        $userId = Jwt::getUserId($request->get('api_key'));
        $file = $request->files->get('file');
        $fileName = $request->get('name') ?? $file->getClientOriginalName();
        $entityType = $request->get('entity_type');
        $entityId = $request->get('entity_id');
        $pStreamId = $request->get('product_stream_id');
        $type = $request->get('type') ?? 'attachment';
        $streamId = null;
        $streamService = null;
        $path = File::generatePath($fileName, $file->guessClientExtension(), $entityType, $entityId);

        try {
            storage()->write($path, $file);
            $fileData = File::analyze($path);
            if ($type == 'main_video' && $pStreamId) {
                $streamService = 'kavimo';
                $streamId = Kavimo::upload_from_url(File::getUrl($path), $pStreamId, $fileName);
            }
        } catch (Exception $e) {
            return Responses::failed("ERROR: {$e->getMessage()}", $e);
        }

        $data = [
            'user_id' => $userId,
            'uri' => $path,
            'type' => $type,
            'entity_type' => $entityType,
            'entity_id' => $entityId,
            'name' => $fileData['filename'],
            'duration' => isset($fileData['playtime_seconds']) ? round($fileData['playtime_seconds']) : null,
            'stream_id' => $streamId,
            'stream_service' => $streamService,
            'user_ip' => $request->getClientIp(),
            'extension' => $file->getClientOriginalExtension(),
            'mime_type' => $file->getClientMimeType(),
            'size' => $file->getSize(),
        ];
        $referer = $request->headers->get('referer');
        $this->storeInfo($data, $referer);
        $data['url'] = File::getUrl($path);

        return Responses::succeed('با موفقیت آپلود شد', $data);
    }

    public function storeInfo(array $data, $referer)
    {
        $db = app(DB::class);
        $host = Url::getHost($referer);
        if (! $host) {
            $referer = null;
        }
        $result = $db->insert('files', array_merge($data, [
            'host' => $host,
            'referer' => $referer,
            'created_at' => date('Y-m-d H:i:s')
        ]));

        if (! $result) {
            logger()->error($db->error()[2]);
        }
    }
}