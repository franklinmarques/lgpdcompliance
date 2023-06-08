(function ($) {
    "use strict";

    $(function () {
        let guardedAjaxRequest;

        /*==Left Navigation Accordion ==*/
        if ($.fn.dcAccordion) {
            $('#nav-accordion').dcAccordion({
                eventType: 'click',
                autoClose: false,
                saveState: false,
                disableLink: true,
                speed: 'slow',
                showCount: false,
                autoExpand: true,
                classExpand: 'dcjq-current-parent',
            });
        }

        /*==Slim Scroll ==*/
        if ($.fn.slimScroll) {
            $('.event-list').slimscroll({
                height: '305px',
                wheelStep: 20
            });
            $('.conversation-list').slimscroll({
                height: '360px',
                wheelStep: 35
            });
            $('.to-do-list').slimscroll({
                height: '300px',
                wheelStep: 35
            });
        }
        /*==Nice Scroll ==*/
        if ($.fn.niceScroll) {


            // $(".leftside-navigation").niceScroll({
            //     cursorcolor: "#1FB5AD",
            //     cursorborder: "0px solid #fff",
            //     cursorborderradius: "0px",
            //     cursorwidth: "3px"
            // });

            $(".leftside-navigation").getNiceScroll().resize();
            if ($('#sidebar').hasClass('hide-left-bar')) {
                $(".leftside-navigation").getNiceScroll().hide();
            } else {
                $(".leftside-navigation").getNiceScroll().show();
            }

            // $(".right-stat-bar").niceScroll({
            //     cursorcolor: "#1FB5AD",
            //     cursorborder: "0px solid #fff",
            //     cursorborderradius: "0px",
            //     cursorwidth: "3px"
            // });

        }

        /*==Easy Pie chart ==*/
        if ($.fn.easyPieChart) {

            $('.notification-pie-chart').easyPieChart({
                onStep: function (from, to, percent) {
                    $(this.el).find('.percent').text(Math.round(percent));
                },
                barColor: "#39b6ac",
                lineWidth: 3,
                size: 50,
                trackColor: "#efefef",
                scaleColor: "#cccccc"

            });

            $('.pc-epie-chart').easyPieChart({
                onStep: function (from, to, percent) {
                    $(this.el).find('.percent').text(Math.round(percent));
                },
                barColor: "#5bc6f0",
                lineWidth: 3,
                size: 50,
                trackColor: "#32323a",
                scaleColor: "#cccccc"

            });

        }

        /*== SPARKLINE==*/
        if ($.fn.sparkline) {

            $(".d-pending").sparkline([3, 1], {
                type: 'pie',
                width: '40',
                height: '40',
                sliceColors: ['#e1e1e1', '#8175c9']
            });


            var sparkLine = function () {
                $(".sparkline").each(function () {
                    var $data = $(this).data();
                    ($data.type === 'pie') && $data.sliceColors && ($data.sliceColors = eval($data.sliceColors));
                    ($data.type === 'bar') && $data.stackedBarColor && ($data.stackedBarColor = eval($data.stackedBarColor));

                    $data.valueSpots = {
                        '0:': $data.spotColor
                    };
                    $(this).sparkline($data.data || "html", $data);


                    if ($(this).data("compositeData")) {
                        $spdata.composite = true;
                        $spdata.minSpotColor = false;
                        $spdata.maxSpotColor = false;
                        $spdata.valueSpots = {
                            '0:': $spdata.spotColor
                        };
                        $(this).sparkline($(this).data("compositeData"), $spdata);
                    }
                    ;
                });
            };

            var sparkResize;
            $(window).resize(function (e) {
                clearTimeout(sparkResize);
                sparkResize = setTimeout(function () {
                    sparkLine(true)
                }, 500);
            });
            sparkLine(false);


        }


        if ($.fn.plot) {
            var datatPie = [30, 50];
            // DONUT
            $.plot($(".target-sell"), datatPie, {
                series: {
                    pie: {
                        innerRadius: 0.6,
                        show: true,
                        label: {
                            show: false

                        },
                        stroke: {
                            width: .01,
                            color: '#fff'

                        }
                    }


                },

                legend: {
                    show: true
                },
                grid: {
                    hoverable: true,
                    clickable: true
                },

                colors: ["#ff6d60", "#cbcdd9"]
            });
        }


        /*==Collapsible==*/
        $('.widget-head').on('click', function (e) {
            var widgetElem = $(this).children('.widget-collapse').children('i');

            $(this)
                .next('.widget-container')
                .slideToggle('slow');
            if ($(widgetElem).hasClass('ico-minus')) {
                $(widgetElem).removeClass('ico-minus');
                $(widgetElem).addClass('ico-plus');
            } else {
                $(widgetElem).removeClass('ico-plus');
                $(widgetElem).addClass('ico-minus');
            }
            e.preventDefault();
        });


        /*==Sidebar Toggle==*/

        $(".leftside-navigation .sub-menu > a").on('click', function () {
            var o = ($(this).offset());
            var diff = 80 - o.top;
            if (diff > 0)
                $(".leftside-navigation").scrollTo("-=" + Math.abs(diff), 500);
            else
                $(".leftside-navigation").scrollTo("+=" + Math.abs(diff), 500);
        });


        // $('.sidebar-toggle-box:has(.fa-bars)').on('click', function (e) {
        $('#btn_sidebar').on('click', function (e) {

            // $(".leftside-navigation").niceScroll({
            //     cursorcolor: "#1FB5AD",
            //     cursorborder: "0px solid #fff",
            //     cursorborderradius: "0px",
            //     cursorwidth: "3px"
            // });

            $('#sidebar').toggleClass('hide-left-bar');
            if ($('#sidebar').hasClass('hide-left-bar')) {
                // $(".leftside-navigation").getNiceScroll().hide();
            }
            // $(".leftside-navigation").getNiceScroll().show();
            $('#main-content, .modal, .modal-backdrop').toggleClass('merge-left');
            e.stopPropagation();
            if ($('#container').hasClass('open-right-panel')) {
                $('#container').removeClass('open-right-panel');
            }
            if ($('.right-sidebar').hasClass('open-right-bar')) {
                $('.right-sidebar').removeClass('open-right-bar');
            }

            if ($('.header').hasClass('merge-header')) {
                $('.header').removeClass('merge-header');
            }


        });
        $('.toggle-right-box .fa-bars').on('click', function (e) {
            $('#container').toggleClass('open-right-panel');
            $('.right-sidebar').toggleClass('open-right-bar');
            $('.header').toggleClass('merge-header');

            e.stopPropagation();
        });

        $('.header,#main-content,#sidebar').on('click', function () {
            if ($('#container').hasClass('open-right-panel')) {
                $('#container').removeClass('open-right-panel');
            }
            if ($('#container').hasClass('open-right-panel')) {
                $('#container').removeClass('open-right-panel');
            }
            if ($('.right-sidebar').hasClass('open-right-bar')) {
                $('.right-sidebar').removeClass('open-right-bar');
            }

            if ($('.header').hasClass('merge-header')) {
                $('.header').removeClass('merge-header');
            }

            if ($(this).attr('id') !== 'sidebar') {
                if ($('#sidebar').hasClass('hide-left-bar') && $('#sidebar').css('margin-left') === '0px') {
                    // $('.sidebar-toggle-box:has(.fa-bars)').trigger('click');
                    $('#btn_sidebar').trigger('click');
                }
            }
        });

        $('.panel .tools .fa-chevron-up, .panel .tools .fa-chevron-down').on('click', function () {
            const el = $(this).parents(".panel").children(".panel-body");
            if ($(this).hasClass("fa-chevron-down")) {
                $(this).removeClass("fa-chevron-down").addClass("fa-chevron-up");
                el.slideUp(200);
            } else {
                $(this).removeClass("fa-chevron-up").addClass("fa-chevron-down");
                el.slideDown(200);
            }
        });

        $('.panel .tools .fa-times').on('click', function () {
            $(this).parents(".panel").parent().remove();
        });


        // tool tips

        // $('.tooltips').tooltip();
        const tooltipTriggerList = document.querySelectorAll('[data-bs-toggle="tooltip"]')
        const tooltipList = [...tooltipTriggerList].map(tooltipTriggerEl => new bootstrap.Tooltip(tooltipTriggerEl))


        // popovers

        // $('.popovers').popover();
        const popoverTriggerList = document.querySelectorAll('[data-bs-toggle="popover"]')
        const popoverList = [...popoverTriggerList].map(popoverTriggerEl => new bootstrap.Popover(popoverTriggerEl))

        $(document).ajaxError(function (event, jqxhr, settings, a) {
            if (jqxhr.status === 401) {
                bootbox.dialog({
                    title: 'Sua sessão expirou!',
                    closeButton: false,
                    message: '<div class="mb-3 row">\n' +
                        '                        <label for="inputEmail" class="col-sm-2 col-form-label d-flex justify-content-end">E-mail</label>\n' +
                        '                        <div class="col-sm-10">\n' +
                        '                            <input type="email" class="form-control" id="inputEmail" name="email" value="">\n' +
                        '                            <div class="invalid-feedback"></div>\n' +
                        '                        </div>\n' +
                        '                    </div>\n' +
                        '                    <div class="mb-3 row">\n' +
                        '                        <label for="inputPassword" class="col-sm-2 col-form-label d-flex justify-content-end">Senha</label>\n' +
                        '                        <div class="col-sm-10">\n' +
                        '                            <input type="password" name="password" class="form-control" id="inputPassword">\n' +
                        '                            <div class="invalid-feedback"></div>\n' +
                        '                        </div>\n' +
                        '                    </div>',
                    buttons: {
                        cancel: {
                            label: 'Desconectar',
                            className: 'btn-secondary',
                            callback: function () {
                                window.location = 'home/logout';
                            }
                        },
                        confirm: {
                            label: 'Restaurar sessão e prosseguir',
                            className: 'btn-success',
                            callback: function () {

                            }
                        }
                    }
                });
                guardedAjaxRequest = settings;
            } else if ([400, 404].includes(jqxhr.status)) {
                let msg = jqxhr.responseJSON?.message;
                if (msg === null || msg === undefined) {
                    msg = (jqxhr.status === 400 ? 'Recurso inválido ou expirado.' : 'Registro removido ou inválido.') + '<br>Por favor, atualize a página.';
                }
                const callback = jqxhr.responseJSON?.callback;
                const buttons = {
                    confirm: {
                        label: 'Atualizar',
                        className: 'btn-primary',
                        visible: false,
                        callback: () => {
                            const fn = new Function(callback);
                            fn();
                        }
                    },
                    cancel: {
                        label: 'Fechar',
                        className: 'btn-secondary'
                    }
                };
                if (callback === null || callback === undefined) {
                    delete buttons.confirm;
                }
                bootbox.dialog({
                    title: jqxhr.status + ' - ' + jqxhr.statusText,
                    size: 'small',
                    animate: false,
                    backdrop: true,
                    centerVertical: true,
                    message: msg,
                    buttons: buttons
                });
            } else if (jqxhr.status === 500) {
                bootbox.alert('Erro interno do servidor.')
            }
        });

        $('#modal_login form').on('submit', function (e) {
            e.preventDefault();
            $.ajax({
                url: 'login/restore',
                type: 'POST',
                dataType: 'json',
                data: $(this).serialize(),
                beforeSend: function () {
                    $('#modal_login .btn').prop('disabled', true);
                },
                success: function () {
                    $('#modal_login').modal('hide');
                    $.ajax(guardedAjaxRequest);
                    guardedAjaxRequest = null;
                },
                complete: function () {
                    $('#modal_login .btn').prop('disabled', false);
                },
            });
        });

        $(document).on('shown.bs.tab', function () {
            $.fn.dataTable.tables({visible: true, api: true}).columns.adjust();
        });

        window.confirmDeletion = function (message, callback) {
            bootbox.dialog({
                closeButton: false,
                centerVertical: true,
                title: 'Exclusão de registro',
                message: message,
                buttons: {
                    cancel: {
                        label: 'Não',
                        className: 'btn-secondary'
                    },
                    confirm: {
                        label: 'Sim',
                        className: 'btn-danger',
                        callback: callback
                    }
                }
            });
        }

        window.clearErrors = function (form) {
            $(form).find('input, select, textarea').removeClass('is-invalid');
            $(form).find('div.invalid-feedback').hide().html('');
        }

        window.showErrors = function (form, event) {
            if (event.status === 400) {
                console.log(event);
                bootbox.alert('event.responseJSON');
            } else if (event.status === 422) {
                Object.entries(event.responseJSON).forEach(([field, message]) => {
                    let param = $(form).find('[name="' + message.replace('.', '').match(/[a-z0-9_]*$/) + '"]');
                    if (param.length > 0) {
                        const paramId = $(param).prop('id');
                        const paramLabel = $(form).find('label[for="' + paramId + '"]');
                        message = message.replace(/[a-z0-9_]*.$/, '"' + $(paramLabel).text() + '".');
                    }
                    const input = $(form).find('[name="' + field + '"]').addClass('is-invalid');
                    if (input.has('.flatpickr')) {
                        $(input).next('input.input').addClass('is-invalid');
                    } else {
                        $(input).addClass('is-invalid');
                    }
                    const id = $(form).find('[name="' + field + '"]').prop('id');
                    const label = $(form).find('label[for="' + id + '"]');
                    $(label).parent().find('div.invalid-feedback').show().html(message.replace(field, '').replace('O campo', 'Este campo'));
                });
            }
        }

        window.toggleDarkMode = function (theme = '') {
            if (theme === 'dark' || theme === 'light') {
                sessionStorage.setItem('lgpdcompliance_theme', theme);
            } else {
                sessionStorage.removeItem('lgpdcompliance_theme');
                theme = window?.matchMedia('(prefers-color-scheme: dark)')?.matches ? 'dark' : 'light';
            }
            document.querySelector('html').setAttribute('data-bs-theme', theme);
        }

    });

})(jQuery);
