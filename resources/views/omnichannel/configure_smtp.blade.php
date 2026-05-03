@extends('main')

<style>
    #dataTable_length{ display:none; }
    #dataTable_filter{ display:none; }
    .dataTables_paginate { display:none; }
    .dataTables_info{ display:none; }
    .card-modern {
    border-radius: 16px;
    box-shadow: 0 10px 30px rgba(0,0,0,0.08);
    border: none;
    animation: fadeIn 0.5s ease-in-out;
}

.form-control {
    border-radius: 10px;
    padding: 12px;
    transition: 0.3s;
}

.form-control:focus {
    box-shadow: 0 0 8px rgba(0,123,255,0.4);
    border-color: #007bff;
}

.btn-modern {
    border-radius: 10px;
    padding: 10px 20px;
    font-weight: 600;
    transition: 0.3s;
}

.btn-modern:hover {
    transform: translateY(-2px);
}

@keyframes fadeIn {
    from {opacity:0; transform: translateY(10px);}
    to {opacity:1; transform: translateY(0);}
}
</style>

@section('dynamic_page')

<!-- Content Wrapper -->
<div id="content-wrapper" class="d-flex flex-column">

    <!-- Main Content -->
    <div id="content">

        <!-- Topbar -->
        @include('layouts.topbar')
        <!-- End of Topbar -->

        <!-- Begin Page Content -->
        <div class="container-fluid">

            <!-- Page Heading -->
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">Configure SMTP</h1>
            </div>

            <!-- Table Card -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Configure SMTP</h6>
                </div>
                <div class="card card-modern p-4">
                    <form id="smtpForm">
                        @csrf

                        <div class="row">
                            <div class="col-md-6 mb-3">
                                <label>Mail Host</label>
                                <input type="text" name="mail_host" class="form-control" value="{{ $data['mail_host'] }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Mail Port</label>
                                <input type="text" name="mail_port" class="form-control" value="{{ $data['mail_port'] }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Username</label>
                                <input type="text" name="mail_username" class="form-control" value="{{ $data['mail_username'] }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Password</label>

                                <div style="position: relative;">
                                    <input type="password" id="password" name="mail_password"
                                        class="form-control pr-5"
                                        placeholder="Enter password" value="{{ $data['mail_password'] }}">

                                    <span onclick="togglePass()"
                                        style="
                                            position:absolute;
                                            right:15px;
                                            top:50%;
                                            transform:translateY(-50%);
                                            cursor:pointer;
                                            font-size:18px;
                                        "
                                        id="eyeIcon">
                                        👁
                                    </span>
                                </div>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>Encryption</label>
                                <select name="mail_encryption" class="form-control">
                                    <option value="tls" {{ $data['mail_encryption']=='tls'?'selected':'' }}>TLS</option>
                                    <option value="ssl" {{ $data['mail_encryption']=='ssl'?'selected':'' }}>SSL</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>From Address</label>
                                <input type="email" name="mail_from_address" class="form-control" value="{{ $data['mail_from_address'] }}">
                            </div>

                            <div class="col-md-6 mb-3">
                                <label>From Name</label>
                                <input type="text" name="mail_from_name" class="form-control" value="{{ $data['mail_from_name'] }}">
                            </div>

                            <div class="col-md-12 text-end">
                                <button type="submit" class="btn btn-primary btn-modern">
                                     Save Credentials
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>

        </div>
        <!-- /.container-fluid -->

    </div>
    <!-- End of Main Content -->

    <!-- Footer -->
    @include('layouts.footer')
    <!-- End of Footer -->

</div>
<!-- End of Content Wrapper -->
<script>
$('#smtpForm').submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "{{ route('save.smtp') }}",
        method: "POST",
        data: $(this).serialize(),

        success: function(res){
            toastr.success(res.message || "SMTP Saved Successfully");

            // optional redirect
            setTimeout(function(){
                window.location.href = "{{ route('dashboard') }}";
            }, 2000);
        },

        error: function(xhr){
            if(xhr.status === 422){
                let errors = xhr.responseJSON.errors;

                Object.keys(errors).forEach(function(key){
                    toastr.error(errors[key][0]);
                });
            } else {
                toastr.error("Something went wrong");
            }
        }
    });
});

// password toggle
function togglePass() {
    let input = document.getElementById('password');
    let icon = document.getElementById('eyeIcon');

    if (!input) return;

    if (input.type === "password") {
        input.type = "text";
        icon.innerHTML = "🙈";
    } else {
        input.type = "password";
        icon.innerHTML = "👁";
    }
}
</script>

@endsection
