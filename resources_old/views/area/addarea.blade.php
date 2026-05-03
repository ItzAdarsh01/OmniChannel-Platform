@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')

        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Add Area')}}</h6>
                </div>
                <div class="card-body">
                    @if($canAddArea)
                <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="honame">{{__('messages.HO Name')}}</label><span class="red">*</span>
                        <select name="honame" id="honame" class="form-control">
                            <option value="">{{__('messages.Select HO Name')}}</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="coname">{{__('messages.CO Name')}}</label><span class="red">*</span>
                        <select name="coname" id="coname" class="form-control">
                            <option value="">{{__('messages.Select CO Name')}}</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="doname">{{__('messages.DO Name')}}</label><span class="red">*</span>
                        <select name="doname" id="doname" class="form-control">
                            <option value="">{{__('messages.Select DO Name')}}</option>
                        </select>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="sdoname">{{__('messages.SDO Name')}}</label><span class="red">*</span>
                        <select name="sdoname" id="sdoname" class="form-control">
                            <option value="">{{__('messages.Select SDO Name')}}</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="district">{{__('messages.District')}}</label><span class="red">*</span>
                        <select name="district" id="district" class="form-control">
                            <option value="">{{__('messages.Select District')}}</option>
                        </select>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="taluka">{{__('messages.Taluka')}}</label><span class="red">*</span>
                        <select name="taluka" id="taluka" class="form-control">
                            <option value="">{{__('messages.Select Taluka')}}</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="area">Area</label><span class="red">*</span>
                        <select name="area" id="area" class="form-control">
                            <option value="">Select Area</option>
                        </select>
                    </div>
                </div>
            </div> -->

            <div class="row">
    <div class="col-md-12">
        <div class="form-group">
            <label for="area">{{__('messages.Area')}}</label><span class="red">*</span>
            <div id="area-checkboxes" class="d-flex flex-wrap">
                <!-- Dynamically populated checkboxes will appear here -->
            </div>
            <span id="area_error" class="text-danger"></span>
        </div>
    </div>
</div>


            <div class="row mt-4">
                <div class="col-md-12">
                    <h6 class="font-weight-bold text-primary">{{__('messages.Contact Details')}}</h6>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="frt_mobile">{{__('messages.FRT Mobile')}}</label><span class="red">*</span>
                        <input type="text" name="frt_mobile" id="frt_mobile" class="form-control">
                        <span id="frt_mobile_error" class="text-danger"></span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="je_mobile">{{__('messages.JE Mobile')}}</label><span class="red">*</span>
                        <input type="text" name="je_mobile" id="je_mobile" class="form-control">
                        <span id="je_mobile_error" class="text-danger"></span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="ae_mobile">{{__('messages.AE Mobile')}}</label><span class="red">*</span>
                        <input type="text" name="ae_mobile" id="ae_mobile" class="form-control">
                        <span id="ae_mobile_error" class="text-danger"></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="ee_mobile">{{__('messages.EE Mobile')}}</label><span class="red">*</span>
                        <input type="text" name="ee_mobile" id="ee_mobile" class="form-control">
                        <span id="ee_mobile_error" class="text-danger"></span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="see_mobile">{{__('messages.SEE Mobile')}}</label><span class="red">*</span>
                        <input type="text" name="see_mobile" id="see_mobile" class="form-control">
                        <span id="see_mobile_error" class="text-danger"></span>
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="form-group">
                        <label for="sdo_number">{{__('messages.SDO Number')}}</label><span class="red">*</span>
                        <input type="text" name="sdo_number" id="sdo_number" class="form-control">
                        <span id="sdo_mobile_error" class="text-danger"></span>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="chief_engineer_number">{{__('messages.Chief Engineer Number')}}</label><span class="red">*</span>
                        <input type="text" name="chief_engineer_number" id="chief_engineer_number" class="form-control">
                        <span id="chief_engineer_number_error" class="text-danger"></span>
                    </div>
                </div>
            </div>
            </div>


            <!-- <div class="row">
            <div class="col-md-12">
        <div class="form-group">
            <label for="area_name">Area Name</label><span class="red">*</span>
            <input type="text" name="area_name" id="area_name" class="form-control form-control-lg">
            <span id="area_name_error" class="text-danger"></span>
        </div>
    </div>
</div> -->

            <div class="mt-3">
                <button type="button" id="add-area" class="btn btn-primary">{{__('messages.Add Area')}}</button>
            </div>
            @else

            <div class="alert alert-danger">
                            You do not have permission to add an area.
                        </div>
                    @endif
     
                </div>

            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
@endsection

@section('scripts')
<!-- <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script> -->
<script>
    $(document).ready(function(){
        // Load HO Names
        $.get("/api/get-ho-names", function(data){
            $.each(data, function(ho_code, ho_name) {
        // Create an <option> element with ho_code as value and ho_name as text
        $('#honame').append(`<option value="${ho_code}">${ho_name}</option>`);
    });
        });

        // Load CO Names on HO selection
        $('#honame').change(function(){
            $('#coname').empty().append('<option value="">{{__('messages.Select CO Name')}}</option>');
            $.get("/api/get-co-names/" + $(this).val(), function(data){
                $.each(data, function(co_code, co_name) {
            // Append an option with co_code as value and co_name as the displayed text
            $('#coname').append(`<option value="${co_code}">${co_name}</option>`);
        });
        });
        });

        // Load DO Names on CO selection
        $('#coname').change(function(){
            $('#doname').empty().append('<option value="">{{__('messages.Select DO Name')}}</option>');
            $.get("/api/get-do-names/" + $(this).val(), function(data){
                $.each(data, function(do_code, do_name) {
            // Append an option with do_code as value and do_name as the displayed text
            $('#doname').append(`<option value="${do_code}">${do_name}</option>`);
        });
            });
        });

        // Load SDO Names on DO selection
        $('#doname').change(function(){
            $('#sdoname').empty().append('<option value="">{{__('messages.Select SDO Name')}}</option>');
            let co_code = $('#coname').val(); // Get selected CO
            let do_code = $(this).val();      // Get selected DO

            if (co_code && do_code) {
                $.get(`/api/get-sdo-names/${co_code}/${do_code}`, function(data) {
                    $.each(data, function(sdo_code, sdo_name) {
                        $('#sdoname').append(`<option value="${sdo_code}">${sdo_name}</option>`);
                    });
                });
            }
        });

        // Load Districts on SDO selection
        $('#sdoname').change(function(){
            $('#district').empty().append('<option value="">{{__('messages.Select District')}}</option>');
            $.get("/api/get-districts/" + $(this).val(), function(data){
                $('#district').append($.map(data, function(name){ return `<option value="${name}">${name}</option>`; }));
            });
        });

        // Load Talukas on District selection
        $('#district').change(function(){
            $('#taluka').empty().append('<option value="">{{__('messages.Select Taluka')}}</option>');
            $.get("/api/get-talukas/" + $(this).val(), function(data){
                $('#taluka').append($.map(data, function(name){ return `<option value="${name}">${name}</option>`; }));
            });
        });

        // Load Areas on Taluka selection
       // Load Areas on Taluka selection
$('#taluka').change(function(){
    $('#area-checkboxes').empty(); // Clear any existing checkboxes
    $.get("/api/get-areas/" + $(this).val(), function(data){
        // Loop through the areas and create a checkbox for each
        data.forEach(function(item){
            $('#area-checkboxes').append(`
                <div class="form-check" style="margin-right: 10px; margin-bottom: 10px;">
                    <input type="checkbox" class="form-check-input" name="areas[]" value="${item.id}" id="area_${item.id}">
                    <label class="form-check-label" for="area_${item.id}">${item.area}</label>
                </div>
            `);
        });
    });
});

$('#add-area').click(function(){
    let selectedAreas = [];
    $("input[name='areas[]']:checked").each(function(){
        selectedAreas.push($(this).val());
    });
    
    let frt_mobile = $('#frt_mobile').val();
    let je_mobile = $('#je_mobile').val();
    let ae_mobile = $('#ae_mobile').val();
    let ee_mobile = $('#ee_mobile').val();
    let see_mobile = $('#see_mobile').val();
    let sdo_number = $('#sdo_number').val();
    let chief_engineer_number = $('#chief_engineer_number').val();
    //console.log(frt_mobile);
    if(selectedAreas.length === 0) {
        alert("Please select at least one area.");
        return;
    }

    $.ajax({
        url: "/api/insert-area-details",
        type: "POST",
        data: {
            areas_id: selectedAreas,
            frt_mobile: frt_mobile,
            je_mobile: je_mobile,
            ae_mobile: ae_mobile,
            ee_mobile: ee_mobile,
            see_mobile: see_mobile,
            sdo_number: sdo_number,
            chief_engineer_number: chief_engineer_number,
            _token: '{{ csrf_token() }}'
        },
        success: function(response) {
            console.log(response);
            alert('Area details added successfully!');
            $('#frt_mobile, #je_mobile, #ae_mobile, #ee_mobile, #see_mobile, #sdo_number, #chief_engineer_number, #honame,#coname,#doname,#sdoname,#district,#taluka').val('');
            $('#area-checkboxes').html('');

            // $('#area-checkboxes input').prop('checked', false); // Uncheck all checkboxes
            // // $('#area-checkboxes').fadeOut();
        },
        error: function(xhr) {
            if (xhr.status === 422) {
                var errors = xhr.responseJSON.errors;
                // Clear previous error messages
                $('#frt_mobile_error, #je_mobile_error, #ae_mobile_error, #ee_mobile_error, #see_mobile_error, #sdo_number, #chief_engineer_number').text('');
                
                // Display the error messages for each field
                if (errors.frt_mobile) {
                    $('#frt_mobile_error').text(errors.frt_mobile[0]);
                }
                if (errors.je_mobile) {
                    $('#je_mobile_error').text(errors.je_mobile[0]);
                }
                if (errors.ae_mobile) {
                    $('#ae_mobile_error').text(errors.ae_mobile[0]);
                }
                if (errors.ee_mobile) {
                    $('#ee_mobile_error').text(errors.ee_mobile[0]);
                }
                if (errors.see_mobile) {
                    $('#see_mobile_error').text(errors.see_mobile[0]);
                }
                if(errors.sdo_number){
                    $('#sdo_mobile_error').text(errors.sdo_number[0]);
                }
                if(errors.chief_engineer_number){
                    $('#chief_engineer_number_error').text(errors.chief_engineer_number[0]);
                }
            } else {
                alert('Error adding area details.');
            }
        }
    });
});
    });
</script>

@endsection
