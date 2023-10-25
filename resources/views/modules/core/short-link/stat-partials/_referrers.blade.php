<div class="card shadow overflow-hidden">
    <div class="px-0 smooth-gradient" style="max-height: 400px" data-simplebar
         data-simplebar-direction='rtl'>
        <table class="header-sm hoverless">
            <thead>
            <tr>
                <th colspan="2"
                    class="position-sticky top-0 bg-white z-index-1 border-radius-base">
                                                            <span
                                                                class="text-secondary fw-700 t-title py-2">ارجاع دهنده</span>
                </th>
            </tr>
            <tr>
                <th class="text-end">نام</th>
                <th class="text-start">کلیک</th>
            </tr>
            </thead>
            <tbody>
            @for($i=0;$i<=12;$i++)
                <tr class="bt-0">
                    <td class="text-end fw-600">
                        <div
                            class="d-flex align-items-center justify-content-start gap-2">
                            <img class="avatar border-radius-0 ms-1"
                                 src="{{ asset('/img/demo/language').'/'.rand(1,5).'.svg' }}"
                                 alt="">
                            <span
                                class="t-text fw-700">{{ FAKER('course') }}</span>
                        </div>
                    </td>
                    <td class="text-start">
                        <div
                            class="d-flex align-items-center justify-content-end gap-2">
                                                                    <span
                                                                        class="badge-secondary-light sm">{{ to_persian(rand(1,50)) }}</span>
                            <small
                                class="text-secondary-40">{{ to_persian(rand(1,100)) }}
                                ٪</small>
                        </div>
                    </td>
                </tr>
                <tr class="bt-0">
                    <td colspan="2" class="pb-3 pt-1">
                        <div class="progress xs bg-secondary-5">
                            <div style="width: {{ rand(1,100) }}%"
                                 class="bg-primary-70"></div>
                        </div>
                    </td>
                </tr>
            @endfor
            </tbody>
        </table>
    </div>
</div>
