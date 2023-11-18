<script type="module">
    $(function () {

        //data from array
        var data = [
            {
                id: 0,
                text: 'میلاد بسحاق'
            },
            {
                id: 1,
                text: 'لقمان آوند'
            },
            {
                id: 2,
                text: 'محمد گازری',
                "disabled": true
            },
            {
                id: 3,
                text: 'امیر صالحی'
            }
        ];
        $(".js-example-data-array").select2({
            data: data
        });

        //data from ajax
        $('.js-example-data-ajax').select2({
            ajax: {
                url: '/api/v1/users',
                dataType: 'json',
                data: function (params) {
                    return {
                        s: params.term,
                    };
                },
                processResults: function (data) {
                    let results = data.data.data.map(item => {
                        return {
                            id: item.id,
                            text: item.display_name,
                        };
                    });
                    return {
                        results: results,
                    };
                }
            }
        });

        //template
        var data_template = [{
            id: 0,
            html: '<div style="color:var(--primary)">میلاد بسحاق</div><div>طراح رابط کاربری در مجموعه سون‌لرن</div>',
            text: 'میلاد بسحاق'
        }, {
            id: 1,
            html: '<div style="color:var(--primary)">لقمان آوند</div><div><small>مدیرعامل مجموعه سون‌لرن</small></div>',
            text: 'لقمان آوند'
        }];
        $(".select2_template").select2({
            data: data_template,
            escapeMarkup: function(markup) {
                return markup;
            },
            templateResult: function(data) {
                return data.html;
            },
            templateSelection: function(data) {
                return data.text;
            }
        });

        //Color template
        var data_template_color = [{
            id: 1,
            selection: '<div class="select2-custom-option"><small class="color" style="background: #2679d5"></small> آبی</div>',
            result: '<div class="select2-custom-option"><small class="color" style="background: #2679d5"></small> آبی</div>',
            text: 'آبی'
        },{
            id: 2,
            selection: '<div class="select2-custom-option"><small class="color" style="background: #ff5971"></small> قرمز</div>',
            result: '<div class="select2-custom-option"><small class="color" style="background: #ff5971"></small> قرمز</div>',
            text: 'قرمز'
        },{
            id: 3,
            selection: '<div class="select2-custom-option"><small class="color" style="background: #05e293"></small> سبز</div>',
            result: '<div class="select2-custom-option"><small class="color" style="background: #05e293"></small> سبز</div>',
            text: 'سبز'
        },{
            id: 4,
            selection: '<div class="select2-custom-option"><small class="color" style="background: #d9b42d"></small> زرد</div>',
            result: '<div class="select2-custom-option"><small class="color" style="background: #d9b42d"></small> زرد</div>',
            text: 'زرد'
        },{
            id: 5,
            selection: '<div class="select2-custom-option"><small class="color" style="background: #a492e0"></small> بنفش</div>',
            result: '<div class="select2-custom-option"><small class="color" style="background: #a492e0"></small> بنفش</div>',
            text: 'بنفش'
        }];
        $(".select2_template_color").select2({
            data: data_template_color,
            escapeMarkup: function(markup) {
                return markup;
            },
            templateResult: function(data) {
                return data.result;
            },
            templateSelection: function(data) {
                return data.selection;
            }
        })

        //Color template
        var data_template_icon = [{
            id: 1,
            selection: '<div class="select2-custom-option"><i class="icon si-play-circle"></i> si-play-circle</div>',
            result: '<div class="select2-custom-option"><i class="icon si-play-circle"></i> si-play-circle</div>',
            text: 'si-play-circle'
        },{
            id: 2,
            selection: '<div class="select2-custom-option"><i class="icon si-box"></i> si-box</div>',
            result: '<div class="select2-custom-option"><i class="icon si-box"></i> si-box</div>',
            text: 'si-box'
        },{
            id: 3,
            selection: '<div class="select2-custom-option"><i class="icon si-user"></i> si-user</div>',
            result: '<div class="select2-custom-option"><i class="icon si-user"></i> si-user</div>',
            text: 'si-user'
        },
        ];
        $(".select2_template_icon").select2({
            data: data_template_icon,
            escapeMarkup: function(markup) {
                return markup;
            },
            templateResult: function(data) {
                return data.result;
            },
            templateSelection: function(data) {
                return data.selection;
            }
        })

        //User template
        var data_template_avatar = [
            @for($i=0;$i<=20;$i++)
                <?php
                    $full_name = FAKER('full_name');
                    $avatar = $i+1;
                    ?>
            {
                id: {{ $i+1 }},
                selection: '<div class="select2-custom-option"> <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</div>',
                result: '<div class="select2-custom-option"> <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</div>',
                text: '{{ $full_name }}'
            },
            @endfor
        ];
        $(".select2_template_avatar").select2({
            data: data_template_avatar,
            escapeMarkup: function(markup) {
                return markup;
            },
            templateResult: function(data) {
                return data.result;
            },
            templateSelection: function(data) {
                return data.selection;
            }
        })

        //user info template
        var data_template_user_info = [
            @for($i=0;$i<=20;$i++)
                <?php
                    $avatar = $i+1;
                    $full_name = FAKER('full_name');
                    $mobile = FAKER('mobile');
                    $email = FAKER('email');
                    ?>
            {
                id: {{ $i+1 }},
                selection: '<span class="select2-custom-option"> <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</span>',
                result: '<span class="select2-custom-option"> <img class="avatar" src="{{ Vite::asset('resources/assets/img/demo/avatar/'.$avatar.'.png') }}"> {{ $full_name }}</span><span class="pt-2 t-subtitle ltr select2-custom-option"><i class="si-email-r icon-fix"></i>{{ $email }}</span><span class="t-subtitle ltr select2-custom-option"><i class="si-smartphone-r icon-fix"></i>{{ $mobile }}</span>',
                text: '{{ $full_name.' - '.$mobile.' - '.$email }}'
            },
            @endfor
        ];
        $(".select2_template_user_info").select2({
            data: data_template_user_info,
            escapeMarkup: function(markup) {
                return markup;
            },
            templateResult: function(data) {
                return data.result;
            },
            templateSelection: function(data) {
                return data.selection;
            }
        })
    })
</script>