

    // Success Type
    function successmsg(msg = null){
        toastr.success((msg != null ? msg : 'Informações salvas com sucesso'), 'Ação realizada com sucesso!');
    };

    // info Type
    function infomsg(msg = null) {
        toastr.info((msg != null ? msg : 'OK!'), 'Info');
    };

    // warning Type
    function warningmsg(msg = null) {
        toastr.warning((msg != null ? msg : 'Cuidado ao realizar está ação!'));
    };

    // Error Type
    function errormsg(msg = null){
            toastr.error((msg != null ? msg : 'Ocorreu um erro ao salvar as informações'), 'Ocorreu um erro!');   
    }


