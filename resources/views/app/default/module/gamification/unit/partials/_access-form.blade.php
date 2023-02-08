<div class="tab-content">
    <div class="row padding-x pt-lg-5 justify-content-center">
        <div class="col-xl-9">
            <div class="row mt-2 mb-3 align-items-center">
                <div class="col-12 mt-2 mb-4">
                    <div class="row">
                        <p>در دسترس چه کاربرانی باشد؟</p>
                        <div class="col-12 col-lg-4">
                            <div class="card-checked">
                                <p class="text">دانشجویان</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->access_for['roles']) && in_array('user', $gamificationUnit->access_for['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="access_for[roles][]" value="user">
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="card-checked">
                                <p class="text">مدرسین</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->access_for['roles']) && in_array('teacher', $gamificationUnit->access_for['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="access_for[roles][]" value="teacher">
                            </div>
                        </div>
                        <div class="col-12 col-lg-4">
                            <div class="card-checked">
                                <p class="text">مشاورین</p>
                                <input class="hide"
                                       {{ isset($gamificationUnit->access_for['roles']) && in_array('mentor', $gamificationUnit->access_for['roles']) ? 'checked' : '' }}
                                       type="checkbox" name="access_for[roles][]" value="mentor">
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-4">
                    <button type="submit" class="btn-primary w-100">ذخیره</button>
                </div>
            </div>
        </div>
    </div>
</div>
