@extends('main')

@section('dynamic_page')

<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">

        @include('layouts.topbar')
        
        <div class="container-fluid">
            <div class="d-sm-flex align-items-center justify-content-between mb-4">
                <h1 class="h3 mb-0 text-gray-800">{{__('messages.Social Media')}}</h1>

            </div>

        <!-- Tab buttons -->
           <div class="container">
            <ul class="nav nav-pills nav-justified mb-3" id="socialMediaTabs" role="tablist">
                <li class="nav-item">
                    <a class="nav-link active" id="twitter-tab" data-toggle="pill" href="#twitter-form" role="tab">
                        <i class="fab fa-twitter"></i> {{__('messages.X')}}
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="facebook-tab" data-toggle="pill" href="#facebook-form" role="tab">
                        <i class="fab fa-facebook-f"></i>{{__('messages.Facebook')}} 
                    </a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" id="whatsapp-tab" data-toggle="pill" href="#whatsapp-form" role="tab">
                        <i class="fab fa-whatsapp"></i> {{__('messages.WhatsApp')}}
                    </a>
                </li>
            </ul>
        </div>

            <!-- Tab content -->
            <div class="tab-content" id="socialMediaTabsContent">

                <!-- Twitter Form -->
                <div class="tab-pane fade show active" id="twitter-form" role="tabpanel">
                    <form id="getTwitterFormDetails">
                        @csrf
                        <div class="form-group">
                            <label>{{__('messages.Bearer Token')}}</label>
                            <input type="text" name="bearer_token" class="form-control" value="{{$twitterdetails->bearer_token_twitter ?? ''}}">
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Access Token')}}</label>
                            <input type="text" name="access_token" class="form-control" value="{{$twitterdetails->access_token ?? ''}}">
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Access Token Secret')}}</label>
                            <input type="text" name="access_token_secret" class="form-control" value="{{ $twitterdetails->access_token_secret ?? '' }}" >
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.API Key')}}</label>
                            <input type="text" name="api_key" class="form-control" value="{{ $twitterdetails->api_key ?? '' }}">
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.API Key Secret')}}</label>
                            <input type="text" name="api_key_secret" class="form-control" value="{{ $twitterdetails->api_key_secret ?? '' }}" >
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Username')}}</label>
                            <input type="text" name="username" class="form-control" value="{{ $twitterdetails->username ?? '' }}" >
                        </div>

                        <button type="submit" class="btn btn-primary">{{__('messages.Save X Details')}}</button>
                    </form>
                </div>

                <!-- Facebook Form -->
                <div class="tab-pane fade" id="facebook-form" role="tabpanel">
                    <form id="getFacebookFormDetails">
                        @csrf
                        <div class="form-group">
                            <label>{{__('messages.App ID')}}</label>
                            <input type="text" name="app_id" class="form-control" value="{{$facebookdetails->app_id ?? ''}}">
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.App Secret')}}</label>
                            <input type="text" name="app_secret" class="form-control" value="{{$facebookdetails->app_secret ?? ''}}" >
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Threads App Id')}}</label>
                            <input type="text" name="threads_app_id" class="form-control" value="{{$facebookdetails->threads_app_id ?? ''}}">
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Threads App Secret')}}</label>
                            <input type="text" name="threads_app_secret" class="form-control" value="{{$facebookdetails->threads_app_secret ?? ''}}">
                        </div>

                        <button type="submit" class="btn btn-primary">{{__('messages.Save Facebook Details')}}</button>
                    </form>
                </div>

                <!-- WhatsApp Form -->
                <div class="tab-pane fade" id="whatsapp-form" role="tabpanel">
                    <form id="getWhatsAppFormDetails">
                        @csrf
                        <div class="form-group">
                            <label>{{__('messages.API Provider')}}</label>
                            <select name="api_provider" class="form-control">
                                <option value="">Select Provider</option>
                                <option value ="1" selected>WhatsApp Cloud</option>
                            </select>
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Phone Number')}}</label>
                            <input type="text" name="phone_number" class="form-control" value="{{$whatsappdetails->phone_number ?? ''}}" >
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Phone Number ID')}}</label>
                            <input type="text" name="phone_number_id" class="form-control" value="{{$whatsappdetails->phone_number_id ?? ''}}">
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.Business Account ID')}}</label>
                            <input type="text" name="business_account_id" class="form-control" value="{{$whatsappdetails->business_account_id ?? ''}}">
                        </div>
                        <div class="form-group">
                            <label>{{__('messages.API Key')}}</label>
                            <input type="text" name="api_key" class="form-control" value="{{$whatsappdetails->api_key ?? ''}}" >
                        </div>
                        
                        <button type="submit" class="btn btn-primary">{{__('messages.Save WhatsApp Details')}}</button>
                    </form>
                </div>

            </div>
        
            
        </div>
    </div>
    @include('layouts.footer')
</div>

@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const twitterForm = document.getElementById('getTwitterFormDetails');
    if (twitterForm) {
        twitterForm.addEventListener('submit', function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            fetch('/api/get_twitter_form_details', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            })
            .then(response => response.json())
            .then(data => {
                alert(data.message);
                window.location.reload();
            })
            .catch(error => console.error('Error:', error));
        });
    } else {
        console.warn("Twitter form not found!");
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const facebookForm = document.getElementById('getFacebookFormDetails');
    if (facebookForm) {
        facebookForm.addEventListener('submit', function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            fetch('/api/get_facebook_form_details', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            })
            .then(response => response.json())
            .then(data => {
                if(data.success == true){
                alert(data.message);
                window.location.reload();
                }
                else{
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    } else {
        console.warn("Facebook Form not found!");
    }
});

document.addEventListener('DOMContentLoaded', function() {
    const whatsappForm = document.getElementById('getWhatsAppFormDetails');
    if (whatsappForm) {
        whatsappForm.addEventListener('submit', function(event) {
            event.preventDefault();
            var formData = new FormData(this);
            fetch('/api/get_whatsapp_form_details', {
                method: 'POST',
                body: formData,
                headers: {
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
                }
            })
            .then(response => response.json())
            .then(data => {
                 if(data.success == true){
                alert(data.message);
                window.location.reload();
                }
                else{
                    alert(data.message);
                }
            })
            .catch(error => console.error('Error:', error));
        });
    } else {
        console.warn("Whats App form not found!");
    }
});
</script>
@endsection

