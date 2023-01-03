<?php

namespace Modules\LMS\Enums;

enum ProductStatus: int
{
    case Draft = 1;
    case Presale = 2;
    case InProgress = 3;
    case Completed = 4;
    case Archived = 6;
}
