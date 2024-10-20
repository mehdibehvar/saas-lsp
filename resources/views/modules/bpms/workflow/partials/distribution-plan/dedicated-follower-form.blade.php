<h4>پیگیری کنندگان اختصاصی</h4>
<p>اگر قرار است تسک های این محصول فقط به افراد خاص داده شوند لطفا از اینجا تنظیم شود</p>
<p class="d-flex align-items-center gap-2">
    <i class="si-alert-triangle text-danger fs-22"></i>
    <span>توجه داشته باشید که در صورت تعریف پیگیری کننده اختصاصی برای دوره، تمامی تسک های آن دوره (پین نشده‌ها) بین پیگیری کننده های اختصاصی آن دروه توزیع میگردند.</span>
</p>

<div class="col-12">
    <div id="dedicated-follower-items">
        @if($dedicatedOwners->count() > 0)
            @php($i=0)
            @foreach($dedicatedOwners as $entity_type => $grouped)
                @foreach($grouped as $dedicatedOwner)
                    <div class="dedicated-follower-item mt-2">
                        <div class="input-group">
                            <select name="dedicated_owner_candidates[{{ $i }}][entity]"
                                    data-placeholder="انتخاب محصول" class="related_to select2-standard"
                                    data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                                <option value="{{ $dedicatedOwner['entity_type'] }},{{ $dedicatedOwner['entity_id'] }}"
                                        selected>{{ $dedicatedOwner['entity_title'] }}</option>
                            </select>
                            <select name="dedicated_owner_candidates[{{ $i }}][owners][]" multiple class="select2-standard"
                                    data-placeholder="پیگیری کننده ها"
                                    data-ajax_url="{{ safe_route('hr.employees.getForSelect', ['key' => 'user_id']) }}">
                                @foreach($dedicatedOwner['owners'] as $owner)
                                    <option value="{{ $owner['id'] }}" selected>{{ $owner['name'] }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    @php(++$i)
                @endforeach
            @endforeach
        @else
            <div class="dedicated-follower-item mt-2">
                <div class="input-group">
                    <select name="dedicated_owner_candidates[0][entity]" class="related_to select2-standard"
                            data-placeholder="انتخاب محصول"
                            data-ajax_url="{{ safe_route('getAvailableForPurchase') }}">
                    </select>
                    <select name="dedicated_owner_candidates[0][owners][]" multiple class="select2-standard"
                            data-placeholder="پیگیری کننده ها"
                            data-ajax_url="{{ safe_route('hr.employees.getForSelect', ['key' => 'user_id']) }}">
                        <option value="">پیگیری کننده</option>
                    </select>
                </div>
            </div>
        @endif
    </div>
    <button type="button" id="add-item"
            class="mt-3 sm btn-secondary" style="opacity: 0.75">
        <i class="si-plus-r"></i>
        <span>افزودن</span>
    </button>
</div>

