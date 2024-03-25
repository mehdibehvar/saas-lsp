import {ClassicEditor} from '@ckeditor/ckeditor5-editor-classic';
import {Alignment} from "@ckeditor/ckeditor5-alignment";
import {BlockQuote} from "@ckeditor/ckeditor5-block-quote";
import {Heading} from "@ckeditor/ckeditor5-heading";
import {Bold, Italic, Underline} from '@ckeditor/ckeditor5-basic-styles';
import {Link, LinkImage} from '@ckeditor/ckeditor5-link';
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
    ImageUpload,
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
import {FontFamily, FontSize} from "@ckeditor/ckeditor5-font";
import './translations/fa'

import "./content-styles.css";
import {toFaNumber} from "../../app/number-formatters";

export const editor = ClassicEditor;
export const plugins = [
    Alignment,
    BlockQuote,
    Bold,
    CodeBlock,
    Essentials,
    FontFamily,
    FontSize,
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
    LinkImage,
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

let wordCount = {
    onUpdate: stats => {
        $('.ckeditor-word-count.ck-focused').each(function (){
            const ckContent = $(this);
            const ckEditor = $(ckContent).closest('.ck-editor');
            const ckToolbar =  $(ckEditor).find('.ck-toolbar');
            const labelParent = $(ckContent).data( 'label' );
            const maxCharacters = $(ckContent).data('max-characters');
            const labelTitle = $(labelParent).find('.title');
            const labelTitleStableText = $(labelTitle).data('stable-text');
            const labelIcon = $(labelParent).find('.icon');
            const isLimitExceeded = stats.characters > maxCharacters;

            $(labelTitle).removeClass('text-danger')
            $(labelIcon).removeClass('text-danger')
            $(ckEditor).css('--ck-focus-ring','').css('--ck-color-base-border','')
            $(ckToolbar).css('background','').css('--ck-color-toolbar-border','')

            if ( stats.characters === 0 ) {
                $(labelTitle).html(`شما می‌توانید ${ toFaNumber(maxCharacters) } کاراکتر بنویسید${labelTitleStableText}`);
            }
            else if ( isLimitExceeded ) {
                $(labelTitle).html(`شما ${ toFaNumber(stats.characters - maxCharacters) } کاراکتر بیشتر از ${ toFaNumber(maxCharacters) } کاراکتر را نوشته‌اید، این توضیحات در شورتکد مربوط به قلاب‌ها نمایش داده می‌شود.`);
                $(labelTitle).addClass('text-danger')
                $(labelIcon).addClass('text-danger')
                $(ckEditor).css('--ck-focus-ring','solid 1px var(--danger)').css('--ck-color-base-border','var(--danger)')
                $(ckToolbar).css('background','var(--danger-3)').css('--ck-color-toolbar-border','var(--danger)')
            }
            else{
                $(labelTitle).html(`شما ${ toFaNumber(stats.characters) } از ${ toFaNumber(maxCharacters) } کاراکتر را نوشته‌اید، این توضیحات در شورتکد مربوط به قلاب‌ها نمایش داده می‌شود.`);
            }
        })
    }
}

let options = {
    contentsLangDirection: 'rtl',
    language: 'fa',
    extraPlugins: [CKEditorUploadAdapterPlugin],
    fontFamily: {
        options: [
            'default',
            'Ubuntu, Arial, sans-serif',
            'Ubuntu Mono, Courier New, Courier, monospace'
        ],
        supportAllValues: true
    },
    fontSize: {
        options: [
            '10',
            '12',
            '14',
            'default',
            '18',
            '20',
            '22',
        ]
    },
    image: {
        upload: {
            types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
        },
        toolbar: [
            'imageTextAlternative',
            'toggleImageCaption',
            'linkImage',
            '|',
            'imageStyle:inline',
            {
                name: 'wrapImage',
                title: 'تصویر شناور',
                items: [
                    'imageStyle:alignRight',
                    'imageStyle:alignLeft',
                ],
                defaultItem: 'imageStyle:alignRight'
            },
            {
                name: 'breakText',
                title: 'تصویر تمام عرض',
                items: [
                    'imageStyle:alignBlockRight',
                    'imageStyle:alignBlockLeft',
                    'imageStyle:alignCenter',
                ],
                defaultItem: 'imageStyle:alignCenter'
            },
        ]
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
    wordCount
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
        // 'fontFamily',
        'fontSize',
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
    FontFamily,
    FontSize,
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
    FontFamily,
    FontSize,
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
    fontFamily: {
        options: [
            'default',
            'Ubuntu, Arial, sans-serif',
            'Ubuntu Mono, Courier New, Courier, monospace'
        ],
        supportAllValues: true
    },
    fontSize: {
        options: [
            '10',
            '12',
            '14',
            'default',
            '18',
            '20',
            '22',
        ]
    },
    image: {
        upload: {
            types: ['jpeg', 'png', 'jpg', 'gif', 'webp', 'svg'],
        },
        toolbar: [
            'imageTextAlternative',
            'toggleImageCaption',
            'linkImage',
            '|',
            'imageStyle:inline',
            {
                name: 'wrapImage',
                title: 'تصویر شناور',
                items: [
                    'imageStyle:alignRight',
                    'imageStyle:alignLeft',
                ],
                defaultItem: 'imageStyle:alignRight'
            },
            {
                name: 'breakText',
                title: 'تصویر تمام عرض',
                items: [
                    'imageStyle:alignBlockRight',
                    'imageStyle:alignBlockLeft',
                    'imageStyle:alignCenter',
                ],
                defaultItem: 'imageStyle:alignCenter'
            },
        ]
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
    wordCount
};

let textOptions = {
    contentsLangDirection: 'rtl',
    language: 'fa',
    fontFamily: {
        options: [
            'default',
            'Ubuntu, Arial, sans-serif',
            'Ubuntu Mono, Courier New, Courier, monospace'
        ],
        supportAllValues: true
    },
    fontSize: {
        options: [
            '10',
            '12',
            '14',
            'default',
            '18',
            '20',
            '22',
        ]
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
    wordCount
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
        // 'fontFamily',
        'fontSize',
        '|',
        'bold',
        // TODO: direction
        'alignment',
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
        // 'fontFamily',
        'fontSize',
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
