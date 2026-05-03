@extends('main')

@section('dynamic_page')

<style>
    body {
        background: #f4f6f9;
    }

    .card-custom {
        border-radius: 15px;
        box-shadow: 0 10px 25px rgba(0,0,0,0.08);
        transition: 0.3s;
    }

    .card-custom:hover {
        transform: translateY(-3px);
    }

    .form-control, .form-select {
        border-radius: 10px;
        transition: 0.3s;
    }

    .form-control:focus, .form-select:focus {
        box-shadow: 0 0 10px rgba(0,123,255,0.2);
        border-color: #007bff;
    }

    .btn-custom {
        border-radius: 25px;
        padding: 8px 20px;
        transition: 0.3s;
    }

    .btn-custom:hover {
        transform: scale(1.05);
    }

    .upload-box {
        border: 2px dashed #ccc;
        padding: 25px;
        border-radius: 12px;
        text-align: center;
        cursor: pointer;
        transition: 0.3s;
    }

    .upload-box:hover {
        border-color: #007bff;
        background: #f8f9ff;
    }

    .fade-in {
        animation: fadeIn 0.6s ease-in-out;
    }

    @keyframes fadeIn {
        from {opacity:0; transform: translateY(10px);}
        to {opacity:1; transform: translateY(0);}
    }
</style>

<div class="container-fluid mt-4 px-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">📊 Attendance Roster</h3>
        <a href="{{ route('roster.view') }}" class="btn btn-primary btn-lg">View Roster</a>
    </div>

    <div class="row">

        <!-- Excel Upload -->
        <div class="col-lg-5 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body">

                    <h5 class="mb-3">📂 Upload Excel</h5>

                    <form method="POST" action="{{ route('roster.import') }}" enctype="multipart/form-data">
                        @csrf

                        <label class="upload-box w-100">
                            <input type="file" name="file" hidden required id="fileInput">
                            <span id="fileText">Click or drag file</span>
                        </label>

                        <button class="btn btn-success btn-custom mt-3 w-100">Upload</button>
                    </form>

                </div>
            </div>
        </div>

        <!-- Agent Form -->
        <div class="col-lg-7 mb-4">
            <div class="card card-custom h-100">
                <div class="card-body">

                    <h5 class="mb-3">➕ Add New Agent</h5>

                    <form method="POST" action="{{ route('agent.store') }}">
                        @csrf

                        <div class="row">

                            <div class="col-md-6 mb-3">
                                <input name="name" placeholder="Agent Name" class="form-control" required>
                            </div>

                            <div class="col-md-6 mb-3">
                                <select name="process_id" class="form-select">
                                    <option>Select Process</option>
                                    @foreach($processes as $p)
                                        <option value="{{ $p->id }}">{{ $p->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <select name="skill_id" class="form-select">
                                    <option>Select Skill</option>
                                    @foreach($skills as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <select name="shift_id" class="form-select">
                                    <option>Select Shift</option>
                                    @foreach($shifts as $s)
                                        <option value="{{ $s->id }}">{{ $s->name }}</option>
                                    @endforeach
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <select name="gender" class="form-select">
                                    <option>Select Gender</option>
                                    <option>Male</option>
                                    <option>Female</option>
                                </select>
                            </div>

                            <div class="col-md-6 mb-3">
                                <input name="address" placeholder="Address" class="form-control">
                            </div>

                        </div>

                        <button class="btn btn-primary btn-custom w-100">Add Agent</button>

                    </form>

                </div>
            </div>
        </div>

    </div>

</div>

<script>
    // File name show
    document.getElementById('fileInput').addEventListener('change', function(e) {
        let fileName = e.target.files[0].name;
        document.getElementById('fileText').innerText = fileName;
    });
</script>

@endsection