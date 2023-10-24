<form class="content row ltr" enctype="multipart/form-data" method="post"
      data-after-success="refresh" data-jsc="ajax-form"
      action="{{ isset($shortLink) ? route('core.shortlink.update', $shortLink->id) : route('core.shortlink.store') }}">
    @csrf

    <input type="hidden" name="backurl" value="{{ route('core.shortlink.list') }}">

    <div class="col-12">
        <div class="row">
            <div class="col-4">
                <select name="domain_id" class="ltr" data-placeholder="Domain" {{ isset($shortLink) ? 'disabled' : '' }}>
                    @isset($shortLink)
                        <option selected value="{{ $shortLink->domain_id }}">{{ getUrlHost($shortLink->short_url) }}</option>
                    @elseif(!is_null($defaultDomain))
                        <option selected value="{{ $defaultDomain->id }}">{{ $defaultDomain->name }}</option>
                    @endisset
                </select>
            </div>
            <div class="col-8">
                <input type="text" placeholder="SLUG" name="slug" value="{{ $shortLink->slug ?? '' }}">
            </div>
        </div>
    </div>

    <div class="col-12">
        <div class="row">
            <div class="col-10">
                <input type="text" name="url" placeholder="URL" value="{{ $shortLink->url ?? '' }}">
            </div>
            <div class="col-2">
                <button type="submit" class="btn btn-primary w-100">Create</button>
            </div>
        </div>
    </div>

</form>
