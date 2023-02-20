@extends('app.default.layout.base')
@section('title', 'صفحه امتیازدهی کاندیدای '.FAKER('candidate'))
@section('content')
    <div class="dash-content">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item active">
                    <i class="icon si-star"></i>
                    <div class="text">
                        <span class="title">{{ 'صفحه امتیازدهی کاندیدای '.FAKER('candidate') }}</span>
                    </div>
                </div>
            </div>
            <div class="content">
                @for($i=1;$i<=10;$i++)
                    @relativeInclude('partials._form-editor-item')
                @endfor
            </div>
        </section>
    </div>
@endsection
@section('modals')
@endsection
@section('footer')
    <script>
        function PersianNumber($number){
            $number = $number.replace(/\d/g, d => "۰۱۲۳۴۵۶۷۸۹"[d])
            return $number;
        }
        // $('.input-range .minus').click(function (){
        //     const input = $(this).closest('.input-range').find('input');
        //     const value = parseInt(input.val()) - 1;
        //     input.val(value);
        //     console.log(input.val())
        // });
        // $('.input-range .plus').click(function (){
        //     const input = $(this).closest('.input-range').find('input');
        //     const value = parseInt(input.val()) + 1;
        //     input.val(value);
        //     console.log(input.val())
        // });
    </script>
@endsection
