<section>
    <div class="header p-0 card-info sticky-header">
        <div class="item w-100">
            <div class="text">
                <span class="title justify-content-end">Select2</span>
            </div>
        </div>
    </div>
    <div class="content">
        <div class="row padding">
            <div class="col-lg-9">
                <label class="fw-600">استفاده از <span class="text-primary">select2</span></label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2">
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12">
                <div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;">
    <pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
            style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span
            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span><span
            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
            style="background-color: #fff0f0">&quot;1&quot;</span><span
            style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-9">
                <label class="fw-600">استفاده از <span class="text-primary">select2</span> سایز <span
                        class="text-primary">sm</span></label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2-sm">
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                        style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
                            style="color: #0000CC">name=</span><span
                            style="background-color: #fff0f0">&quot;&quot;</span> <span
                            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2-sm&quot;</span><span
                            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                            style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
        </div>
        <div class="row padding">
            <div class="col-lg-9">
                <label class="fw-600">استفاده از <span class="text-primary">select2</span> عرض <span
                        class="text-primary">md</span> - برابر <span class="text-primary">25vw</span></label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2" data-dropdown-css-class="md">
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <span class="col-12">
<!-- HTML generated using hilite.me --><div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                        style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
                            style="color: #0000CC">name=</span><span
                            style="background-color: #fff0f0">&quot;&quot;</span> <span
                            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span> <span
                            style="color: #0000CC">data-dropdown-css-class=</span><span
                            style="background-color: #fff0f0">&quot;md&quot;</span><span
                            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                            style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
        </div>
        <div class="row padding">
            <div class="col-lg-9">
                <label class="fw-600">استفاده از <span class="text-primary">select2</span> عرض <span
                        class="text-primary">lg</span> - برابر <span class="text-primary">50vw</span></label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2" data-dropdown-css-class="lg">
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                        style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
                            style="color: #0000CC">name=</span><span
                            style="background-color: #fff0f0">&quot;&quot;</span> <span
                            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span> <span
                            style="color: #0000CC">data-dropdown-css-class=</span><span
                            style="background-color: #fff0f0">&quot;lg&quot;</span><span
                            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                            style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
        </div>
        <div class="row padding">
            <div class="col-lg-9 d-flex flex-column">
                <label class="fw-600"><span class="text-primary">placeholder</span> با استفاده از <span
                        class="text-primary">data attribute</span></label>
                <span
                    class="text-danger mt-2">برای استفاده از این خصوصیت حتما یک مقدار آپشن بدون value را قرار دهید</span>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2" data-placeholder="کاربر را انتخاب کن...">
                    <option></option>
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12">
                <!-- HTML generated using hilite.me -->
                <div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                        style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
                            style="color: #0000CC">name=</span><span
                            style="background-color: #fff0f0">&quot;&quot;</span> <span
                            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span> <span
                            style="color: #0000CC">data-placeholder=</span><span style="background-color: #fff0f0">&quot;کاربر را انتخاب کن...&quot;</span><span
                            style="color: #007700">&gt;</span>
    <span style="color: #007700">&lt;option&gt;&lt;/option&gt;</span>
    <span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                            style="background-color: #fff0f0">&quot;1&quot;</span><span
                            style="color: #007700">&gt;</span>other data<span
                            style="color: #007700">&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre>
                </div>

            </div>
        </div>
        <div class="row padding">
            <div class="col-lg-8">
                <label class="fw-600">استفاده از <span class="text-primary">select2</span> در <span
                        class="text-primary">input-group</span></label>
            </div>
            <div class="col-lg-4">
                <div class="input-group">
                    <label>کاربر</label>
                    <select name="" class="select2">
                        @for($i=0;$i<=10;$i++)
                            <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                        @endfor
                    </select>
                </div>
            </div>
            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                        style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
                            style="color: #0000CC">name=</span><span
                            style="background-color: #fff0f0">&quot;&quot;</span> <span
                            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span><span
                            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                            style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
        </div>
        <div class="row padding">
            <div class="col-lg-9">
                <label class="fw-600"><span class="text-primary">غیرفعال</span> کردن select: <span
                        class="ltr text-primary">disabled</span></label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2" disabled>
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <span class="col-12">
                                <!-- HTML generated using hilite.me --><div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                        style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
                            style="color: #0000CC">name=</span><span
                            style="background-color: #fff0f0">&quot;&quot;</span> <span
                            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span> <span
                            style="color: #0000CC">disabled</span><span style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                            style="background-color: #fff0f0">&quot;1&quot;</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                            </span>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600"><span class="text-primary">غیرفعال</span> کردن برخی از option های درون select:
                    <span class="ltr text-primary">disabled</span></label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2">
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}" {{ $i % 2 == 0 ? 'disabled' : '' }}>{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12">
                <!-- HTML generated using hilite.me -->
                <div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                        style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
                            style="color: #0000CC">name=</span><span
                            style="background-color: #fff0f0">&quot;&quot;</span> <span
                            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2&quot;</span><span
                            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                            style="background-color: #fff0f0">&quot;1&quot;</span> <span
                            style="color: #0000CC">disabled</span><span
                            style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre>
                </div>

            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">انتخاب چندگزینه‌ای: <span class="text-primary">multiple</span></label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2" multiple>
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div
                                        style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                                            style="margin: 0; line-height: 125%"><span
                                                style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span
                                                style="background-color: #fff0f0">&quot;&quot;</span> <span
                                                style="color: #0000CC">class=</span><span
                                                style="background-color: #fff0f0">&quot;select2&quot;</span> <span
                                                style="color: #0000CC">multiple</span><span
                                                style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                                                style="background-color: #fff0f0">&quot;1&quot;</span><span
                                                style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                                </span>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">تگ + <span class="text-primary">افزودن دیتای جدید</span> بصورت تایپ کردن</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2-tags" multiple>
                    @for($i=0;$i<=10;$i++)
                        <option value="{{ $i }}">{{ FAKER('full_name') }}</option>
                    @endfor
                </select>
            </div>
            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div
                                        style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                                            style="margin: 0; line-height: 125%"><span
                                                style="color: #007700">&lt;select</span> <span style="color: #0000CC">name=</span><span
                                                style="background-color: #fff0f0">&quot;&quot;</span> <span
                                                style="color: #0000CC">class=</span><span
                                                style="background-color: #fff0f0">&quot;select2-tags&quot;</span> <span
                                                style="color: #0000CC">multiple</span><span
                                                style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;option</span> <span style="color: #0000CC">value=</span><span
                                                style="background-color: #fff0f0">&quot;1&quot;</span> <span
                                                style="color: #0000CC">disabled</span><span style="color: #007700">&gt;&lt;/option&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre></div>

                                </span>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">لود دیتا از آرایه</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2 js-example-data-array">

                </select>
            </div>
            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div
                                        style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                                            style="margin: 0; line-height: 125%"><span
                                                style="color: #008800; font-weight: bold">var</span> data <span
                                                style="color: #333333">=</span> [
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">0</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;میلاد بسحاق&#39;</span>
    },
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;لقمان آوند&#39;</span>
    },
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">2</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;محمد گازری&#39;</span>,
        <span style="background-color: #fff0f0">&quot;disabled&quot;</span><span style="color: #333333">:</span> <span
                                                style="color: #008800; font-weight: bold">true</span>
    },
    {
        id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">3</span>,
        text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;امیر صالحی&#39;</span>
    }
];
$(<span style="background-color: #fff0f0">&quot;.js-example-data-array&quot;</span>).select2({
    data<span style="color: #333333">:</span> data
});
</pre></div>

                                </span>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">لود دیتا بصورت Ajax</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2-standard" data-ajax_url="{{ route('hr.position.getForSelect') }}"
                        data-placeholder="دسترسی های مجاز"></select>
            </div>
            <div class="col-12">
                <div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;">
    <pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
            style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span
            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2-standard&quot;</span> <span
            style="color: #0000CC">data-ajax_url=</span><span style="background-color: #fff0f0">&quot;your-url-responder&quot;</span> <span
            style="color: #0000CC">data-placeholder=</span><span style="background-color: #fff0f0">&quot;Your placeholder&quot;</span><span
            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">قالب اختصاصی ساده</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2_template"></select>
            </div>
            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div
                                        style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                                            style="margin: 0; line-height: 125%"><span
                                                style="color: #008800; font-weight: bold">var</span> data_template <span
                                                style="color: #333333">=</span> [{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">0</span>,
    text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div&gt;میلاد بسحاق&lt;/div&gt;&#39;</span>,
    html<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div style=&quot;color:var(--primary)&quot;&gt;میلاد بسحاق&lt;/div&gt;&lt;div&gt;طراح رابط کاربری در مجموعه سون‌لرن&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;میلاد بسحاق&#39;</span>
}, {
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
    text<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div&gt;لقمان آوند&lt;/div&gt;&#39;</span>,
    html<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div style=&quot;color:var(--primary)&quot;&gt;لقمان آوند&lt;/div&gt;&lt;div&gt;&lt;small&gt;مدیرعامل مجموعه سون‌لرن&lt;/small&gt;&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;لقمان آوند&#39;</span>
}];

$(<span style="background-color: #fff0f0">&quot;.select2_template&quot;</span>).select2({
    data<span style="color: #333333">:</span> data_template,
    escapeMarkup<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(markup) {
        <span style="color: #008800; font-weight: bold">return</span> markup;
    },
    templateResult<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.html;
    },
    templateSelection<span style="color: #333333">:</span> <span
                                                style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.text;
    }
})
</pre></div>

                                </span>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">قالب اختصاصی برای رنگ‌ها</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2_template_color"></select>
            </div>
            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div
                                        style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                                            style="margin: 0; line-height: 125%"><span
                                                style="color: #008800; font-weight: bold">var</span> data_template_color <span
                                                style="color: #333333">=</span> [{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #2679d5&quot;&gt;&lt;/small&gt; آبی&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #2679d5&quot;&gt;&lt;/small&gt; آبی&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;آبی&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">2</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #ff5971&quot;&gt;&lt;/small&gt; قرمز&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #ff5971&quot;&gt;&lt;/small&gt; قرمز&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;قرمز&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">3</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #05e293&quot;&gt;&lt;/small&gt; سبز&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #05e293&quot;&gt;&lt;/small&gt; سبز&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;سبز&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">4</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #d9b42d&quot;&gt;&lt;/small&gt; زرد&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #d9b42d&quot;&gt;&lt;/small&gt; زرد&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;زرد&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">5</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #a492e0&quot;&gt;&lt;/small&gt; بنفش&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;small class=&quot;color&quot; style=&quot;background: #a492e0&quot;&gt;&lt;/small&gt; بنفش&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;بنفش&#39;</span>
},
];
$(<span style="background-color: #fff0f0">&quot;.select2_template_color&quot;</span>).select2({
    data<span style="color: #333333">:</span> data_template_color,
    escapeMarkup<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(markup) {
        <span style="color: #008800; font-weight: bold">return</span> markup;
    },
    templateResult<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.result;
    },
    templateSelection<span style="color: #333333">:</span> <span
                                                style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.selection;
    }
})
</pre></div>

                                </span>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">قالب اختصاصی برای آیکون‌ها</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2_template_icon"></select>
            </div>
            <div class="col-12">
                                <span>
                                    <!-- HTML generated using hilite.me --><div
                                        style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;"><pre
                                            style="margin: 0; line-height: 125%"><span
                                                style="color: #008800; font-weight: bold">var</span> data_template_icon <span
                                                style="color: #333333">=</span> [{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">1</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-play-circle&quot;&gt;&lt;/i&gt; si-play-circle&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-play-circle&quot;&gt;&lt;/i&gt; si-play-circle&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;si-play-circle&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">2</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-box&quot;&gt;&lt;/i&gt; si-box&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-box&quot;&gt;&lt;/i&gt; si-box&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;si-box&#39;</span>
},{
    id<span style="color: #333333">:</span> <span style="color: #0000DD; font-weight: bold">3</span>,
    selection<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-user&quot;&gt;&lt;/i&gt; si-user&lt;/div&gt;&#39;</span>,
    result<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;&lt;div class=&quot;select2-custom-option&quot;&gt;&lt;i class=&quot;icon si-user&quot;&gt;&lt;/i&gt; si-user&lt;/div&gt;&#39;</span>,
    title<span style="color: #333333">:</span> <span style="background-color: #fff0f0">&#39;si-user&#39;</span>
},
];
$(<span style="background-color: #fff0f0">&quot;.select2_template_icon&quot;</span>).select2({
    data<span style="color: #333333">:</span> data_template_icon,
    escapeMarkup<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(markup) {
        <span style="color: #008800; font-weight: bold">return</span> markup;
    },
    templateResult<span style="color: #333333">:</span> <span style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.result;
    },
    templateSelection<span style="color: #333333">:</span> <span
                                                style="color: #008800; font-weight: bold">function</span>(data) {
        <span style="color: #008800; font-weight: bold">return</span> data.selection;
    }
})
</pre></div>

                                </span>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">قالب اختصاصی برای کاربر + آواتار با استفاده از blade</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2-template" data-template="simple-users" data-placeholder="انتخاب کاربر"
                        data-ajax_url="{{ route('api.users.list') }}"></select>
            </div>
            <div class="col-12">
                <div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;">
    <pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
            style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span
            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2-template&quot;</span>
        <span style="color: #0000CC">data-template=</span><span style="background-color: #fff0f0">&quot;simple-users&quot;</span> <span
            style="color: #0000CC">data-ajax_url=</span><span style="background-color: #fff0f0">&quot;your-url-responder&quot;</span> <span
            style="color: #0000CC">data-placeholder=</span><span style="background-color: #fff0f0">&quot;Your placeholder&quot;</span><span
            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre>
                </div>
            </div>
        </div>
        <div class="row padding">
            <div class="col-9">
                <label class="fw-600">قالب اختصاصی برای کاربر + آواتار با استفاده از blade</label>
            </div>
            <div class="col-lg-3">
                <select name="" class="select2-template" data-template="users" data-placeholder="انتخاب کاربر"
                        data-ajax_url="{{ route('api.users.list') }}"></select>
            </div>
            <div class="col-12">
                <div
                    style="background: #ffffff; overflow:auto;width:auto;border:solid gray;border-width:.1em .1em .1em .8em;padding:.2em .6em;">
    <pre style="margin: 0; line-height: 125%"><span style="color: #007700">&lt;select</span> <span
            style="color: #0000CC">name=</span><span style="background-color: #fff0f0">&quot;&quot;</span> <span
            style="color: #0000CC">class=</span><span style="background-color: #fff0f0">&quot;select2-template&quot;</span>
        <span style="color: #0000CC">data-template=</span><span style="background-color: #fff0f0">&quot;users&quot;</span> <span
            style="color: #0000CC">data-ajax_url=</span><span style="background-color: #fff0f0">&quot;your-url-responder&quot;</span> <span
            style="color: #0000CC">data-placeholder=</span><span style="background-color: #fff0f0">&quot;Your placeholder&quot;</span><span
            style="color: #007700">&gt;</span>
<span style="color: #007700">&lt;/select&gt;</span>
</pre>
                </div>
            </div>
        </div>
    </div>
</section>
