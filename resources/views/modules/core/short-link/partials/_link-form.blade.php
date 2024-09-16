<form class="content row ltr" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($shortLink) ? safe_route('core.shortlink.update', $shortLink->id) : safe_route('core.shortlink.store') }}">
    @csrf

    @isset($shortLink)
        @method('PUT')
    @endisset
    <input type="hidden" name="backurl" value="{{ safe_route('core.shortlink.list', ['tab' => request()->get('tab', 'manually')]) }}">

    <div class="col-12">
        <div class="input-group">
            <label data-tooltip="لینک کوتاه ایجاد شده برای استفاده در کجاست؟">UTM Source</label>
            <div class="card-checked no-after" data-tooltip="No utm source">
                <i class="icon si-minus-circle-r"></i>
                <input class="hide" type="radio" {{ !isset($shortLink) || !$shortLink->source ? 'checked' : '' }}
                       name="source" value="">
            </div>
            @foreach($sources as $source)
                <div class="card-checked no-after" data-tooltip="{{ ucfirst($source->value) }}">
                    <i class="icon {{ $source->getIconClass() }}" style="{{ $source->getIconStyle() }}"></i>
                    <input class="hide" type="radio" name="source" value="{{ $source->value }}"
                        {{ isset($shortLink->source) && $shortLink->source == $source ? 'checked' : '' }}>
                </div>
            @endforeach
        </div>
    </div>

    <div class="col-12">
        <div class="row">
            <div class="col-sm-4">
                <div class="input-group">
                    @if($shortLink)
                        <select name="domain_id"
                                data-placeholder="Choose domain">
                                <option selected value="{{ $shortLink->domain_id }}">{{ getUrlHost($shortLink->short_url) }}</option>
                        </select>
                    @else
                        <select name="domain_id" class="select2-standard" data-dir="ltr"
                                data-ajax_url="{{ safe_route('core.shortlink.domains') }}"
                                data-placeholder="Choose domain">
                                @if(!is_null($defaultDomain))
                                    <option selected value="{{ $defaultDomain->id }}">{{ $defaultDomain->name }}</option>
                                @endif
                        </select>
                    @endif
                    <input type="text" placeholder="a7kh" style="max-width: 150px"
                           name="slug" value="{{ $shortLink->slug ?? '' }}">
                </div>
            </div>
            <div class="col-sm-8">
                <input type="text" name="url" placeholder="{{ client_url('your/long/url/here') }}"
                       value="{{ $shortLink->url ?? '' }}">
            </div>
            <div class="col-4 col-sm-2">
                <input type="text" name="budget" placeholder="     بودجه به تومان" value="{{ $shortLink->budget ?? '' }}">
            </div>
            <div class="col-8">
                <input type="text" class="rtl" name="title" placeholder="این لینک برای چی ساخته شده؟" value="{{ $shortLink->title ?? '' }}">
            </div>
            <div class="col-sm-2">
                <button type="submit" class="btn btn-primary w-100">{{ $btnName }}</button>
            </div>
        </div>
    </div>

</form>
