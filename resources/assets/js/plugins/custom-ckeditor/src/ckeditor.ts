/**
 * @license Copyright (c) 2014-2023, CKSource Holding sp. z o.o. All rights reserved.
 * For licensing, see LICENSE.md or https://ckeditor.com/legal/ckeditor-oss-license
 */

import { ClassicEditor } from '@ckeditor/ckeditor5-editor-classic';


import { Alignment } from '@ckeditor/ckeditor5-alignment';
import { Bold, Code } from '@ckeditor/ckeditor5-basic-styles';
import { BlockQuote } from '@ckeditor/ckeditor5-block-quote';
import { CodeBlock } from '@ckeditor/ckeditor5-code-block';
import type { EditorConfig } from '@ckeditor/ckeditor5-core';
import { Essentials } from '@ckeditor/ckeditor5-essentials';
import { Heading } from '@ckeditor/ckeditor5-heading';
import { Highlight } from '@ckeditor/ckeditor5-highlight';
import { HtmlEmbed } from '@ckeditor/ckeditor5-html-embed';
import { Image, ImageUpload } from '@ckeditor/ckeditor5-image';
import { Link } from '@ckeditor/ckeditor5-link';
import { List } from '@ckeditor/ckeditor5-list';
import { MediaEmbed } from '@ckeditor/ckeditor5-media-embed';
import { Paragraph } from '@ckeditor/ckeditor5-paragraph';
import { SourceEditing } from '@ckeditor/ckeditor5-source-editing';
import { Table, TableToolbar } from '@ckeditor/ckeditor5-table';

// You can read more about extending the build with additional plugins in the "Installing plugins" guide.
// See https://ckeditor.com/docs/ckeditor5/latest/installation/plugins/installing-plugins.html for details.

class Editor extends ClassicEditor {
	public static override builtinPlugins = [
		Alignment,
		BlockQuote,
		Bold,
		Code,
		CodeBlock,
		Essentials,
		Heading,
		Highlight,
		HtmlEmbed,
		Image,
		ImageUpload,
		Link,
		List,
		MediaEmbed,
		Paragraph,
		SourceEditing,
		Table,
		TableToolbar
	];

	public static override defaultConfig: EditorConfig = {
		toolbar: {
			items: [
				'heading','|',
				'bold','alignment','bulletedList','|',
				'mediaEmbed', 'imageUpload', 'insertTable','link','htmlEmbed','blockQuote','codeBlock','|',
				'undo', 'redo', 'highlight','sourceEditing',
				
			],
			shouldNotGroupWhenFull: false
		},
		language: 'fa',
		table: {
			contentToolbar: [
				'tableColumn',
				'tableRow',
				'mergeTableCells'
			]
		},
	
	};
}

export default Editor;
