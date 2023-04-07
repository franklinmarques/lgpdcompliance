'use strict';

import ClassicEditor from '@ckeditor/ckeditor5-editor-classic/src/classiceditor';
import Essentials from '@ckeditor/ckeditor5-essentials/src/essentials';
import Paragraph from '@ckeditor/ckeditor5-paragraph/src/paragraph';
import Bold from '@ckeditor/ckeditor5-basic-styles/src/bold';
import Italic from '@ckeditor/ckeditor5-basic-styles/src/italic';

// Plugins to include in the build.
ClassicEditor.builtinPlugins = [
    Essentials,
    Bold,
    Italic,
    Paragraph,
];

ClassicEditor.defaultConfig = {
    language: 'en'
};

export default ClassicEditor;
// window.ClassicEditor = ClassicEditor;
