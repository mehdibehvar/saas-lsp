<script type="module">
$(document).ready(function(){
    $('.ql-embed').html('شورتکد');
    $('.ql-embed').click(function(){
        openModal('modal-shortcodes');
        $('.ql-container').removeClass('current');
        $(this).closest('.ql-toolbar').next().addClass('current');
    });
    $('.add-shorcode').click(function(){
        let shortcode = $(this).data('shortcode');
        quill_append_content('.ql-container.current',shortcode);
        $('#modal-shortcodes .modal-close').click();
    });

    $('<i class="jspreviewbtn btn-circle sm si-eye"></i>').insertAfter('.haspreview');
    $('<i class="jscopybtn btn-circle sm si-copy"></i>').insertAfter('.copyable');
    $('.jscopybtn').click(function(){
        target = $(this).prev();
        copyToClipboard(target.val());
    });
    $(document).on('click','.jspreviewbtn',function(){
        $('<div class="prvw"><span class="spinner-border text-primary align-middle"></span></div>').insertAfter($(this));
        tag = $(this);
        $.post("/ajx/content-preview", {content: tag.parent().find('.haspreview').val()}, function(result){
            $('.prvw').slideUp();
            $('<div class="prvw">'+result+'</div>').insertAfter(tag);
            // console.log(result);
        });
    });
    $(document).on('click','.preview-close',function(){
        $(this).closest(".prvw").slideUp();
    });

    $('.modal .tab-link').click(function(){
        $('.modal .tab-content').slideUp();
        $("#" + $(this).data('tab')).slideDown(); 
    });

});
</script>

<div class="modal" id='modal-shortcodes'>
    <div class="card" style="min-width:90%;min-height:90%">
        <div class="header">
            <i class="fas fa-plus"></i> شورتکدها
            <span class='btn' data-tab='tab-video'>ویدیو و آدیو</span>
            <span class='btn' data-tab='tab-layouts'>لایه بندی ها</span>
            <span class='btn' data-tab='tab-panels'>باکس های متنی</span>
            <span class='btn' data-tab='tab-gallery'>گالری تصویر</span>
        </div>
        <div class="tab-content active" id='tab-panels'>
            <div class="row shortcode-form">
                <div class="col-4 text-end field-title">
                    <span class="title"> Alert & Panels</span>
                    <span class="title-hint">رنگ، عنوان و متن را ست کنید<br>رنگها: primary , danger , success , secondary , info , warning</span>
                </div>
                <div class="col-8 ps-0 position-relative">
                    <textarea style='height: 120px;white-space: pre-line;' class="sc copyable haspreview ltr"><?="[alert color='primary' title='عنوان آلرت' width='100%']\nمتن اینجا\n[/alert]"?></textarea>
                </div>
            </div>
            <div class="row shortcode-form">
                <div class="col-4 text-end field-title">
                    <span class="title"> Qoute</span>
                    <span class="title-hint">رنگ، نویسنده و متن نقل قول را مشخص کنید<br>رنگها: primary , danger , success , secondary , info , warning</span>
                </div>
                <div class="col-8 ps-0 position-relative">
                    <textarea style='height: 120px;white-space: pre-line;' class="sc copyable haspreview ltr"><?="[qoute color='primary' from='استیو جابز' width='100%']\nمتن نقل قول اینجا\n[/qoute]"?></textarea>
                </div>
            </div>
        </div>
        <div class="tab-content" id='tab-video'>
            <div class="row shortcode-form">
                <div class="col-4 text-end field-title">
                    <span class="title">ویدیو</span>
                    <span class="title-hint">آدرس و عنوان ویدیو را وارد کنید</span>
                </div>
                <div class="col-8 ps-0 position-relative">
                    <input value="[video url='VIDEO_URL' title='VIDEO_TITLE' width='100%']" class="sc copyable haspreview ltr">
                </div>
            </div>
            <div class="row shortcode-form">
                <div class="col-4 text-end field-title">
                    <span class="title">پادکست، فایل صوتی</span>
                    <span class="title-hint">آدرس و عنوان فایل صوتی را وارد کنید</span>
                </div>
                <div class="col-8 ps-0 position-relative">
                    <input value="[audio url='VIDEO_URL' title='VIDEO_TITLE' width='100%']" class="sc copyable haspreview ltr">
                </div>
            </div>
            <div class="row shortcode-form">
                <div class="col-4 text-end field-title">
                    <span class="title"> ویدیوی آپارات</span>
                    <span class="title-hint">نیازمند آیدی و آدرس ویدیو موجود در کد امبد آپارات</span>
                </div>
                <div class="col-8 ps-0 position-relative">
                    <input value="[aparat id='VIDEO_ID' url='VIDEO_URL' width='100%']" class="sc copyable haspreview ltr">
                </div>
            </div>
        </div>
        <div class="tab-content" id='tab-layouts'>
            <div class="row shortcode-form">
                <div class="col-4 text-end field-title">
                    <span class="title">محتوای چند ستونه</span>
                    <span class="title-hint">ستون ها را با === جدا کنید</span>
                </div>
                <div class="col-8 ps-0 position-relative">
                    <textarea style='height: 200px;white-space: pre-line;' class="sc copyable haspreview ltr"><?="[cols]\nمحتوای ستون اول\n===\nمحتوای ستون دوم\n[/cols]"?></textarea>
                </div>
            </div>
        </div>
        <div class="tab-content" id='tab-gallery'>
            <div class="row shortcode-form">
                <div class="col-4 text-end field-title">
                    <span class="title">گالری تصاویر</span>
                    <span class="title-hint">اطلاعات تصاویر را با === جدا کنید</span>
                </div>
                <div class="col-8 ps-0 position-relative">
                    <textarea style='height: 300px;white-space: pre-line;' class="sc copyable haspreview ltr"><?="[slgallery]\nthumbnail1|image1|caption1\n===\nthumbnail2|image2|caption2\n===\nthumbnail3|image3|caption3\n[/slgallery]"?></textarea>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    .modal .tab-content{
        display:none;
    }
    .modal span.tab-link {
        cursor: pointer;
        font-size: 16px;
        display: inline-block;
        margin-right: 30px;
        background: #f2ebca;
        color: #66570f;
        padding: 10px 20px 7px 20px;
        border-radius: 4px;
    }
    .modal span.tab-link:hover {
        background: #eee4b6;
    }
    .modal .active{
        display:block;
    }
    .ql-snow.ql-toolbar button.ql-embed {
        content: "HTML";
        background: #e4f3ff;
        border: 1px solid #cde3f2;
        color: #275d88;
        border-radius: 4px;
        min-width: 80px;
        font-size: 13px;
        line-height: 18px;
        text-align: center !important;
    }
    .ql-snow.ql-toolbar button.ql-embed:hover {
        border: 1px solid #9abbd2;
    }

    .shortcode-form .h-60{
        height:60px;
    }
    .shortcode-form{
        background: #f0f3f6;
        padding: 20px;
        border-radius: 4px;
        margin: 20px;
    }
    .shortcode-form .field-title span{
        display:block;
    }
    .shortcode-form .field-title .title{
        font-size: 20px;
        font-weight: 700;
        color: var(--secondary);
        line-height: 45px;
    }
    .shortcode-form .field-title .title-hint{
        font-size: 14px;
        line-height: 35px;
        display: inline-block;
        color: var(--secondary-70);
        font-weight: 300;
    }
    .shortcode-form .sc{
        font-size: 18px;
        font-family: 'YekanBakh';
        font-weight: 500;
        color: #1d578c;
        word-spacing: 10px;
    }
    i.jscopybtn,i.jspreviewbtn  {
        color: #859cb4;
        position: absolute;
        bottom: 10px;
        right: 10px;
        cursor: pointer;
        z-index: 2;
        transform: scale(.75);
        margin: 0 0 0 -10px !important;
    }
    i.jscopybtn,i.jspreviewbtn  {
        color: #859cb4;
        position: absolute;
        top: 5px;
        cursor: pointer;
        z-index: 2;
        transform: scale(.75);
        margin: 0 0 0 -10px !important;
    }
    i.jscopybtn  {
        right: 30px;
    }
    i.jspreviewbtn  {
        right: 70px;
    }
    .preview-close{
        background: #fff4df;
        font-size: 16px;
        padding: 5px 20px;
        color: #6e4e11;
        border-radius: 4px;
        cursor: pointer;
    }

    *{
        outline: 0 !important;
    }
</style>

