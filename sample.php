<?php

$test = [
    'teachers' => [
        'main_teacher'   => isset($this->product->teachers_id[0]) ? [
            'id'    => ($this->product->teachers_id[0] ?? ''),
            'share' => ($this->product->teachers_share[0] ?? ''),
        ] : null,
        'second_teacher' => isset($this->product->teachers_id[1]) ? [
            'id'    => ($this->product->teachers_id[1] ?? ''),
            'share' => ($this->product->teachers_share[1] ?? ''),
        ] : null,
        'third_teacher'  => isset($this->product->teachers_id[2]) ? [
            'id'    => ($this->product->teachers_id[2] ?? ''),
            'share' => ($this->product->teachers_share[2] ?? ''),
        ] : null,
    ],
];

$test['teachers'] = [
    'main_teacher' => null,
    'second_teacher' => null,
    'third_teacher' => null,
];
if(isset($this->product->teachers_id[0])) {
    $test['teachers']['main_teacher'] = [
        'id'    => $this->product->teachers_id[0],
        'share' => $this->product->teachers_share[0],
    ];
}
if(isset($this->product->teachers_id[1])) {
    $test['teachers']['second_teacher'] = [
        'id'    => $this->product->teachers_id[1],
        'share' => $this->product->teachers_share[1],
    ];
}
if(isset($this->product->teachers_id[1])) {
    $test['teachers']['third_teacher'] = [
        'id'    => $this->product->teachers_id[2],
        'share' => $this->product->teachers_share[2],
    ];
}

foreach ($this->product->teachers_id as $key => $teacherID) {
    $test['teachers'][($key+1).'_teacher'] = [
        'id'    => $teacherID,
        'share' => $this->product->teachers_share[$key],
    ];
}

foreach ($this->product->teachers_id as $key => $teacherID) {
    $test['teachers'][] = [
        'id'    => $teacherID,
        'share' => $this->product->teachers_share[$key],
    ];
}