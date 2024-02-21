<div class="footer collapse-contact-info">
    <section data-jsc="tabs" class="bordered">
        <nav class="header p-0 card-info sticky-header">
        </nav>
        <div class="content padding tab-content  active">
            @foreach($brand->contactInfos as $info)
                <div class="col-12 col-md-4 col-xl-3">
                    <label class="lg icon-light">
                        <i class="icon {{ $info->type->icon() }}"> </i>
                        <span>{{ $info->title }}</span>
                        <span>{{ $info->description }}</span>
                        <span>{{ $info->value }}</span>
                        <span>{{ $info->type->link($info->value) }}</span>
                    </label>
                </div>
            @endforeach
        </div>
    </section>
</div>
