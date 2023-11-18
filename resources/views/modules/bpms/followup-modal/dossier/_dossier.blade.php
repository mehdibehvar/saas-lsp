<div class="tab-content followups {{ !isset($currentTab) || $currentTab == 'followups' ? 'active' : '' }}">
    <div class="card h-100 gap-0">
        <div class="header d-block py-3">
            <div class="row">
                <div class="col-xxl-9 col-xl-8 col-lg-7 col-md-8 d-flex align-items-center gap-2">
                    <img class="avatar lg ms-2" data-tooltip="{{ $task->owner->display_name ?? 'سیستم' }}"
                         style="border-radius: 7px;"
                         src="{{ $task->owner->avatar_url ?? asset('img/gravatar.jpeg') }}">
                    <span>{{ $task->getEntityTitle() }}</span>
                    <span class="text-secondary-30 d-none d-md-inline">/</span>
                    <span
                        class="badge-primary-light sm rounded">{{ $task->created_by ? 'ثبت دستی' : 'ثبت سیستمی' }}</span>
                </div>
                <div class="col-xxl-3 col-xl-4 col-lg-5 col-md-4 d-flex justify-content-end">
                    <label class="btn sm me-auto ms-2 btn-light-secondary">
                        <input type="checkbox" class="switch show-all-task"
                               onclick="toggleClass(this, '.other-task', 'd-none')">
                        نمایش همه
                    </label>
                    <button class="btn-primary sm"
                            onclick="toggleClass(this, '.user-file-form', 'd-none')">ثبت پیگیری
                    </button>
                </div>
            </div>
        </div>
        @relativeInclude('_followup-form')
        <div class="pt-4 gap-0">

            <div class="list-row-simple m-0 py-4 mb-4">
                @if(!is_null($task->description))
                    <p class="t-text text-secondary-70 d-block">
                        {!! str_replace(PHP_EOL, '<br />', $task->description) !!}
                    </p>
                @endif

                @if(!$workflow->variables->where('is_key', '=', true)->isEmpty())
                    @foreach($workflow->variables->where('is_key', '=', true) as $variable)
                        <p class="t-text text-secondary-70 d-flex gap-3">
                            <span style="font-weight: bold">{{ $variable->name_fa }}</span>
                            <span>{{ $task->getVariableValue($variable) }}</span>
                        </p>
                    @endforeach
                @endif

                @if($task->failureReason)
                    <p class="text-danger-50">دلیل شکست : {{ $task->failureReason->reason }}</p>
                @endif
            </div>

            @if($taskFollowups->count() > 0)
                @foreach($taskFollowups as $followup)
                    @if($followup instanceof \App\Modules\LMS\Enrollment\Entities\Enrollment)
                        @relativeInclude('_followup-enrollment-item', ['enrollment' => $followup])
                    @else
                        @relativeInclude('_followup-item')
                    @endif
                @endforeach
            @else
                <p>هنوز هیچ پیگیری برای این تسک ثبت نشده است.</p>
            @endif

            @foreach($otherFollowups as $followup)
                @if($followup instanceof \App\Modules\LMS\Enrollment\Entities\Enrollment)
                    @relativeInclude('_followup-enrollment-item', ['enrollment' => $followup, 'notRelatedToTheTask' => true])
                @else
                    @relativeInclude('_followup-item', ['notRelatedToTheTask' => true])
                @endif
            @endforeach
        </div>
    </div>
</div>
