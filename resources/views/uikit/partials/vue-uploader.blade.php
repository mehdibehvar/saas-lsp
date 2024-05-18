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
                <v-uploader  :has-preview="true" clear-media="0"
                 :has-drop-zone="false" entity-type="cms_posts" entity-id="1531">
                </v-uploader>
                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-center text-right">vue simple uploader component without title</h4>
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4">
                        <v-uploader
                         :simple-uploader="true"
                         :has-drop-zone="false"
                          entity-type="cms_hooks"
                          entity-id="13"
                          uploader-text="آپلود لوگو"
                          thumb-class="full-width"
                          collection-name="documents">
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

                <h4 class="d-flex justify-content-end ps-3 text-center text-right">vue simple uploader component column direction</h4>
                <div class="row">
                    <div class="col-8"></div>
                    <div class="col-4">
                        <v-uploader :column-uploader="true"  uploader-text="تصویر بنر" entity-id="" entity-type=""></v-uploader>
                    </div>
                </div>
                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-center text-right">vue uploader component with
                    drop zone</h4>
                <v-uploader attachment-name="inputName" :has-drop-zone="true" clear-media="0" entity-type="cms_posts" entity-id="1531">
                </v-uploader>

                <hr>
                <h4 class="d-flex justify-content-end ps-3 text-center text-right">vue simple uploader component with list row</h4>
                <v-uploader  :has-gallerylistrow="true" clear-media="0"
                :has-drop-zone="false" entity-type="cms_posts" entity-id="1531">
               </v-uploader>
               <hr>
               <h4 class="d-flex justify-content-end ps-3 text-center text-right">vue simple uploader component with list row and status switcher</h4>
               <v-uploader collection-name="media" :has-gallerylistrow="true" row-status-text="نمایش در مقاله" clear-media="0"
               :has-drop-zone="false" entity-type="cms_posts" entity-id="1531">
              </v-uploader>
            </div>
        </section>
    </div>
</div>
