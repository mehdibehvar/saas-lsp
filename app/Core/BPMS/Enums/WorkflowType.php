<?php

namespace App\Core\BPMS\Enums;

enum WorkflowType: string
{
    case Crm = 'crm';
    case Sale = 'sale';
    case Task = 'task';
    case Project = 'project';
    case Request = 'request';
}
