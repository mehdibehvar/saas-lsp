<?php

namespace App\Core\BPMS\Shared\Enums;

enum Source: string
{
    case Manual = 'ثبت دستی';
    case AbandonedCart = 'سبد رهاشده';
    case ProductPage = 'لندینگ دوره';
    case CampaignPage = 'لندینگ کمپین';
    case ConsultForm = 'فرم مشاوره';
    case LeadPage = 'ثبت لید';
    case CourseEnrollment = 'ثبت نام دوره';
    case CourseCompletion = 'تکمیل دوره';
    case MassCreation = 'ایجاد انبوه از پنل';
}
