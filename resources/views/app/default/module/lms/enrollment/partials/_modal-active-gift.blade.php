<div class="modal sm">
    <div class="card">
        <div class="header">
            <i class="icon si-user-plus"></i>
            فعالسازی دوره هدیه <span class="d-none d-sm-inline position-relative end-neg-8">برای دانشجویان قبلی</span>
            <i class="close si-cross-r"></i>
        </div>
        <div>
            <div class="input-group">
                <label>هدیه به</label>
                <select name="" id="">
                    <option value="">انتخاب کنید ...</option>
                    <option value="1"><?='دانشجویان دوره '.FAKER('course') ?></option>
                    <option value="1"><?='دانشجویان دوره '.FAKER('course') ?></option>
                    <option value="1"><?='دانشجویان دوره '.FAKER('course') ?></option>
                    <option value="1"><?='دانشجویان دوره '.FAKER('course') ?></option>
                    <option value="1"><?='دانشجویان دوره '.FAKER('course') ?></option>
                </select>
            </div>
            <div class="input-group">
                <label>دوره هدیه</label>
                <select name="" id="">
                    <option value="">انتخاب کنید ...</option>
                    <option value="1"><?=FAKER('course') ?></option>
                    <option value="1"><?=FAKER('course') ?></option>
                    <option value="1"><?=FAKER('course') ?></option>
                    <option value="1"><?=FAKER('course') ?></option>
                    <option value="1"><?=FAKER('course') ?></option>
                </select>
            </div>
            <label>
                <input type="checkbox" name="" value="">
                از اهدای این دوره به دانشجویان انتخابی مطمئن هستم.
            </label>
        </div>
        <div class="footer">
            <button class="btn-primary w-100">انجام</button>
        </div>
    </div>
</div>
