@extends('layouts.base')

@section('title', 'داشبورد')

@section('breadcrumb')
    @component('Component::breadcrumbs', ['withoutDashboard'=>true])
        @slot('items', ['داشبورد'])
    @endcomponent
@endsection
@section('header')
@endsection

@section('content')
    <div class="dash-content p-stable">
        <div class="board">
            @for($ii=0;$ii<=2;$ii++)
                <div class="board-list-wrapper">
                    <div class="board-list">
                        <div class="board-list-header">
                            <textarea class="editable" pellcheck="false" maxlength="512">Name</textarea>
                            <div class="board-btn square flat dropdown right">
                                <i class="si-more-horiz"></i>
                                <div class="menu lg closeable">
                                    <span class="header sm">
                                        فهرست اکشن‌ها
                                        <span class="board-btn square flat close"><i class="si-cross-r"></i></span>
                                    </span>
                                    <a class="sm" href="#">افزودن کارد ...</a>
                                    <a class="sm" href="#">کپی لیست ...</a>
                                    <a class="sm" href="#">انتقال لیست...</a>
                                    <a class="sm" href="#">مشاهده</a>
                                    <div class="separator"></div>
                                    <a class="sm" href="#">مرتب سازی</a>
                                    <div class="separator"></div>
                                    <a class="sm" href="#">آرشیو کردن لیست</a>
                                </div>
                            </div>
                        </div>
                        <div class="board-list-cards" id="a-{{$ii+1}}">
                            @for($i=0;$i<=rand(1,6);$i++)
                                <a class="board-list-card">
                                    <div class="details">
                                    <span class="title">
                                        <img class="avatar" src="{{ asset('img/demo/avatar/'.rand(1,22).'.png') }}" alt="{{ FAKER('full_name') }}">
                                        {{ FAKER('full_name') }}
                                    </span>
                                        <small class="subtitle">{{ FAKER('course') }}</small>
                                        <span class="board-btn square">
                                            <i class="si-edit-3-r"></i>
                                        </span>
                                    </div>
                                </a>
                            @endfor
                        </div>
                        <div class="board-list-footer">
                            <div class="board-btn flex-grow-1 justify-content-start">
                                <i class="si-plus-r lg"></i>
                                <span class="title">افزودن تسک جدید</span>
                            </div>
                            <div class="board-btn square">
                                <i class="si-border-common-r"></i>
                            </div>
                        </div>
                    </div>
                </div>
            @endfor
                <div class="board-list-wrapper">
                    <div class="board-btn lg glass flex-grow-1 justify-content-start">
                        <i class="si-plus-r lg"></i>
                        <span class="title fw-600">افزودن لیست جدید</span>
                    </div>
                </div>
        </div>
    </div>
@endsection

@section('modals')
@endsection

@section('footer')
    @include('Script::dragula')
    <script>
        /* Custom Dragula JS */
        dragula([
            document.getElementById("a-1"),
            document.getElementById("a-2"),
            document.getElementById("a-3"),
        ]);
        removeOnSpill: false
            .on("drag", function(el) {
                el.className.replace("ex-moved", "");
            })
            .on("drop", function(el) {
                el.className += "ex-moved";
            })
            .on("over", function(el, container) {
                container.className += "ex-over";
            })
            .on("out", function(el, container) {
                container.className.replace("ex-over", "");
            });

        /* Vanilla JS to add a new task */
        function addTask() {
            /* Get task text from input */
            var inputTask = document.getElementById("taskText").value;
            /* Add task to the 'To Do' column */
            document.getElementById("to-do").innerHTML +=
                "<li class='task'><p>" + inputTask + "</p></li>";
            /* Clear task text from input after adding task */
            document.getElementById("taskText").value = "";
        }

        /* Vanilla JS to delete tasks in 'Trash' column */
        function emptyTrash() {
            /* Clear tasks from 'Trash' column */
            document.getElementById("trash").innerHTML = "";
        }
    </script>
@endsection
