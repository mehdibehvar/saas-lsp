<?php

namespace App\Core\Quiz\Enums;

enum AnswersheetStatus: string
{
    case Inprogress = 'inprogress';
    case AwaitingCorrection = 'awaiting_correction';
    case Failed = 'failed';
    case Passed = 'passed';
    case Canceled = 'canceled';
    case Survey = 'survey';
}
