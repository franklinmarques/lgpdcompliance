/** Import jQuery */
window.$ = window.jQuery = require('jquery');

/** Import all of Bootstrap's JS */
import * as bootstrap from 'bootstrap'

/** Import Font Awesome */
import '@fortawesome/fontawesome-free/js/all'

/** Import Bootstrap Alert */
import Alert from 'bootstrap/js/dist/alert'

/** or, specify which plugins you need: */
import {Tooltip, Toast, Popover} from 'bootstrap'

/** Import DataTables */
// import * as dt from 'datatables.net-bs5';
require('datatables.net-bs5');
require('datatables.net-buttons-bs5');
require('datatables.net-fixedcolumns-bs5');
require('datatables.net-responsive-bs5');
require('datatables.net-rowgroup-bs5');
require('datatables.net-rowreorder-bs5');
require('datatables.net-scroller-bs5');

/** Import SimpleBar */
import 'simplebar'; // or "import SimpleBar from 'simplebar';" if you want to use it manually.

/** Import jQuery-Cookie */
import 'jquery.cookie/jquery.cookie';
import 'dcjqaccordion/js/jquery.dcjqaccordion.2.7.min';
import 'jquery.scrollto/jquery.scrollTo.min';
// import 'jquery-slimscroll/jquery.slimscroll.min';
import 'simplebar';
// import 'jquery.nicescroll/jquery.nicescroll';

import 'easy-pie-chart/dist/jquery.easypiechart.min';
import 'jquery-sparkline/jquery.sparkline.min';
// import 'flot/source/jquery.flot';
// import 'flot/source/jquery.flot.resize';
// import 'flot/source/jquery.flot.pie';

import flatpickr from 'flatpickr';
import {Portuguese} from 'flatpickr/dist/l10n/pt';

flatpickr.localize(Portuguese);

// import 'datatables.net-bs5';
// import 'datatables.net-buttons-bs5';
// import 'datatables.net-fixedcolumns-bs5';
// import 'datatables.net-responsive-bs5';
// import 'datatables.net-rowgroup-bs5';
// import 'datatables.net-rowreorder-bs5';
// import 'datatables.net-scroller-bs5';

// class DataTable extends HTMLElement {
//     /* lots of setup code */
//     connectedCallback() {
//         console.log($.fn.dataTable.Editor); //  returns undefined
//     }
// }

// window.customElements.define('data-table', DataTable);
//
// const DataTable = datatableModule
//
// $.extend(true, $.fn.dataTable.defaults, {
//     language: 'pt-BR',
// });
// export default DataTable;

// require('datatables.net-bs5');
// require('datatables.net-buttons-bs5');
// require('datatables.net-fixedcolumns-bs5');
// require('datatables.net-responsive-bs5');
// require('datatables.net-rowgroup-bs5');
// require('datatables.net-rowreorder-bs5');
// require('datatables.net-scroller-bs5');
// dt.default({language: 'pt'})

// import './ckeditor';
// window.ClassicEditor = require('./ckeditor');
window.ClassicEditor = require('@ckeditor/ckeditor5-build-classic');

import 'jquery-form/dist/jquery.form.min'
import './ajax/ajax.simple';
import './ajax/ajax.upload';
import './ajax/ajax.custom';

import 'bootbox/dist/bootbox.all';

// window.bootbox = require('bootbox/dist/bootbox.all');
import bootbox from 'bootbox';

bootbox.addLocale('pt-BR', {
    OK: 'Sim',
    CANCEL: 'Não',
    CONFIRM: 'Sim'
});
window.bootbox = bootbox;

// import './scripts';
import './custom';
