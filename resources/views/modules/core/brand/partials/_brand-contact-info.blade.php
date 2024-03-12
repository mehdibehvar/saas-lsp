<div class="footer collapse-contact-info">
    <section data-jsc="tabs" class="bordered">
        <nav class="header p-0 card-info sticky-header">
        </nav>
        <div class="content padding tab-content  active">

            @foreach($brand->contactInfos as $info)
                <div class="list-row sm grid">
                    <div class="content">
                        <div class="scrollable">
                            <i class="icon {{ $info->type->icon() ? $info->type->icon() :'si-info-r' }}  sm ms-1 text-primary"></i>
                            <div class="list-col">
                                <span class="title md">{{ $info->title }}</span>
                            </div>
                        </div>
                        <div class="separator"></div>
                        <div class="list-col">
                            <span class="subtitle truncate">{{ $info->description }}</span>
                        </div>
                        <div class="separator"></div>
                        <div class="list-col">
                            <span class="subtitle {{ $info->type->canBeCopied() ? 'copy-toast' : '' }}"
                                {{ $info->type->canBeCopied() ? "data-jsc=copy" : '' }}
                                {{ $info->type->canBeCopied() ? "data-value=". $info->value ."" : '' }}
                            >{{ $info->value }}</span>
                        </div>
                        <div class="list-col ltr md-fit">
                            <span class="badge-secondary-light w-fit">
                                <a class="text-primary" target="blank" href="{{ $info->type->link($info->value) }}">{{ $info->type->link($info->value)?  $info->type->link($info->value):'لینک ندارد'}}</a>
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </section>
</div>
