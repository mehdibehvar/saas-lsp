<tr>
    <td class="fw-700 fs-17"> <span class="fw-600 fs-19 ps-1">{{ PERSIAN_NUMBER($i).") " }}</span> {{ FAKER('question') }}</td>
    <td class="d-inline-flex" style="width: 150px">
        <input type="range" min="1" max="100" value="0">
        <span class="fw-700 text-primary pe-3 position-relative top-pos-3">{{ PERSIAN_NUMBER(rand(1,10)) }}</span>
    </td>
</tr>
