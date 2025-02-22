<div class="modal stable lg" id="modal-embed" data-domain="{{ setting('_env_client_url') }}">
    <div class="card">
        <div class="header">
            <i class="icon si-code-r"></i>
            <span>خروجی امبد</span>
            <i class="close si-cross-r"></i>
        </div>
        <div class="content ltr">
            <div class="col-12">
                <div class="row">
                    <div class="col-7">
                        <div class="input-group">
                            <label>
                                <i class="icon si-copy-r"></i>
                                Link
                            </label>
                            <input type="text" id="link-input">
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="h-100" id="link-preview"></div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row">
                    <div class="col-7">
                        <div class="input-group">
                            <label>
                                <i class="icon si-copy-r"></i>
                                Iframe
                            </label>
                            <textarea type="text" id="iframe-input" rows="6"></textarea>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="h-100" id="iframe-preview"></div>
                    </div>
                </div>
            </div>

            <div class="col-12">
                <div class="row">
                    <div class="col-7">
                        <div class="input-group">
                            <label>
                                <i class="icon si-copy-r"></i>
                                Form
                            </label>
                            <textarea type="text" id="form-input" rows="10"></textarea>
                        </div>
                    </div>
                    <div class="col-5">
                        <div class="h-100" id="form-preview"></div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

