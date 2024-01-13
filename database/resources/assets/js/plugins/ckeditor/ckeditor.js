import {editor, editorConfig, miniEditorConfig} from "./init-ckeditor";

export const initCkeditor = () => {
    document.querySelectorAll('.editor').forEach(function (elm) {
        if (editorConfig.fileUploadAdapter != undefined) {
            editorConfig.fileUploadAdapter.entity_type = elm.getAttribute('data-et');
            editorConfig.fileUploadAdapter.entity_id = elm.getAttribute('data-ei');
        }
        editor
            .create(elm, editorConfig)
            .then(editor => {
                editor.editing.view.change(writer => {
                    writer.setStyle('min-height', '350px', editor.editing.view.document.getRoot());
                });
                window.editor = editor;
            })
            .catch(error => {
                console.error(error.stack);
            });
    });
};

export const initCkeditorMini = () => {
    document.querySelectorAll('.mini-editor').forEach(function (elm) {
        if (editorConfig.fileUploadAdapter != undefined) {
            editorConfig.fileUploadAdapter.entity_type = elm.getAttribute('data-et');
            editorConfig.fileUploadAdapter.entity_id = elm.getAttribute('data-ei');
        }
        editor
            .create(elm, miniEditorConfig)
            .then(editor => {
                editor.editing.view.change(writer => {
                    writer.setStyle('min-height', '150px', editor.editing.view.document.getRoot());
                });
                window.editor = editor;
            })
            .catch(error => {
                console.error(error.stack);
            });
    });
};

initCkeditor();
initCkeditorMini();
