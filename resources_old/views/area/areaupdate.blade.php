@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')

        <div class="container-fluid">
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Update Area')}}</h6>
                </div>
                <div class="card-body">
                    @if($canUpdateArea)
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

                        <div class="row">
                            <div class="col-md-4">
                                <div class="form-group">
                                    <label for="area">{{__('messages.Area')}}</label><span class="red">*</span>
                                    <select name="area" id="area" class="form-control">
                                        <option value="">{{__('messages.Select Area')}}</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- <button type="submit" class="btn btn-primary mt-3">Update Area</button> -->
                         @else
                         <div class="alert alert-danger">
                            You do not have permission to update an area.
                        </div>
                    @endif
                </div>
                <div class="card mt-4">
                    <div class="card-header">
                        <h6 class="m-0 font-weight-bold text-primary">{{__('messages.Area Details')}}</h6>
                    </div>
                    <div class="card-body">
                        <div id="area-details"> <!-- Area details will be loaded here --> </div>
                    </div>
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
            $.get("/api/get-sdo-names/" + $(this).val(), function(data){
                $.each(data, function(sdo_code, sdo_name) {
            // Append an option with sdo_code as value and sdo_name as the displayed text
            $('#sdoname').append(`<option value="${sdo_code}">${sdo_name}</option>`);
        });
        });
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
        $('#taluka').change(function(){
            $('#area').empty().append('<option value="">{{__('messages.Select Area')}}</option>');
            $.get("/api/get-areas/" + $(this).val(), function(data){
                // console.log(data);
                $('#area').append($.map(data, function(item){ return `<option value="${item.id}">${item.area}</option>`; }));
            });
        });

        //Fetch area details on selection
        $('#area').change(function(){
        let area_id = $(this).val();
        if(area_id){
            $.get("/api/get-area-details/" + area_id, function(data){
                console.log(data);
                
                let html = "<table class='table table-bordered'><thead><tr><th>Area ID</th><th>frt_number</th><th>je_number</th><th>ae_number</th><th>ee_number</th><th>se_number</th></tr></thead><tbody>";
                $.each(data, function(index, item){
                    html += `<tr data-id="${item.area_id}">
        <td>${item.area_id}</td>
        <td><input type="text" class="form-control frt_number" value="${item.frt_number}"></td>
        <td><input type="text" class="form-control je_number" value="${item.je_number}"></td>
        <td><input type="text" class="form-control ae_number" value="${item.ae_number}"></td>
        <td><input type="text" class="form-control ee_number" value="${item.ee_number}"></td>
        <td><input type="text" class="form-control se_number" value="${item.se_number}"></td>
        <td><button class="btn btn-primary btn-sm update-area">Update</button></td>
    </tr>`;
                });
                html += "</tbody></table>";
                $('#area-details').html(html);
            });
        } else {
            $('#area-details').html('');
        }
    });

    $(document).on('click', '.update-area', function(){
        let row = $(this).closest('tr'); // Get the parent row
        let area_id = row.data('id'); // Get area ID from data attribute
        console.log(area_id);

        let updatedData = {
            frt_number: row.find('.frt_number').val(),
            je_number: row.find('.je_number').val(),
            ae_number: row.find('.ae_number').val(),
            ee_number: row.find('.ee_number').val(),
            se_number: row.find('.se_number').val(),
            _token: '{{ csrf_token() }}' // Laravel CSRF token
        };

        $.ajax({
            url: "/api/update-frtareadetails/" + area_id,
            type: "POST",
            data: updatedData,

            success: function(response) {
                // console.log(response);
                alert('Area updated successfully!');
            },
            error: function(xhr) {
                alert('Error updating area');
            }
        });
    });
    
    });
</script>

@endsection
