<div class="footer">
    <div class="card-inline table-responsive">
        <table class="text-center">
            <caption>
                <div class="caption">
                    لیست خرید های کاربر
                    <span class="badge-success me-auto">{{ $user->payment_sum }} تومان</span>
                    <span class="badge-primary">{{ $user->payment_count }} خرید</span>
                </div>
            </caption>
            <thead>
            <tr>
                <th class="text-end">عنوان دوره</th>
                <th>نوع ثبت نام</th>
                <th>تاریخ ثبت نام</th>
                <th>تاریخ انقضا</th>
                <th>تعهد پرداخت</th>
                <th class="text-start">پرداختی</th>
            </tr>
            </thead>
            <tbody class="border-0">
            <?php $rand_number = rand(1, 4) ?>
            {{--                                $user->enrollments--}}
            @foreach( [] as $enrollment)
                <tr>
                    <td class="text-end">{{ $enrollment->product->title }}</td>
                    <td>-</td>
                    <td>{{ $enrollment->created_at }}</td>
                    <td>{{ $enrollment->support_expiration_date }}</td>
                    <td>-</td>
                    <td class="text-start fw-700"><?= FAKER('price') ?></td>
                </tr>
            @endforeach
            <tr class="text-success">
                <td colspan="4" class="text-end fw-700"> مجموع
                    برای {{ /*$user->enrollments->count()*/ 0 }} دوره
                </td>
                <td class="fw-700"><?= FAKER('price') ?></td>
                <td class="fw-700 text-start"><?= FAKER('price') ?></td>
            </tr>
            </tbody>
        </table>
    </div>
</div>
