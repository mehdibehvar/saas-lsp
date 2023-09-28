<?php

namespace App\Modules\Support\Enums;

enum CommunityTopicOrder: string
{
    case Newest = 'newest';
    case MostControversial = 'mostControversial';
    case NoReplies = 'noReplies';
}
