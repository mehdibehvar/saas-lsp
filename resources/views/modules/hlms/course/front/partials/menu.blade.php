<section class="min-h-fit no-header">
    <div class="header p-0 card-info">
        <a href="{{ safe_route('hlms.toShow', $course->slug) }}"
           class="item {{ request()->routeIs('hlms.show') || request()->routeIs('hlms.completed') ? 'active' : '' }}">
            <i class="icon si-play-circle"></i>
            <span class="title">مشاهده</span>
        </a>
        <a href="#" class="item">
            <i class="icon si-text-block-r text-secondary-50"></i>
            <span class="title">واژگان</span>
        </a>
        <a href="{{ safe_route('hlms.show.bookmarks', $course->slug) }}"
           class="item {{ request()->routeIs('hlms.show.bookmarks') ? 'active' : '' }}">
            <i class="icon si-bookmark-r text-secondary-50"></i>
            <span class="title">بوکمارک‌ها</span>
        </a>
        <a href="#" class="item">
            <i class="icon si-book-r text-secondary-50"></i>
            <span class="title">مقالات</span>
        </a>
        <a href="#" class="item">
            <i class="icon si-star-r text-secondary-50"></i>
            <span class="title">امتیازات</span>
        </a>
        <a href="#" class="item">
            <i class="icon si-comment-text-r text-secondary-50"></i>
            <span class="title">نظرات</span>
        </a>
    </div>
</section>
