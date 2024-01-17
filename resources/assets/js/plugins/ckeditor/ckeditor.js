import {editor, editorConfig, miniEditorConfig, textEditorConfig} from "./init-ckeditor";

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
                    let editorRoot = editor.editing.view.document.getRoot()
                    writer.setStyle('min-height', '350px', editorRoot);
                    writer.setAttribute('id', $(elm).data('id'),editorRoot );
                    writer.setAttribute('data-label', $(elm).data('label'),editorRoot );
                    writer.setAttribute('data-max-characters', $(elm).data('max-characters'),editorRoot );
                    writer.addClass( $(elm).data('class'),editorRoot );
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
                    let editorRoot = editor.editing.view.document.getRoot()
                    writer.setStyle('min-height', '150px', editorRoot);
                    writer.setAttribute('id', $(elm).data('id'),editorRoot );
                    writer.setAttribute('data-label', $(elm).data('label'),editorRoot );
                    writer.setAttribute('data-max-characters', $(elm).data('max-characters'),editorRoot );
                    writer.addClass( $(elm).data('class'),editorRoot );
                });
                window.editor = editor;
                console.log(editor)
            })
            .catch(error => {
                console.error(error.stack);
            });
    });
};

export const initCkeditorText = () => {
    document.querySelectorAll('.text-editor').forEach(function (elm) {
        editor
            .create(elm, textEditorConfig)
            .then(editor => {
                editor.editing.view.change(writer => {
                    let editorRoot = editor.editing.view.document.getRoot()
                    writer.setStyle('min-height', '150px',editorRoot );
                    writer.setAttribute('id', $(elm).data('id'),editorRoot );
                    writer.setAttribute('data-label', $(elm).data('label'),editorRoot );
                    writer.setAttribute('data-max-characters', $(elm).data('max-characters'),editorRoot );
                    writer.addClass( $(elm).data('class'),editorRoot );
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
initCkeditorText();
