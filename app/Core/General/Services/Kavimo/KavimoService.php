<?php

namespace App\Core\General\Services\Kavimo;

class KavimoService
{

    public static function api_key()
    {
        return config('services.video_streaming.api_key');
    }

    public static function auth()
    {
        return self::get('auth');
    }

    public static function get_projects()
    {
        $result = self::post('projects');

        if (!self::succeed($result))
            return [];

        return $result->response;
    }

    public static function get_project($project_id)
    {
        $result = self::post('projects', ['id' => $project_id]);
        if (!self::succeed($result))
            return null;
        return $result->response[0];
    }

    public static function create_project($name, $description = null)
    {
        $result = self::post('projects/create', ['name' => $name, 'description' => $description]);
        if (!self::succeed($result))
            return null;
        return $result->response->inserted_id;
    }

    public static function update_project($project_id, $name, $description = null)
    {
        $data = ['id' => $project_id, 'name' => $name];
        if (!is_null($description))
            $data['description'] = $description;

        $result = self::post('projects/update', $data);
        if (!self::succeed($result))
            return null;
        return $result->response->updated_id;
    }

    public static function delete_project($project_id)
    {
        $result = self::post('projects/delete', ['id' => $project_id]);
        if (!self::succeed($result))
            return false;
        return true;
    }

    public static function get_medias($project_id = null)
    {
        $data = [];
        if (!is_null($project_id))
            $data = ["project_id" => $project_id];

        $result = self::post('medias', $data);

        if (!self::succeed($result))
            return [];

        return $result->response;
    }

    public static function get_media($media_id)
    {
        $result = self::post('medias', ['media_id' => $media_id]);
        if (!self::succeed($result))
            return null;
        return $result->response[0];
    }

    public static function get_download_links($media_id, $expire_time = 7200)
    {
        $result = self::post('medias/download', ['media_id' => $media_id]);
        if (!self::succeed($result))
            return null;
        return $result->response;
    }

    public static function upload_from_url($url, $project_id = null, $title = null)
    {
        $result = self::post('remote/create', ["url" => $url, 'project_id' => $project_id, 'title' => $title]);
        if (!self::succeed($result))
            return null;
        return $result->response->media_id;
    }

    public static function upload_from_local($source, $project_id = null, $title = null)
    {
        $result = self::post('medias/upload', ["source" => $source, "project_id" => $project_id, 'title' => $title]);
        if (!self::succeed($result))
            return null;
        return $result->media;
    }

    public static function update_media($media_id, $title, $params = [])
    {
        $data = ['media_id' => $media_id, 'title' => $title];
        $data = array_merge($data, $params);
        $result = self::post('medias/update', $data);
        if (!self::succeed($result))
            return null;
        return $result->response->media_id;
    }

    public static function delete_media($project_id)
    {
        $result = self::post('medias/delete', ['media_id' => $project_id]);
        if (!self::succeed($result))
            return false;
        return true;
    }

    # utility methods for kavimo service
    public static function request($http_verb, $uri, $data = [])
    {
        $uri = trim($uri, '/');
        $endpoint = "https://stream.7learn.com/api/v1/$uri/?access-token=" . self::api_key();
        $crl = curl_init();

        curl_setopt($crl, CURLOPT_URL, $endpoint);
        curl_setopt($crl, CURLOPT_TIMEOUT, 3);
        curl_setopt($crl, CURLOPT_RETURNTRANSFER, TRUE);
        curl_setopt($crl, CURLOPT_CUSTOMREQUEST, $http_verb);

        if (isset($data['source'])) {
            $filePath = $data['source'];
            $data['source'] = curl_file_create($filePath, mime_content_type($filePath), basename($filePath));
            curl_setopt($crl, CURLOPT_POSTFIELDS, $data);
        } else {
            curl_setopt($crl, CURLOPT_HTTPHEADER, ['Content-Type:application/json']);
            curl_setopt($crl, CURLOPT_POSTFIELDS, json_encode($data, JSON_UNESCAPED_UNICODE));
        }

        $result = curl_exec($crl);
        $error = curl_error($crl);
        curl_close($crl);
        if ($error)
            return ['response' => "Error: $error"];

        return json_decode($result);
    }

    public static function get($uri, $data = [])
    {
        return self::request('GET', $uri, $data);
    }

    public static function post($uri, $data = [])
    {
        return self::request('POST', $uri, $data);
    }

    public static function succeed($result)
    {
        $isOk = (!is_null($result) && ($result?->success ?? null));
        return $isOk;
    }

    public static function is_ready_to_play($media_id)
    {
        $media = self::get_media($media_id);
        return $media?->progress?->ready_to_play ?? false;
    }

}
