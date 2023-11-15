<textarea class="b-0" name="answers[{{ $question->id }}]" rows="2" {{ isset($isUserParticipated) && $isUserParticipated ? 'disabled' : '' }}
          placeholder="پاسخ خود را اینجا بنویسید...">{!! isset($userAnswer) && $userAnswer->answer ? $userAnswer->answer : '' !!}</textarea>

@if(isset($isUserParticipated) && $isUserParticipated && $question->do_shared)
    <div class="mt-3">
        <div class="card">
            <div class="header bg-secondary-85 text-white">
                <div class="row w-100">
                    <div class="col-xl-5 col-6 d-flex align-items-center">
                        <div class="input-group b-0 sm">
                            <input type="text" placeholder="جستجو...">
                            <button class="si-search-r"></button>
                        </div>
                    </div>
                    <div class="col-xl-7 col-6 d-flex align-items-center me-auto ltr">
                        <label>
                            <i class="si-star"></i>
                            <input type="checkbox" class="switch b-0">
                        </label>
                        <label class="ms-xl-4 ms-3 ps-xl-2">
                            <i class="si-comment-2"></i>
                            <input type="checkbox" class="switch b-0">
                        </label>
                    </div>
                </div>
            </div>
            <div class="content">
                <div class="card-grid-info-container">
                    <div class="card-grid-info">
                        @foreach($question->answers as $answer)
                            <div data-content="{{ $answer->answer }}" data-star="{{ PERSIAN_NUMBER(rand(1,30)) }}"
                                 data-comment="{{ PERSIAN_NUMBER(rand(1,30)) }}">
                                <img src="{{ Vite::asset('resources/assets/img/demo/avatar').'/'.rand(1,22).'.png' }}"
                                     alt="{{ $answer->user->display_name }}" class="avatar">
                                <div class="info">
                                    <span class="subtitle">
                                        <i class="si-star"></i>
                                        {{ PERSIAN_NUMBER(rand(1,30)) }}
                                    </span>
                                    <span class="subtitle">
                                        <i class="si-comment-2"></i>
                                        {{ PERSIAN_NUMBER(rand(1,30)) }}
                                    </span>
                                </div>
                                <span class="title">{{ $answer->user->display_name }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>
    @push('scripts')
        <script type="module">
            $(document).ready(function () {
                let grid_items_gap = 16;
                let grid_item_min_width = 160;
                let grid_items = document.querySelector('.card-grid-info');
                let grid_items_class = $('.card-grid-info');

                check_grid_items()

                window.addEventListener('resize', function (event) {
                    check_grid_items()
                });
                document.addEventListener('click', function (event) {
                    setTimeout(function () {
                        if (!(event.target.classList.contains('card-grid-info') || $(event.target).parents(".card-grid-info").length)) {
                            check_grid_items()
                        }
                    }, 1000);
                });

                function check_grid_items() {
                    $(grid_items_class).find(".content").remove()
                    let width = grid_items.offsetWidth;
                    let number = Math.floor((width + grid_items_gap) / (grid_item_min_width + grid_items_gap));
                    grid_items_class.attr('data-row-items', number);
                    let counter = 1;
                    let row = 1;
                    $(grid_items.children).each(function () {
                        $(this).removeAttr('class');
                        $(this).attr('data-row', row);
                        $(this).attr('data-item', counter);
                        if (counter === number) {
                            counter = 1;
                            row = row + 1;
                        } else {
                            counter++;
                        }
                    });
                }

                $(grid_items).on("click", "div", function (event) {
                    $(grid_items_class).find("*").removeClass('active').removeClass('last')
                    $(grid_items_class).find(".content").remove()
                    $(this).addClass('active')
                    let row_items = $(grid_items_class).find("[data-row='" + $(this).attr('data-row') + "']")
                    row_items.last().addClass('last')
                    let last_item = $(grid_items).find('.last')
                    let item_width = last_item.outerWidth(true)
                    let triangle = (item_width * ($(this).attr('data-item') - .5)) + (grid_items_gap * ($(this).attr('data-item') - 1)) - 10
                    $("<div class='content'>" +
                        "<span class='paragraph'>" +
                        $(this).attr('data-content') +
                        "</span>" +
                        "<span class='info'>" +
                        "<span class='subtitle'><i class='si-star'></i>" + $(this).attr('data-star') + "</span>" +
                        "<span class='subtitle'><i class='si-comment-2'></i>" + $(this).attr('data-comment') + "</span>" +
                        "</span>" +
                        "<span class='triangle' style='right:" + triangle + "px'></span>" +
                        "</div>").insertAfter($(last_item));
                });
            });
        </script>
    @endpush
@endif
