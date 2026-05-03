const trans = {
    selectCO: "{{ __('messages.Select CO Name') }}",
    selectDO: "{{ __('messages.Select DO Name') }}",
    selectSDO: "{{ __('messages.Select SDO Name') }}",
    selectDistrict: "{{ __('messages.Select District') }}"
};
$(document).ready(function () {
    // HO to CO
    $('#honame').change(function(){
        $('#coname').empty().append(`<option value="${trans.selectCO}">${trans.selectCO}</option>`);
        $.get("/api/get-co-names/" + $(this).val(), function(data){
            $.each(data, function(co_code, co_name) {
                $('#coname').append(`<option value="${co_code}">${co_name}</option>`);
            });
        });
    });

    // CO to DO
    $('#coname').change(function(){
        $('#doname').empty().append(`<option value="${trans.selectDO}">${trans.selectDO}</option>`);
        $.get("/api/get-do-names/" + $(this).val(), function(data){
            $.each(data, function(do_code, do_name) {
                $('#doname').append(`<option value="${do_code}">${do_name}</option>`);
            });
        });
    });

    // DO to SDO
    $('#doname').change(function(){
        $('#sdoname').empty().append(`<option value="${trans.selectSDO}">${trans.selectSDO}</option>`);
        $.get("/api/get-sdo-names/" + $(this).val(), function(data){
            $.each(data, function(sdo_code, sdo_name) {
                $('#sdoname').append(`<option value="${sdo_code}">${sdo_name}</option>`);
            });
        });
    });

    // SDO to District
    $('#sdoname').change(function(){
        $('#district').empty().append(`<option value="${trans.selectDistrict}">${trans.selectDistrict}</option>`);
        $.get("/api/get-districts/" + $(this).val(), function(data){
            $.each(data, function(index, name) {
                $('#district').append(`<option value="${name}">${name}</option>`);
            });
        });
    });
});

