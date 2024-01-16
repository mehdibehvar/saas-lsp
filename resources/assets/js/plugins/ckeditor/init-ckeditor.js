import {ClassicEditor} from '@ckeditor/ckeditor5-editor-classic';
import {Alignment} from "@ckeditor/ckeditor5-alignment";
import {BlockQuote} from "@ckeditor/ckeditor5-block-quote";
import {Heading} from "@ckeditor/ckeditor5-heading";
import {Bold, Italic, Underline} from '@ckeditor/ckeditor5-basic-styles';
import {Link} from '@ckeditor/ckeditor5-link';
import {Paragraph} from '@ckeditor/ckeditor5-paragraph';
import {CodeBlock} from "@ckeditor/ckeditor5-code-block";
import {Highlight} from "@ckeditor/ckeditor5-highlight";
import {HtmlEmbed} from "@ckeditor/ckeditor5-html-embed";
import {
    Image,
    ImageCaption,
    ImageInsert,
    ImageResize,
    ImageStyle,
    ImageToolbar,
    ImageUpload
} from "@ckeditor/ckeditor5-image";
import {List, ListProperties} from "@ckeditor/ckeditor5-list";
import {SourceEditing} from "@ckeditor/ckeditor5-source-editing";
import {Table} from "@ckeditor/ckeditor5-table";
import {TableToolbar} from "@ckeditor/ckeditor5-table";
import {WordCount} from "@ckeditor/ckeditor5-word-count";
import {Essentials} from "@ckeditor/ckeditor5-essentials";
import {HorizontalLine} from "@ckeditor/ckeditor5-horizontal-line";
import VideoUploader from "ckeditor5-video-uploader/src/videouploader";
import VideoUploaderProgress from "ckeditor5-video-uploader/src/ui/progressbar/videouploaderprogress";
import {CKEditorUploadAdapterPlugin} from "./uploader-adapter";
import '@ckeditor/ckeditor5-build-classic/build/translations/fa'

import "./content-styles.css";
import {toFaNumber} from "../../app/number-formatters";

export const editor = ClassicEditor;
export const plugins = [
    Alignment,
    BlockQuote,
    Bold,
    CodeBlock,
    Essentials,
    Heading,
    Highlight,
    HorizontalLine,
    HtmlEmbed,
    Image,
    ImageCaption,
    ImageInsert,
    ImageResize,
    ImageStyle,
    ImageToolbar,
    ImageUpload,
    Italic,
    Link,
    List,
    ListProperties,
    Paragraph,
    SourceEditing,
    Table,
    TableToolbar,
    Underline,
    WordCount,
    VideoUploader,
    VideoUploaderProgress,
];

let options = {
    contentsLangDirection: 'rtl',
    language: 'fa',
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
            {model: 'paragraph', title: 'Paragraph'},
            {model: 'heading1', view: 'h1', title: 'Heading 1'},
            {model: 'heading2', view: 'h2', title: 'Heading 2'},
            {model: 'heading3', view: 'h3', title: 'Heading 3'},
            {model: 'heading4', view: 'h4', title: 'Heading 4'},
            {model: 'heading5', view: 'h5', title: 'Heading 5'},
            {model: 'heading6', view: 'h6', title: 'Heading 6'},
        ]
    },
};

if (document.getElementById('initCkeditor_script')) {
    const initItems = JSON.parse(
        document.getElementById('initCkeditor_script').dataset.json
    );

    options.fileUploadAdapter = {
        uploaderUrl: initItems.storage_url,
        uploaderApiKey: initItems.storage_jwt_token,
        storeAttachmentUrl: initItems.endpoint_store,
        bearer_token: initItems.token,
    }
}

export const toolbar = {
    items: [
        'heading',
        '|',
        'bold',
        'alignment',
        'bulletedList',
        // TODO: direction
        '|',
        'videoUploader',
        'imageInsert',
        'insertTable',
        'link',
        'htmlEmbed',
        'blockQuote',
        'codeBlock',
        '|',
        'highlight',
        'sourceEditing',
        '|',
        'undo',
        'redo'
    ]
};
export const editorConfig = {
    plugins: plugins,
    toolbar: toolbar,
    ...options,
}

// Mini ckeditor
export const miniPlugins = [
    Alignment,
    Bold,
    CodeBlock,
    Essentials,
    Heading,
    HorizontalLine,
    Image,
    ImageCaption,
    ImageInsert,
    ImageResize,
    ImageStyle,
    ImageToolbar,
    ImageUpload,
    Italic,
    Link,
    List,
    ListProperties,
    Paragraph,
    Table,
    TableToolbar,
    Underline,
    WordCount,
];
// text ckeditor
export const textPlugins = [
    Alignment,
    Bold,
    CodeBlock,
    Essentials,
    Heading,
    HorizontalLine,
    Italic,
    Link,
    List,
    ListProperties,
    Paragraph,
    Underline,
    WordCount,
];

let miniOptions = {
    contentsLangDirection: 'rtl',
    language: 'fa',
    extraPlugins: [CKEditorUploadAdapterPlugin],
    image: {
        upload: {
            types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
        }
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
};

let textOptions = {
    contentsLangDirection: 'rtl',
    language: 'fa',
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
    wordCount: {
        onUpdate: stats => {
            const maxCharacters = 150;
            const isLimitExceeded = stats.characters > maxCharacters;
            const charactersBox = document.querySelector( '.demo-update__chart__characters' );
            charactersBox.textContent = `شما می‌توانید ۲۰۰ کاراکتر بنویسید، این توضیحات در شورتکد مربوط به قلاب‌ها نمایش داده می‌شود.`;


            if ( isLimitExceeded ) {
                charactersBox.textContent = `شما بیش از۲۰۰ کاراکتر را نوشته‌اید، این توضیحات در شورتکد مربوط به قلاب‌ها نمایش داده می‌شود.`;
            }else{
                charactersBox.textContent = `شما ${ toFaNumber(stats.characters) } از ۲۰۰ کاراکتر را نوشته‌اید، این توضیحات در شورتکد مربوط به قلاب‌ها نمایش داده می‌شود.`;
            }
        }
    }
};

if (document.getElementById('initCkeditor_script')) {
    const initItems = JSON.parse(
        document.getElementById('initCkeditor_script').dataset.json
    );

    miniOptions.fileUploadAdapter = {
        uploaderUrl: initItems.storage_url,
        uploaderApiKey: initItems.storage_jwt_token,
        storeAttachmentUrl: initItems.endpoint_store,
        bearer_token: initItems.token,
    }
}

export const miniToolbar = {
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
};
export const miniEditorConfig = {
    plugins: miniPlugins,
    toolbar: miniToolbar,
    ...miniOptions,
}


export const textToolbar = {
    items: [
        'heading',
        '|',
        'bold',
        'alignment',
        'bulletedList',
        'numberedList',
        '|',
        'link',
        '|',
        'undo',
        'redo'
    ]
};
export const textEditorConfig = {
    plugins: textPlugins,
    toolbar: textToolbar,
    ...textOptions,
}
