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

<div id="content-wrapper" class="d-flex flex-column">

```
<div id="content">

    @include('layouts.topbar')

    <div class="container-fluid">

        <!-- Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">Configure IMAP</h1>
        </div>

        <!-- Card -->
        <div class="card shadow mb-4">
            <div class="card-header py-3">
                <h6 class="m-0 font-weight-bold text-primary">IMAP Configuration</h6>
            </div>

            <div class="card card-modern p-4">

                <form id="imapForm">
                    @csrf

                    <div class="row">

                        <!-- Host -->
                        <div class="col-md-6 mb-3">
                            <label>IMAP Host</label>
                            <input type="text" name="imap_host" class="form-control"
                                   value="{{ $data['imap_host'] }}">
                        </div>

                        <!-- Port -->
                        <div class="col-md-6 mb-3">
                            <label>IMAP Port</label>
                            <input type="text" name="imap_port" class="form-control"
                                   value="{{ $data['imap_port'] }}">
                        </div>

                        <!-- Username -->
                        <div class="col-md-6 mb-3">
                            <label>User Email </label>
                            <input type="email" name="imap_username" class="form-control"
                                   value="{{ $data['imap_username'] }}">
                        </div>

                        <!-- Password -->
                        <div class="col-md-6 mb-3">
                            <label><span class="text-danger">App Password</span></label>

                            <div style="position: relative;">
                                <input type="password" id="password" name="imap_password"
                                       class="form-control pr-5"
                                       value="{{ $data['imap_password'] }}">

                                <span onclick="togglePass()"
                                      style="position:absolute; right:15px; top:50%; transform:translateY(-50%); cursor:pointer;"
                                      id="eyeIcon">
                                      👁
                                </span>
                            </div>
                        </div>

                        <!-- Encryption -->
                        <div class="col-md-6 mb-3">
                            <label>Encryption</label>
                            <select name="imap_encryption" class="form-control">
                                <option value="ssl" {{ $data['imap_encryption']=='ssl'?'selected':'' }}>SSL</option>
                                <option value="tls" {{ $data['imap_encryption']=='tls'?'selected':'' }}>TLS</option>
                            </select>
                        </div>

                        <!-- Hidden defaults -->
                        <input type="hidden" name="imap_protocol" value="imap">
                        <input type="hidden" name="imap_validate_cert" value="0">

                        <!-- Button -->
                        <div class="col-md-12 text-end">
                            <button type="submit" class="btn btn-primary btn-modern">
                                Save IMAP Configuration
                            </button>
                        </div>

                    </div>
                </form>

            </div>
        </div>

    </div>
</div>

@include('layouts.footer')
```

</div>

<script>
$('#imapForm').submit(function(e){
    e.preventDefault();

    $.ajax({
        url: "{{ route('save.imap') }}",
        method: "POST",
        data: $(this).serialize(),

        success: function(res){
            toastr.success(res.message || "IMAP Saved Successfully");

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

// Toggle password visibility
function togglePass() {
    let input = document.getElementById('password');
    let icon = document.getElementById('eyeIcon');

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
