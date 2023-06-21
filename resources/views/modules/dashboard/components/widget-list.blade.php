@foreach($widgets as $widget)
    @include('modules.dashboard.widgets.'.$widget->slug)
@endforeach
