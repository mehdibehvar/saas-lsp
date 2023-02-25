<?php
$array_input_range = array("low","medium","high");
?>
<tr>
    <th class="px-4 text-end">{{ FAKER('candidate') }}</th>
    <td class="p-1">
        <div class="input-range {{ $array_input_range[rand(0,2)] }}">
            <span class="arrow si-chevron-right-r plus"></span>
            <span class="value">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
            <span class="arrow si-chevron-left-r minus"></span>
            <input type="range" min="1" max="10" value="1" step="10">
        </div>
    </td>
    <td class="p-1">
        <div class="input-range {{ $array_input_range[rand(0,2)] }}">
            <span class="arrow si-chevron-right-r plus"></span>
            <span class="value">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
            <span class="arrow si-chevron-left-r minus"></span>
            <input type="range" min="1" max="10" value="1" step="10">
        </div>
    </td>
    <td class="p-1">
        <div class="input-range {{ $array_input_range[rand(0,2)] }}">
            <span class="arrow si-chevron-right-r plus"></span>
            <span class="value">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
            <span class="arrow si-chevron-left-r minus"></span>
            <input type="range" min="1" max="10" value="1" step="10">
        </div>
    </td>
    <td class="p-1">
        <div class="input-range {{ $array_input_range[rand(0,2)] }}">
            <span class="arrow si-chevron-right-r plus"></span>
            <span class="value">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
            <span class="arrow si-chevron-left-r minus"></span>
            <input type="range" min="1" max="10" value="1" step="10">
        </div>
    </td>
    <td class="p-1">
        <div class="input-range {{ $array_input_range[rand(0,2)] }}">
            <span class="arrow si-chevron-right-r plus"></span>
            <span class="value">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
            <span class="arrow si-chevron-left-r minus"></span>
            <input type="range" min="1" max="10" value="1" step="10">
        </div>
    </td>
    <td class="p-1">
        <div class="input-range {{ $array_input_range[rand(0,2)] }}">
            <span class="arrow si-chevron-right-r plus"></span>
            <span class="value">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
            <span class="arrow si-chevron-left-r minus"></span>
            <input type="range" min="1" max="10" value="1" step="10">
        </div>
    </td>
</tr>
