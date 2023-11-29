import Editor from "./init-ckeditor";
import { CKEditorUploadAdapterPlugin } from "./uploader-adapter";

export const initCkeditor = (uploaderUrl, uploaderApiKey, attachmentStoreUrl, BearerToken) => {
    document.querySelectorAll('.editor').forEach(function (elm) {
        Editor
            .create(elm, {
                extraPlugins: [CKEditorUploadAdapterPlugin],
                image: {
                    upload: {
                        types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
                    }
                },
                video: {
                    upload: {
                        types: ['mp4'],
                    }
                },
                fileUploadAdapter: {
                    uploaderUrl: uploaderUrl,
                    uploaderApiKey: uploaderApiKey,
                    storeAttachmentUrl: attachmentStoreUrl,
                    bearer_token: BearerToken,
                    entity_type: elm.getAttribute('data-et'),
                    entity_id: elm.getAttribute('data-ei'),
                },
                alignment: {
                    options: [
                        {name: 'left', className: 'ltr'},
                        {name: 'right', className: 'rtl'},
                        {name: 'center', className: 'text-center'},
                        {name: 'justify', className: 'text-justify'},
                    ]
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6' },
                    ]
                },
            })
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

export const initCkeditorMini = (uploaderUrl, uploaderApiKey, attachmentStoreUrl, BearerToken) => {
    document.querySelectorAll('.mini-editor').forEach(function (elm) {
        Editor
            .create(elm, {
                extraPlugins: [CKEditorUploadAdapterPlugin],
                image: {
                    upload: {
                        types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
                    }
                },
                fileUploadAdapter: {
                    uploaderUrl: uploaderUrl,
                    uploaderApiKey: uploaderApiKey,
                    storeAttachmentUrl: attachmentStoreUrl,
                    bearer_token: BearerToken,
                    entity_type: elm.getAttribute('data-et'),
                    entity_id: elm.getAttribute('data-ei'),
                },
                alignment: {
                    options: [
                        {name: 'left', className: 'ltr'},
                        {name: 'right', className: 'rtl'},
                        {name: 'center', className: 'text-center'},
                        {name: 'justify', className: 'text-justify'},
                    ]
                },
                toolbar: {
                    items: [
                        'bold',
                        'alignment',
                        // TODO: direction
                        'link',
                        'imageInsert',
                        'codeBlock',
                        '|',
                        'undo',
                        'redo'
                    ]
                },
                heading: {
                    options: [
                        { model: 'paragraph', title: 'Paragraph' },
                        { model: 'heading1', view: 'h1', title: 'Heading 1' },
                        { model: 'heading2', view: 'h2', title: 'Heading 2' },
                        { model: 'heading3', view: 'h3', title: 'Heading 3' },
                        { model: 'heading4', view: 'h4', title: 'Heading 4' },
                        { model: 'heading5', view: 'h5', title: 'Heading 5' },
                        { model: 'heading6', view: 'h6', title: 'Heading 6' },
                    ]
                },
                removePlugins: ['BlockQuote', 'Highlight', 'HtmlEmbed', 'SourceEditing', 'VideoUploader', 'VideoUploaderProgress'],
            })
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

if (document.getElementById('initCkeditor_script')) {
    const initItems = JSON.parse(
        document.getElementById('initCkeditor_script').dataset.json
    );

    initCkeditor(initItems.storage_url, initItems.storage_jwt_token, initItems.endpoint_store, initItems.token);
}

if (document.getElementById('initCkeditor_script')) {
    const initItems = JSON.parse(
        document.getElementById('initCkeditor_script').dataset.json
    );

    initCkeditorMini(initItems.storage_url, initItems.storage_jwt_token, initItems.endpoint_store, initItems.token);
}

