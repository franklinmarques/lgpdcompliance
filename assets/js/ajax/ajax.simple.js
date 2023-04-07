$(function () {
    $('form.ajax-simple').submit(function () {
        const form = this;
        let erro = 0;
        let is_focus = 0;

        $('input.valida, select.valida, textarea.valida', this).each(function () {
            if ($(this).val() === '') {
                $(this).css('border-color', '#fe7b80');
                if (!is_focus) {
                    $(this).focus();
                    is_focus = 1;
                }
                erro = 1;
            } else
                $(this).css('border-color', '#cccccc');
        });

        if (erro) {
            $('html, body').animate({scrollTop: 0}, 1500);
            return false;
        }

        let aviso = $('#' + $(this).data('aviso'));

        $.ajax({
            url: $(this).attr('action'),
            type: 'POST',
            dataType: 'json',
            data: $(this).serialize(),
            beforeSend: function () {
                $(form).find('input, select, textarea').removeClass('is-invalid');
                $(form).find('div.invalid-feedback').html('');
                $('html, body').animate({scrollTop: 0}, 1500);
                if (aviso.html().length === 0) {
                    aviso.html('<div class="alert alert-info"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Carregando...</div>').hide().slideDown();
                } else {
                    aviso.html('<div class="alert alert-info"><span class="spinner-border spinner-border-sm" role="status" aria-hidden="true"></span> Carregando...</div>');
                }
            },
            error: function (jqXHR, textStatus, errorThrown) {
                if (jqXHR.status === 500) {
                    aviso.html('<div class="alert alert-danger"><i class="fa fa-triangle-exclamation"></i> Erro interno do servidor</div>').fadeIn('slow');
                } else {
                    let msg_error = jqXHR.responseJSON.messages;
                    if (msg_error.error !== undefined) {
                        msg_error = msg_error.error;
                    }
                    if (msg_error instanceof String) {
                        aviso.html('<div class="alert alert-danger"><i class="fa fa-triangle-exclamation"></i> ' + msg_error + '</div>').fadeIn('slow');
                    } else {
                        if (msg_error instanceof Object) {
                            Object.entries(msg_error).forEach(([field, message]) => {
                                $(form).find('[name="' + field + '"]').addClass('is-invalid');
                                $(form).find('[name="' + field + '"] + div.invalid-feedback').html(message);
                            });
                        }
                        if (jqXHR.status === 422) {
                            aviso.html('<div class="alert alert-danger"><i class="fa fa-circle-exclamation"></i> Por favor, corrija os campos em vermelho!</div>').fadeIn('slow');
                        } else {
                            aviso.html('<div class="alert alert-danger"><i class="fa fa-triangle-exclamation"></i> Erro, tente novamente!</div>').fadeIn('slow');
                        }
                    }
                }
            },
            success: function (data) {
                if (parseInt(data['retorno'])) {
                    aviso.html('<div class="alert alert-success"><i class="fa fa-circle-check"></i> ' + data['aviso'] + '</div>').fadeIn('slow', function () {
                        if (parseInt(data['redireciona']))
                            window.location = data['pagina'];
                    });
                } else {
                    aviso.html('<div class="alert alert-danger"><i class="fa fa-triangle-exclamation"></i> ' + data['aviso'] + '</div>').fadeIn('slow');
                }
            },
            complete: function () {
                $('html, body').animate({scrollTop: 0}, 1500);
            }
        });

        return false;
    });
});
