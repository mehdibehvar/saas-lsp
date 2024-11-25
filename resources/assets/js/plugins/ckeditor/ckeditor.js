// ckeditor.js
import { editor, editorConfig, initCkeditorScript, initMiniCkeditorScriptMini, miniEditorConfig, textEditorConfig } from "./init-ckeditor";

const ckeditorInstances = window.ckeditorInstances || {};

const configureEditor = (elm, config, minHeight) => {
    const editorName = elm.getAttribute('name');

    if (editorName && ckeditorInstances[editorName]) {
        return;
    }
    // console.log("00",editorConfig.fileUploadAdapter,miniEditorConfig.fileUploadAdapter);
    // if (editorConfig.fileUploadAdapter) {
    //     if (elm.getAttribute('data-et') && elm.getAttribute('data-ei') ) {
    //         editorConfig.fileUploadAdapter.entity_type = elm.getAttribute('data-et');
    //         editorConfig.fileUploadAdapter.entity_id = elm.getAttribute('data-ei');
    //     } else if (elm.getAttribute('data-unique_id')) {
    //         editorConfig.fileUploadAdapter.unique_id = elm.getAttribute('data-unique_id');
    //     }else{
    //         throw Error("form data not valid")
    //     }
    // }

    editor.create(elm, config)
        .then(editor => {
            editor.editing.view.change(writer => {
                const editorRoot = editor.editing.view.document.getRoot();
                writer.setStyle('min-height', minHeight, editorRoot);
                const dataId = elm.getAttribute('data-id');
                const dataClass = elm.getAttribute('data-class');
                const dataLabel = elm.getAttribute('data-label');
                const dataTermMax = elm.getAttribute('data-term-max');
                const dataTermType = elm.getAttribute('data-term-type');

                if (dataId !== undefined) {
                    writer.setAttribute('id', dataId, editorRoot);
                }
                if (dataClass !== undefined) {
                    writer.addClass(dataClass, editorRoot);
                }
                writer.setAttribute('data-label', dataLabel, editorRoot);
                writer.setAttribute('data-term-max', dataTermMax, editorRoot);
                writer.setAttribute('data-term-type', dataTermType, editorRoot);
            });

            if (editorName) {
                ckeditorInstances[editorName] = editor;
                window.ckeditorInstances = ckeditorInstances; // Update the global object
            }
            window.editor = editor;
            const data={unique_id:elm.getAttribute('data-unique_id'),entity_id:elm.getAttribute('data-ei'),entity_type:elm.getAttribute('data-et')}
            initMiniCkeditorScriptMini(editor,data);
            initCkeditorScript(editor,data);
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


