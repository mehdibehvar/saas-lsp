<?php

namespace App\Core\Translator\Http\Controllers;

use App\Core\General\Services\AIServices\Translator\Translator;
use App\Core\General\Services\ResponseFactory\JsonResponse;
use Illuminate\Http\Request;

class TranslatorController
{
    public function translate(Request $request)
    {
        $request->validate([
            'content' => 'required|string'
        ]);
        $text = $request->get('content');
        $result = Translator::translate($text);

        return JsonResponse::success('', ['html' => $result]);
    }
}
