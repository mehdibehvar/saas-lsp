<section class="transparent">
    <div class="row align-items-stretch">
        @foreach($courses as $course)
            <div class="col-xxl-4 col-sm-6">
                <section class="h-100 gap-0">
                    <div class="header p-0 card-info border-0 position-relative">
                        <div class="item">
                            <div class="text">
                                <span class="title">{{ $course->name_fa }}</span>
                            </div>
                        </div>
                    </div>
                    <div class="content padding-x">
                        <div class="row justify-content-between align-items-center">
                            <div class="col-6">
                                <a href="{{ route('hlms.toShow', $course->slug) }}" class="btn-primary sm w-100">ادامه
                                    دوره</a>
                            </div>
                            @php($lesson = $course->firstLesson())
                            @if($lesson)
                                <div class="col-6">
                                    <a href="{{ route('hlms.show', ['course' => $course->slug, 'lesson' => $lesson->id]) }}"
                                       class="btn sm w-100">سرفصل‌ها</a>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="padding-x padding-bottom">
                        <section class="bg-secondary-85 no-header">
                            <div class="content padding-x bg-secondary-85">
                                <span class="title text-white padding-bottom">میزان پیشرفت من</span>
                                <div class="progress lg">
                                    @php($userProgress = $course->userProgress($user->id))
                                    <span class="fa-number" style="width: {{ $userProgress }}%">{{ $userProgress }}٪</span>
                                </div>
                            </div>
                            <div class="content padding-x pt-0 bg-secondary-85">
                                <span class="title text-white padding-bottom">میانگین پیشرفت دانش‌پذیران</span>
                                <div class="progress lg">
                                    @php($averageSubscriptionProgress = $course->averageSubscriptionProgress($user->id))
                                    <span style="width: {{ $averageSubscriptionProgress }}%" class="bg-success fa-number">{{ $averageSubscriptionProgress }}٪</span>
                                </div>
                            </div>
                        </section>
                    </div>
                </section>
            </div>
        @endforeach
    </div>
</section>
