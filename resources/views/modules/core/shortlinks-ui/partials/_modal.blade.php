<div class="modal lg" id="shortlinks-modal">
    <div data-simplebar data-simplebar-direction='rtl' class="h-100 border-radius-base">
        <div class="card bg-secondary-5 pb-0 gap-0 overflow-hidden">
            <div class="list-row shadow">
                <div class="content px-0">
                    <i class="separator si-send-2-r"></i>
                    <div class="list-col">
                        <span class="title lg">{{ to_persian(rand(1,10000)) }} کلیک</span>
                    </div>
                    <div class="list-col flex-grow-1 align-items-end">
                        <span class="subtitle">7li.nl/391</span>
                        <small class="title">7learn.com/course/php-expert</small>
                    </div>
                </div>
            </div>
            <div class="p-4">
                <div class="row">
                    <div class="col-12">
                        <div class="card shadow p-0">
                            <div class="header bg-transparent text-secondary fw-700 t-title py-2 border-bottom border-light">کلیک‌های ۳۰ روز اخیر</div>
                            <div id="chart-small"></div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow overflow-hidden">
                            <div class="px-0 smooth-gradient" style="max-height: 400px" data-simplebar data-simplebar-direction='rtl'>
                                <table class="header-sm hoverless">
                                    <thead>
                                    <tr>
                                        <th colspan="2" class="position-sticky top-0 bg-white z-index-1 border-radius-base">
                                            <span class="text-secondary fw-700 t-title py-2">ارجاع دهنده</span>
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
                                                <div class="d-flex align-items-center justify-content-start gap-2">
                                                    <img class="avatar border-radius-0 ms-1" src="{{ Vite::asset('resources/assets/img/demo/language').'/'.rand(1,5).'.svg' }}" alt="">
                                                    <span class="t-text fw-700">{{ FAKER('course') }}</span>
                                                </div>
                                            </td>
                                            <td class="text-start">
                                                <div class="d-flex align-items-center justify-content-end gap-2">
                                                    <span class="badge-secondary-light sm">{{ to_persian(rand(1,50)) }}</span>
                                                    <small class="text-secondary-40">{{ to_persian(rand(1,100)) }}٪</small>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="bt-0">
                                            <td colspan="2" class="pb-3 pt-1">
                                                <div class="progress xs bg-secondary-5">
                                                    <div style="width: {{ rand(1,100) }}%" class="bg-primary-70"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow">
                            <div class="px-0 smooth-gradient" style="max-height: 400px" data-simplebar data-simplebar-direction='rtl'>
                                <table class="header-sm hoverless">
                                    <thead>
                                    <tr>
                                        <th colspan="2">
                                            <span class="text-secondary fw-700 t-title py-2">کشورها</span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-end">نام</th>
                                        <th class="text-start">کلیک</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @for($i=0;$i<=12;$i++)
                                            <?php
                                            $country = FAKER('country');
                                            ?>
                                        <tr class="bt-0">
                                            <td class="text-end fw-600">
                                                <div class="d-flex align-items-center justify-content-start gap-2">
                                                    <img class="avatar ms-1" src="{{ Vite::asset('resources/assets/img/icons/flags/').'/'.$country['flag'] }}" alt="">
                                                    <span class="t-text fw-700">{{ $country['name_fa'] }}</span>
                                                </div>
                                            </td>
                                            <td class="text-start">
                                                <div class="d-flex align-items-center justify-content-end gap-2">
                                                    <span class="badge-secondary-light sm">{{ to_persian(rand(1,50)) }}</span>
                                                    <small class="text-secondary-40">{{ to_persian(rand(1,100)) }}٪</small>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="bt-0">
                                            <td colspan="2" class="pb-3 pt-1">
                                                <div class="progress xs bg-secondary-5">
                                                    <div style="width: {{ rand(1,100) }}%" class="bg-primary-70"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow">
                            <div class="px-0 smooth-gradient" style="max-height: 400px" data-simplebar data-simplebar-direction='rtl'>
                                <table class="header-sm hoverless">
                                    <thead>
                                    <tr>
                                        <th colspan="2">
                                            <span class="text-secondary fw-700 t-title py-2">مرورگرها</span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-end">نام</th>
                                        <th class="text-start">کلیک</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @for($i=0;$i<=12;$i++)
                                            <?php
                                            $browser = FAKER('browser');
                                            ?>
                                        <tr class="bt-0">
                                            <td class="text-end fw-600">
                                                <div class="d-flex align-items-center justify-content-start gap-2">
                                                    <img class="avatar border-radius-0 ms-1" src="{{ Vite::asset('resources/assets/img/icons/browsers/').'/'.$browser['flag'] }}" alt="">
                                                    <span class="t-text fw-700">{{ $browser['name_fa'] }}</span>
                                                </div>
                                            </td>
                                            <td class="text-start">
                                                <div class="d-flex align-items-center justify-content-end gap-2">
                                                    <span class="badge-secondary-light sm">{{ to_persian(rand(1,50)) }}</span>
                                                    <small class="text-secondary-40">{{ to_persian(rand(1,100)) }}٪</small>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="bt-0">
                                            <td colspan="2" class="pb-3 pt-1">
                                                <div class="progress xs bg-secondary-5">
                                                    <div style="width: {{ rand(1,100) }}%" class="bg-primary-70"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-6">
                        <div class="card shadow">
                            <div class="px-0 smooth-gradient" style="max-height: 400px" data-simplebar data-simplebar-direction='rtl'>
                                <table class="header-sm hoverless">
                                    <thead>
                                    <tr>
                                        <th colspan="2">
                                            <span class="text-secondary fw-700 t-title py-2">دستگاه‌ها</span>
                                        </th>
                                    </tr>
                                    <tr>
                                        <th class="text-end">نام</th>
                                        <th class="text-start">کلیک</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @for($i=0;$i<=12;$i++)
                                            <?php
                                            $device = FAKER('device');
                                            ?>
                                        <tr class="bt-0">
                                            <td class="text-end fw-600">
                                                <div class="d-flex align-items-center justify-content-start gap-2">
                                                    <img class="avatar border-radius-0 ms-1" src="{{ Vite::asset('resources/assets/img/icons/devices/').'/'.$device['flag'] }}" alt="">
                                                    <span class="t-text fw-700">{{ $device['name_fa'] }}</span>
                                                </div>
                                            </td>
                                            <td class="text-start">
                                                <div class="d-flex align-items-center justify-content-end gap-2">
                                                    <span class="badge-secondary-light sm">{{ to_persian(rand(1,50)) }}</span>
                                                    <small class="text-secondary-40">{{ to_persian(rand(1,100)) }}٪</small>
                                                </div>
                                            </td>
                                        </tr>
                                        <tr class="bt-0">
                                            <td colspan="2" class="pb-3 pt-1">
                                                <div class="progress xs bg-secondary-5">
                                                    <div style="width: {{ rand(1,100) }}%" class="bg-primary-70"></div>
                                                </div>
                                            </td>
                                        </tr>
                                    @endfor
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
