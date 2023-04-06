<template>
    <div class="modal" id="heading-modal">
        <div class="card">
            <input type="hidden" name="type" value="8">
            <div class="header">
                <i class="icon si-plus-square"></i>
                افزودن سرتیتر <span class="d-none d-sm-inline">(جداکننده بخش ها)</span>
                <i class="close si-cross-r"></i>
            </div>
            <div>
                <div class="input">
                    <input type="text" name="title">
                    <label>عنوان را وارد کنید</label>
                </div>
                <div class="editor-box">
                    <div class="editor" name="description"></div>
                </div>
            </div>
            <div class="footer">
                <button class="btn-primary px-5 me-auto">افزودن</button>
            </div>
        </div>
    </div>
</template>

<script>
export default {
    methods: {
        show() {
            let modal = $('#heading-modal');
            if (modal.hasClass('show')) {
                modal.removeClass('show');
            }
            modal.addClass('show');
            modal.show();
        }
    }
}
</script>

<style scoped>

</style>
