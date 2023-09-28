<?php

namespace App\Modules\LMS\Assessment\DTOs;

use Illuminate\Http\Request;

class AnswerObjectValue
{
    public function fromRequest(Request $request): array
    {
        $queryStrings = null;
        if (!$request->getQueryString()) {
            if ($request->request->has('status')) {
                $request->request->remove('status');
            }
            if ($request->request->has('step')) {
                $request->request->remove('step');
            }

            foreach ($request->request->all() as $key => $value) {
                if (array_key_last($request->request->all()) == $key) {
                    $queryStrings .= sprintf("%s=%s", $key, $value);
                } else {
                    $queryStrings .= sprintf("%s=%s&", $key, $value);
                }
            }
        } else {
            $queryStrings = $request->getQueryString();
        }

        if (is_null($queryStrings) or empty($queryStrings)) {
            return false;
        }
        $options = explode('&', $queryStrings);
        foreach ($options as $key => $value) {
            $options[$key] = (int)substr($value, strpos($value, '=') + 1);
        }

        return $options;
    }
}
