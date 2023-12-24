<template>
    <div id="chapter-modal">
        <ckeditor dir="rtl" v-if="showEditor" :editor="editor"
                  v-model="fields.description"
                  :config="editorConfig"></ckeditor>
    </div>
</template>

<script>
import {editor, editorConfig} from "@/../assets/js/plugins/ckeditor/init-ckeditor";

export default {
    data() {
        return this.initialState();
    },
    methods: {
        initialState() {
            return {
                editor,
                editorConfig,
                actionForm: 'create',
                showEditor: true,
                wrapperIndex: 0,
                fields: {
                    title: '',
                    description: null,
                    type: 1,
                }
            }
        },
    }
}
</script>
