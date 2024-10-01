<?php

namespace App\Core\Platform\Services\HtmlGenerators;

use App\Core\Platform\Contracts\HtmlGenerator;
use App\Core\Platform\Entities\Setting;

class FileHtmlGenerator implements HtmlGenerator
{
    public function generate(Setting $setting): string
    {
        $html = "<v-uploader :simple-uploader='true' :has-preview='true' entity-type='{$setting->getMorphClass()}' entity-id='{$setting->id}' thumb-class='full-width' uploader-text='{$setting->title}' key-name='{$setting->key}'></v-uploader>";

        if ($setting->value) {
            $html .= "<a target='_blank' href='{$setting->value}' class='fs-13 text-secondary-70'>{$setting->value}</a>";
        }

        return $html;
    }
}
