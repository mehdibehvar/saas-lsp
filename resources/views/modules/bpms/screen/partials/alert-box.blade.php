@if(($emergencyTasksCount + $delayedTasksCount) > 0 )
    <button class="btn-circle transparent position-relative dropdown left ">
        <span class="xs badge-danger rounded circle position-absolute"
              style='top:2px;right:4px;font-feature-settings: "ss02";-moz-font-feature-settings: "ss02";'>
            {{ $emergencyTasksCount + $delayedTasksCount }}
        </span>
        <i class="icon si-bell-r"></i>
        <div class="menu lg p-2">
            <p class="alert-text pe-2">
               <span style='font-feature-settings: "ss02";-moz-font-feature-settings: "ss02";'>
                <i class="icon fs-20 si-alert-circle text-danger" style='display: inline-block;'></i>
                   @if(request('showAny', false) || request('owner', false))
                       <span>
                           @if($emergencyTasksCount > 0)
                               <strong class="text-danger">{{ $emergencyTasksCount }} تسک اورژانسی</strong>
                           @endif
                           @if($emergencyTasksCount > 0 && $delayedTasksCount > 0)
                               و
                           @endif
                           @if($delayedTasksCount > 0)
                               <strong class="text-danger">{{ $delayedTasksCount }} تسک عقب افتاده</strong>
                           @endif
                            است.
                       </span>
                   @else
                       <span>
                           <span>{{ auth()->user()->first_name }} عزیز، </span>
                        شما
                           @if($emergencyTasksCount > 0)
                               <strong class="text-danger">{{ $emergencyTasksCount }} تسک اورژانسی</strong>
                           @endif
                           @if($emergencyTasksCount > 0 && $delayedTasksCount > 0)
                               و
                           @endif
                           @if($delayedTasksCount > 0)
                               <strong class="text-danger">{{ $delayedTasksCount }} تسک عقب افتاده</strong>
                           @endif
                           دارید، لطفا آنها را با اولویت پیگیری کنید.
                        </span>
                   @endif
               </span>
            </p>
        </div>
    </button>
@endif
