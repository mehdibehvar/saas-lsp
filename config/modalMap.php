<?php

return [
    'users' => \App\Core\User\Entities\User::class,
    'personas' => \App\Core\Persona\Entities\Persona::class,
    'topics' => \App\Modules\Support\Entities\Topic::class,
    'reply' => \App\Modules\Support\Entities\Reply::class,
    'okbTopics' => \App\Modules\OKB\Entities\OKBTopic::class,
    'okbReply' => \App\Modules\OKB\Entities\OKBReply::class,
];
