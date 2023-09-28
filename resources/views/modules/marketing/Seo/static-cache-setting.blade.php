@extends('modules.marketing.Seo.dashboard')
@section('tab-content')
    @include('components._settings_render', [
        'module' => $module,
        'settings' => $staticCacheSetting
    ])
@endsection
