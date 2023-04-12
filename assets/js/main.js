/** Import jQuery */
import jQuery from 'jquery';

window.$ = window.jQuery = jQuery;

/** Import all of Bootstrap's JS or, specify which plugins you need */
import * as bootstrap from 'bootstrap'
import Alert from 'bootstrap/js/dist/alert'
import {Tooltip, Toast, Popover} from 'bootstrap'

window.bootstrap = bootstrap;

/** Import Font Awesome */
import '@fortawesome/fontawesome-free/js/all'

/** Import DataTables */
import DataTable from 'datatables.net-bs5';

window.DataTable = DataTable;
import DataTablesLanguage from 'datatables.net-plugins/i18n/pt-BR.json';

$.extend($.fn.dataTable.defaults, {
    language: DataTablesLanguage
});

import './dataTables.rowsGroup';

import bootstrapDualListbox from 'bootstrap-duallistbox/dist/jquery.bootstrap-duallistbox.min';

window.bootstrapDualListbox = bootstrapDualListbox;

/** Import SimpleBar */
import 'simplebar'; // or "import SimpleBar from 'simplebar';" if you want to use it manually.

/** Import JavaScript Cookie */
import Cookies from 'js-cookie'

window.Cookies = Cookies;

/** Import DCjQAccordion */
import 'dcjqaccordion/js/jquery.dcjqaccordion.2.7.min';

/** Import ScrollTo */
import 'jquery.scrollto/jquery.scrollTo.min';

/** Import Easy Pie Chart */
import 'easy-pie-chart/dist/jquery.easypiechart.min';

/** Import Jquery Sparkline */
import 'jquery-sparkline/jquery.sparkline.min';
// import 'flot/source/jquery.flot';
// import 'flot/source/jquery.flot.resize';
// import 'flot/source/jquery.flot.pie';

/** Import Flatpickr */
import flatpickr from 'flatpickr';
import {Portuguese} from 'flatpickr/dist/l10n/pt';

flatpickr.localize(Portuguese);
window.flatpickr = flatpickr;

/** Import CkEditor 5 */
import ClassicEditor from '@ckeditor/ckeditor5-build-classic';
import '@ckeditor/ckeditor5-build-classic/build/translations/pt-br.js';

window.ClassicEditor = ClassicEditor;
ClassicEditor.defaultConfig.language = 'pt-br';

/** Include BootBox */
import bootbox from 'bootbox';
import 'bootbox/dist/bootbox.locales';

window.bootbox = bootbox;
bootbox.setDefaults({
    locale: 'pt-BR',
});

/** Include Inputmask */
import Inputmask from "inputmask/lib/inputmask";

Inputmask.extendDefaults({
    'placeholder': ''
});

/** Include Tagify */
import Tagify from '@yaireo/tagify'

window.Tagify = Tagify;

/** Include all script plugins */
import 'jquery-form/dist/jquery.form.min'
import './ajax/ajax.simple';
import './ajax/ajax.upload';
import './ajax/ajax.custom';
import './custom';
