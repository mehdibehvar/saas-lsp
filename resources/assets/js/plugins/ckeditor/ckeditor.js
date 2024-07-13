// ckeditor.js
import { editor, editorConfig, miniEditorConfig, textEditorConfig } from "./init-ckeditor";

const ckeditorInstances = window.ckeditorInstances || {};

const configureEditor = (elm, config, minHeight) => {
    const editorName = elm.getAttribute('name');

    if (editorName && ckeditorInstances[editorName]) {
        return;
    }

    if (editorConfig.fileUploadAdapter !== undefined) {
        if (elm.getAttribute('data-et') !== undefined) {
            editorConfig.fileUploadAdapter.entity_type = elm.getAttribute('data-et');
            editorConfig.fileUploadAdapter.entity_id = elm.getAttribute('data-ei');
        }

        if (elm.getAttribute('data-unique_id') !== undefined) {
            editorConfig.fileUploadAdapter.unique_id = elm.getAttribute('data-unique_id');
        }
    }

    editor.create(elm, config)
        .then(editor => {
            editor.editing.view.change(writer => {
                const editorRoot = editor.editing.view.document.getRoot();
                writer.setStyle('min-height', minHeight, editorRoot);
                const dataId = elm.getAttribute('data-id');
                const dataClass = elm.getAttribute('data-class');
                const dataLabel = elm.getAttribute('data-label');
                const dataMaxCharacters = elm.getAttribute('data-max-characters');

                if (dataId !== undefined) {
                    writer.setAttribute('id', dataId, editorRoot);
                }
                if (dataClass !== undefined) {
                    writer.addClass(dataClass, editorRoot);
                }
                writer.setAttribute('data-label', dataLabel, editorRoot);
                writer.setAttribute('data-max-characters', dataMaxCharacters, editorRoot);
            });

            if (editorName) {
                ckeditorInstances[editorName] = editor;
                window.ckeditorInstances = ckeditorInstances; // Update the global object
            }
            window.editor = editor;
        })
        .catch(error => {
            console.error(error.stack);
        });
};

const initializeEditors = (selector, config, minHeight) => {
    document.querySelectorAll(selector).forEach(elm => {
        configureEditor(elm, config, minHeight);
    });
};


export const initCkeditor = () => initializeEditors('.editor', editorConfig, '350px');
export const initCkeditorMini = () => initializeEditors('.mini-editor', miniEditorConfig, '150px');
export const initCkeditorText = () => initializeEditors('.text-editor', textEditorConfig, '150px');

if (!window.ckEditorInitialized) {
    document.addEventListener("DOMContentLoaded", () => {
        initCkeditor();
        initCkeditorMini();
        initCkeditorText();
    });
    window.ckEditorInitialized = true;
}
