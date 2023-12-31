<?php

namespace App\Core\BI\Services\Types;

class Course extends BaseType
{
    private array $courses = [];

    public function addCourse(
        string $title,
        string $color,
        string $progress_percent,
        string $chapter_url,
        string $continue_url,
        ?string $banner_url,
        string $default_banner_url,
    ): self {
        $this->courses[] = compact(
            'title',
            'color',
            'progress_percent',
            'chapter_url',
            'continue_url',
            'banner_url',
            'default_banner_url',
        );

        $this->setOption(['courses' => $this->courses]);

        return $this;
    }

    public function moreCourseUrl(string $url)
    {
        $this->setOption(['more_course_url' => $url]);
    }
}