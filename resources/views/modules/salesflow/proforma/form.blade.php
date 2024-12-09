<div class="card h-100 gap-0">
    <div class="header py-3">
        <i class="icon si-book-plus-r"></i>
        <span class="title">صدور پیش فاکتور</span>
    </div>

    <div class="list-row-simple bg-white m-0">
        <form class="row" action="">

            <table class="responsive table-bordered">

                <tr>
                    <th colspan="8">
                        <div class="d-flex justify-content-between border w-100 fw-500">
                            <span>
                                <i class="si-checkbox-square-r fs-20 text-success font-weight-bold ms-2"
                                   style="vertical-align:middle"></i>
                                {{ $formData['full_name'] }} ({{ $formData['mobile'] }})
                            </span>
                            <span>{{ $formData['enrollments_count'] }} دوره، {{ $formData['days_with_us'] }} روز با ما</span>
                        </div>
                    </th>
                </tr>

                <tr>
                    <td></td>
                    <td colspan="3">محصول</td>
                    <td>تعداد</td>
                    <td>قیمت واحد (تومان)</td>
                    <td>ارزش افزوده</td>
                    <td>مبلغ کل</td>
                </tr>

                @foreach($formData['products'] as $product)
                    <tr>
                        <td>{{ $loop->index + 1 }}</td>
                        <td colspan="3">{{ $product['title'] }}</td>
                        <td>1</td>
                        <td>{{ $product['price']['readable'] }}</td>
                        <td>{{ $product['tax_value']['readable'] }}</td>
                        <td>{{ $product['price_with_tax']['readable'] }}</td>
                    </tr>
                @endforeach

                <tr>
                    <td class="fw-700">+</td>
                    <td colspan="3">مجموع</td>
                    <td>{{ $formData['total']['count'] }}</td>
                    <td>{{ $formData['total']['total_price']['readable'] }}</td>
                    <td>{{ $formData['total']['total_tax_value']['readable'] }}</td>
                    <td>{{ $formData['total']['total_price_with_tax']['readable'] }}</td>
                </tr>

            </table>

        </form>
    </div>

</div>
