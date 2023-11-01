<div class="card shadow h-100">
    <div class="px-0 smooth-gradient" style="max-height: 400px" data-simplebar
         data-simplebar-direction='rtl'>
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
            @foreach($stats['data']['devices'] as $device)
                <tr class="bt-0">
                    <td class="text-end fw-600">
                        <div class="d-flex align-items-center justify-content-start gap-2">
                            <img class="avatar border-radius-0 ms-1" alt="Icon"
                                 src="{{ getFavIcon($device['value'], 'devices') }}">
                            <span class="t-text fw-700">{{ $device['value'] }}</span>
                        </div>
                    </td>
                    <td class="text-start">
                        <div class="d-flex align-items-center justify-content-end gap-2">
                            <span class="badge-secondary-light sm fa-number">{{ $device['count'] }}</span>
                            <small
                                class="text-secondary-40 fa-number">{{ round($device['count'] / $stats['total'] * 100) }}
                                ٪</small>
                        </div>
                    </td>
                </tr>
                <tr class="bt-0">
                    <td colspan="2" class="pb-3 pt-1">
                        <div class="progress xs bg-secondary-5">
                            <div style="width: {{ $device['count'] / $stats['total'] * 100 }}%"
                                 class="bg-primary-70"></div>
                        </div>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
