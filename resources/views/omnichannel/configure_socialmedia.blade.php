@extends('main')

<style>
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
<div id="content">

@include('layouts.topbar')

<div class="container-fluid">

<div class="d-sm-flex align-items-center justify-content-between mb-4">
    <h1 class="h3 mb-0 text-gray-800">Configure Social Media</h1>
</div>

<div class="card shadow mb-4">
<div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">Configure Social Media</h6>
</div>

<div class="card card-modern p-4">

<!-- ✅ Tabs -->
<ul class="nav nav-tabs mb-4">
    <li class="nav-item">
        <a class="nav-link active" data-toggle="tab" href="#facebook"><i class="fab fa-facebook fa-lg me-1" aria-hidden="true"></i> Facebook</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#twitter"><i class="fab fa-twitter fa-lg me-1" aria-hidden="true"></i> Twitter</a>
    </li>
    <li class="nav-item">
        <a class="nav-link" data-toggle="tab" href="#instagram"><i class="fab fa-instagram fa-lg me-1" aria-hidden="true"></i> Instagram</a>
    </li>
</ul>

<div class="tab-content">

    <!-- FACEBOOK -->
    <div class="tab-pane fade show active" id="facebook">
        <form class="socialForm">
            @csrf
            <input type="hidden" name="platform" value="facebook">
            <input type="hidden" name="icon" value="fa-facebook">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Page URL</label>
                    <input type="text" name="url" class="form-control" value="{{ $socials->get('facebook') ? $socials->get('facebook')->url : '' }}" placeholder="Enter Facebook Page URL">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $socials->get('facebook') ? $socials->get('facebook')->email : '' }}" placeholder="Enter Email">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" value="{{ $socials->get('facebook') ? $socials->get('facebook')->password : '' }}" placeholder="Enter Password">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Access Token</label>
                    <input type="password" name="access_token" class="form-control" value="{{ $socials->get('facebook') ? $socials->get('facebook')->access_token : '' }}" placeholder="Enter Access Token">
                </div>


                <div class="col-md-12 text-end">
                    <button class="btn btn-primary btn-modern">Save</button>
                </div>
            </div>
        </form>
    </div>

    <!-- TWITTER -->
    <div class="tab-pane fade" id="twitter">
        <form class="socialForm">
            @csrf
            <input type="hidden" name="platform" value="twitter">
            <input type="hidden" name="icon" value="fa-twitter">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Profile URL</label>
                    <input type="text" name="url" class="form-control" value="{{ $socials->get('twitter') ? $socials->get('twitter')->url : '' }}" placeholder="Enter Twitter Profile URL">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $socials->get('twitter') ? $socials->get('twitter')->email : '' }}" placeholder="Enter Email">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" value="{{ $socials->get('twitter') ? $socials->get('twitter')->password : '' }}" placeholder="Enter Password">
                </div>

                <div class="col-md-12 text-end">
                    <button class="btn btn-info btn-modern">Save</button>
                </div>
            </div>
        </form>
    </div>

    <!-- INSTAGRAM -->
    <div class="tab-pane fade" id="instagram">
        <form class="socialForm">
            @csrf
            <input type="hidden" name="platform" value="instagram">
            <input type="hidden" name="icon" value="fa-instagram">

            <div class="row">
                <div class="col-md-6 mb-3">
                    <label>Profile URL</label>
                    <input type="text" name="url" class="form-control" value="{{ $socials->get('instagram') ? $socials->get('instagram')->url : '' }}" placeholder="Enter Instagram Profile URL">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Email</label>
                    <input type="email" name="email" class="form-control" value="{{ $socials->get('instagram') ? $socials->get('instagram')->email : '' }}" placeholder="Enter Email">
                </div>

                <div class="col-md-6 mb-3">
                    <label>Password</label>
                    <input type="password" name="password" class="form-control" value="{{ $socials->get('instagram') ? $socials->get('instagram')->password : '' }}" placeholder="Enter Password">
                </div>

                <div class="col-md-12 text-end">
                    <button class="btn btn-danger btn-modern">Save</button>
                </div>
            </div>
        </form>
    </div>

</div>

</div>
</div>

</div>
</div>

@include('layouts.footer')

</div>

<!--  AJAX -->
<script>
$(document).on('submit', '.socialForm', function(e){
    e.preventDefault();

    let form = $(this);

    $.ajax({
        url: "{{ route('save.social') }}",
        method: "POST",
        data: form.serialize(),

        success: function(res){
            toastr.success(res.message);
        },
        error: function(){
            toastr.error("Something went wrong");
        }
    });
});
</script>

@endsection