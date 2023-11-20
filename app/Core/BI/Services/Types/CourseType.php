<?php

namespace App\Core\BI\Services\Types;

class CourseType extends BaseType
{
    private array $courses = [];

    public function addCourse(
        string $title,
        string $color,
        string $progress_percent,
        string $chapter_url,
        string $continue_url,
        string $icon = null,
        string $teacher_name = null,
    ): self {
        $this->courses[] = compact(
            'title',
            'color',
            'icon',
            'teacher_name',
            'progress_percent',
            'chapter_url',
            'continue_url'
        );

        $this->setOption(['courses' => $this->courses]);

        return $this;
    }

    public function moreCourseUrl(string $url)
    {
        $this->setOption(['more_course_url' => $url]);
    }
}