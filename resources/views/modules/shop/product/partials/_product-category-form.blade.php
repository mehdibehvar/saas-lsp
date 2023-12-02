<div class="col-lg-8 col-12">
    <div class="input-group">
        <label>دسته‌بندی</label>
        <select name="category_id" id="category_id">

        </select>
    </div>
</div>
<div class="col-12 col-sm-4 me-auto d-flex" id="button-box">
    <button id="start" type="button" class="btn-primary px-5 me-auto">شروع
        <i class="si-arrow-left-r"></i>
    </button>
</div>

@section("footer")
    <script type="module">
        $(document).ready(function () {
            $('#category_id').select2({
                ajax: {
                    url: '/core/term/list?type=category&module=shop',
                    dataType: 'json',
                    data: function (params) {
                        return {
                            s: params.term,
                        };
                    },
                    processResults: function (data) {
                        if(data.data.terms.length == 0) {
                            var startButton = document.getElementById("start");
                            $("#button-box").append("<a href='{{route('core.term.list', ['module' => 'shop', 'type' => 'category', 'menu' => 'shop', 'et' => 'shop_products'])}}' class='btn-primary px-5 me-auto'>ایجاد دسته‌بندی</a>");
                            startButton.style.display = 'none';
                        }

                        let results = data.data.terms.map(item => {
                            return {
                                id: item.id,
                                text: item.id + ' - ' + item.name_fa,
                            };
                        });
                        return {
                            results: results,
                        };
                    }
                }
            });
        });

        $('#start').click(function () {
            let id = $('#category_id').val();
            window.location.href = `/shop/product/add?category_id=${id}`;
        });
    </script>
@endsection
@section("header")
    <style>
        span.select2-container.select2-container--default.select2-container--open {
            z-index: 10000000000000000000;
        }
    </style>
@endsection
