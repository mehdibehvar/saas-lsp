<?php

namespace Modules\BPM\Enums;

enum Source: string
{
    case MANUAL = 'ثبت دستی';
    case ABANDONED_CART = 'سبد رهاشده';
    case PRODUCT_PAGE = 'لندینگ دوره';
    case CAMPAIGN_PAGE = 'لندینگ کمپین';
    case CONSULT_FORM = 'فرم مشاوره';
    case LEAD_PAGE = 'ثبت لید';
    case COURSE_ENROLLMENT = 'ثبت نام دوره';
    case COURSE_COMPLETION = 'تکمیل دوره';
    case MASS_CREATION = 'ایجاد انبوه از پنل';

    
}
