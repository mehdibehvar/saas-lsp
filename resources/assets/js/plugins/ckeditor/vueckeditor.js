import {ClassicEditor} from '@ckeditor/ckeditor5-editor-classic';
import {Alignment} from "@ckeditor/ckeditor5-alignment";
import {BlockQuote} from "@ckeditor/ckeditor5-block-quote";
import {Heading} from "@ckeditor/ckeditor5-heading";
import {Bold, Italic, Underline} from '@ckeditor/ckeditor5-basic-styles';
import {Link} from '@ckeditor/ckeditor5-link';
import {Paragraph} from '@ckeditor/ckeditor5-paragraph';
import {CodeBlock} from "@ckeditor/ckeditor5-code-block";
import {Highlight} from "@ckeditor/ckeditor5-highlight";
//import {HtmlEmbed} from "@ckeditor/ckeditor5-html-embed";
import {
    //Image,
    ImageCaption,
    ImageInsert,
    ImageResize,
    ImageStyle,
    ImageToolbar,
    ImageUpload
} from "@ckeditor/ckeditor5-image";
import {List, ListProperties} from "@ckeditor/ckeditor5-list";
//import {SourceEditing} from "@ckeditor/ckeditor5-source-editing";
import {Table} from "@ckeditor/ckeditor5-table";
import {TableToolbar} from "@ckeditor/ckeditor5-table";
import {WordCount} from "@ckeditor/ckeditor5-word-count";

export const plugins = [
    Alignment,
    BlockQuote,
    Heading,
    Bold,
    Italic,
    Underline,
    Link,
    Paragraph,
    CodeBlock,
    Highlight,
    ImageCaption,
    ImageInsert,
    ImageResize,
    ImageStyle,
    ImageToolbar,
    ImageUpload,
    List,
    ListProperties,
    TableToolbar,
    WordCount,
    //Table,
];


export const editor = ClassicEditor;

export const toolbar = {
    items: [
        'heading',
        '|',
        'bold',
        'alignment',
        'bulletedList',
        // TODO: direction
        '|',
        //'videoUploader',
       // 'imageInsert',
        'insertTable',
        'link',
        'htmlEmbed',
        'blockQuote',
        'codeBlock',
        '|',
        'highlight',
       // 'sourceEditing',
        '|',
        'undo',
        'redo'
    ]
};
export const editorConfig = {
    plugins: plugins,
    toolbar: toolbar,
    contentsLangDirection : 'rtl',
    language: 'fa',
    image: {
        toolbar: [
            'imageTextAlternative',
            'toggleImageCaption',
            'imageStyle:inline',
            'imageStyle:block',
            'imageStyle:side'
        ]
    },
    table: {
        contentToolbar: [
            'tableColumn',
            'tableRow',
            'mergeTableCells'
        ]
    }
}
