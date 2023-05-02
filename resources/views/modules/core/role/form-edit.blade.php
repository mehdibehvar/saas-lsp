@extends('layouts.base')
@section('title', 'ویرایش سطح دسترسی')
@section('content')
    <div class="dash-content">
        <section>
            <div class="header row">
                <div class="col-3 ltr me-auto">
                    <a href="" class="btn-circle sm si-shield-check" title="نمایش همه نقش ها"></a>
                </div>
                <div class="col-xl-2 col-md-3 col-sm-5 col-9">
                    <select name="" id="" class="select-js-filter">
                    </select>
                </div>
            </div>
            <div class="content">
                <div class="row justify-content-center mx-0">
                    <form class="col-lg-7 text-center" action="{{ route('core.role.update', $role->name_en) }}"
                          data-after-success="refresh"
                          method="post" class="ajax-form">
                        @method('put')
                        @csrf
                        <input type="hidden" name="role_slug" value="education_manager">
                        <div class="card-info grid text-end">
                            <div class="item lg active w-100">
                                <i class="icon si-shield-check"></i>
                                <div class="text">
                                    <span class="title">{{ $role->name_fa }}</span>
                                    <span class="subtitle">{{ $role->name_en }}</span>
                                </div>
                            </div>
                        </div>
                        <div class="table-responsive">
                            <table class="flex-align-item-center">
                                <thead>
                                <tr>
                                    <th>
                                        وضعیت دسترسی
                                    </th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($permissions as $permission)
                                    <tr>
                                        <td class="py-2">
                                            <label>
                                                <input class="switch" type="checkbox" name="permissions[]"
                                                       value="{{ $permission->name_en }}" {{ in_array($permission->name_en, $role->permissions) ? 'checked' :'' }}>
                                            </label>
                                            <span class="text-end lh-1-5">{{ $permission->name_fa }}</span>
                                            <span class="me-auto text-secondary-70">{{ $permission->name_en }}</span>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                        <button class="btn-primary mt-5" type="submit">ذخیره و ارسال</button>
                    </form>
                </div>
            </div>
        </section>
    </div>
@endsection
@section('footer')
    @include('Script::magic-suggest')
    <script>
        $('.select-js-filter').magicSuggest({
            placeholder: 'انتخاب نقش کاربری...',
            cls: 'select-js w-100'
        });
    </script>
@endsection
