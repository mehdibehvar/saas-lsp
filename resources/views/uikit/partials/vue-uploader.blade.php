<div class="row">
    <div class="col-12">
        <section>
            <div class="header p-0 card-info sticky-header">
                <div class="item w-100">
                    <div class="text">
                        <span class="title justify-content-end">vue uploader component</span>
                    </div>
                </div>
            </div>
            <div class="p-3">
            <h4 class="d-flex justify-content-end ps-3 mb-2 text-right">
                    <span class="order-2">vue simple uploader by target element through custom event</span>
                    <span class="text-danger">(this is when we want to have all the detail of the uploaded file but we want to use these info outside of the uploader component)</span>
                </h4>
                <div class="row fn-listener-target-element-sample">
                    <div class="col-4">
                        <v-uploader :simple-uploader="true" listener-target-element=".fn-listener-target-element-sample" entity-type="cms_hooks" entity-id="3"
                        uploader-text="آپلودر برای استفاده دیتا در خارج از کامپوننت آپلودر" thumb-class="full-width" key-name="documents">
                    </v-uploader>
                    <p>this image is used(set in the DOM as src) outside of the v-uploader component</p>
                    <p> <code>path: resources/assets/js/pages/uikit.js </code> </p>
                    <div style="padding-bottom:55.25%;"
                        class="w-100 position-relative mt-2 h-0 border-radius-base-sm  border-input overflow-hidden gray xl d-flex justify-content-center">
                        <img style="object-fit: cover;"
                        class="position-absolute inset-0 w-100 h-100"
                        src="{{ Vite::asset('resources/assets/img/demo/course/2.png') }}"
                        alt="1">
                    </div>
                    </div>
                    
                    <div class="col-4 inject-sample">
                          

                    </div>
                </div>
                <!-- new -->
                <h4 class="d-flex justify-content-end ps-3 mb-2 text-right">
                    <span class="order-2">vue simple uploader by image target element</span>
                    <span class="text-danger">(this is only for changing the image src - when we want to use the response out of the uploader component)</span>
                </h4>
                <div class="row">
                    <div class="col-4">
                        <v-uploader :simple-uploader="true" image-target-element=".uploder-target1" entity-type="cms_hooks" entity-id="3"
                            uploader-text="1آپلود لوگو" thumb-class="full-width" key-name="documents">
                        </v-uploader>
                        <div style="padding-bottom:55.25%;"
                            class="w-100 position-relative h-0 border-radius-base-sm  border-input overflow-hidden gray xl d-flex justify-content-center">
                            <img style="object-fit: cover;"
                                class="position-absolute inset-0 w-100 h-100 uploder-target1"
                                src="{{ Vite::asset('resources/assets/img/demo/course/3.png') }}"
                                alt="1">
                        </div>
                    </div>
                    <div class="col-4">
                        <v-uploader :simple-uploader="true" image-target-element=".uploder-target2" entity-type="cms_hooks" entity-id="3"
                            uploader-text="2آپلود لوگو" thumb-class="full-width" key-name="documents">
                        </v-uploader>
                        <div style="padding-bottom:55.25%;"
                            class="w-100 position-relative h-0 border-radius-base-sm  border-input overflow-hidden gray d-flex justify-content-center">
                            <img style="object-fit: cover;"
                                class="position-absolute inset-0 w-100 h-100 uploder-target2"
                                src=""
                                alt="2">
                        </div>

                    </div>
                    <div class="col-4">
                        <v-uploader :simple-uploader="true" image-target-element=".uploder-target5" entity-type="cms_hooks" entity-id="3"
                            uploader-text="3آپلود لوگو" thumb-class="full-width" key-name="documents">
                        </v-uploader>
                        <div style="padding-bottom:55.25%; background-image: url('https://slidemodel.com/wp-content/uploads/FF0417-01-free-certificate-template-16x9-1.jpg');"
                            class="w-100 uploder-target5 position-relative h-0 border-radius-base-sm  border-input overflow-hidden gray d-flex justify-content-center">
                     
                        </div>

                    </div>
                </div>
                <v-uploader clear-media="1" entity-type="cms_posts" entity-id="1531">
                </v-uploader>
                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-right">vue simple uploader component without
                    title</h4>
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4">
                        <v-uploader :simple-uploader="true" entity-type="cms_hooks" entity-id="13"
                            uploader-text="آپلود لوگو" thumb-class="full-width" key-name="documents">
                        </v-uploader>
                    </div>
                </div>
                <details>
                    <summary>View Code</summary>
                    <pre>
                        &lt;v-uploader
                            :simple-uploader="true"
                            :has-drop-zone="false"
                            entity-type="cms_hooks"
                            entity-id="13"
                            uploader-text="آپلود لوگو"
                            thumb-class="full-width"
                            collection-name="documents"&gt;
                        &lt;/v-uploader&gt;
                    </pre>
                </details>
                <hr>
                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-right">store-fake vue simple uploader
                    component</h4>
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4 d-flex mb-3 mb-sm-0">
                        @php
                        $unique_id = create_unique_id();
                        @endphp
                        <v-uploader :simple-uploader="true" unique-id="{{ $unique_id }}" collection-name="support"
                            uploader-text="آپلود فایل">
                        </v-uploader>
                        <input type="hidden" name="unique_id" value="{{ $unique_id }}">
                        <label class="t-subtitle me-3">حداکثر ۲ مگابایت</label>
                    </div>
                </div>
                <details class="mt-2">
                    <summary>View Code</summary>
                    <pre>
                        &lt;v-uploader
                            :simple-uploader="true"
                            :has-drop-zone="false"
                            entity-type="cms_hooks"
                            entity-id="13"
                            uploader-text="آپلود لوگو"
                            thumb-class="full-width"
                            collection-name="documents"&gt;
                        &lt;/v-uploader&gt;
                    </pre>
                </details>
                <hr>

                <h4 class="d-flex justify-content-end ps-3 text-right">vue simple uploader component column
                    direction</h4>
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4">
                        <v-uploader :column-uploader="true" uploader-text="تصویر بنر" entity-id=""
                            entity-type=""></v-uploader>
                    </div>
                </div>
                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-right">vue uploader component with
                    drop zone</h4>
                <v-uploader attachment-name="inputName" collection-name="gallery" :has-upload-btn="true"
                    :has-drop-zone="true" clear-media="0" entity-type="cms_posts" entity-id="1531">
                </v-uploader>

                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-right">vue simple uploader component with
                    list row</h4>
                <v-uploader :has-gallerylistrow="true" clear-media="0" :has-drop-zone="false" entity-type="cms_posts"
                    entity-id="1531">
                </v-uploader>
                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-right">vue simple uploader component with
                    list row and status switcher</h4>
                <v-uploader collection-name="media" :has-gallerylistrow="true" row-status-text="نمایش در مقاله"
                    clear-media="0" :has-drop-zone="false" entity-type="cms_posts" entity-id="1531">
                </v-uploader>
            </div>
        </section>
    </div>
</div>