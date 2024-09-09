@foreach ($tasks as $task)
    @include('modules.bpms.components._task-item', $task)
@endforeach
