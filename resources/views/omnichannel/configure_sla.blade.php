@extends('main')

@section('dynamic_page')

<div class="container-fluid">
    @include('layouts.topbar')

    <h3>SLA Master</h3>

    <!-- FORM -->
    <div class="card p-4 mb-4">
        <form id="slaForm">
            @csrf
            <input type="hidden" name="id" id="sla_id">

            <div class="row">
                <div class="col-md-5">
                    <label>SLA Name</label>
                    <input type="text" name="name" id="name" class="form-control" required>
                </div>

                <div class="col-md-5">
                    <label>SLA Time (Hours)</label>
                    <input type="number" name="sla_time" id="sla_time" class="form-control" required>
                </div>

                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Save</button>
                </div>
            </div>
        </form>
    </div>

    <!-- TABLE -->
    <div class="card p-3">
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Sr</th>
                    <th>Name</th>
                    <th>SLA Time</th>
                    <th>Action</th>
                </tr>
            </thead>

            <tbody id="slaTable">
                @foreach($slas as $key => $sla)
                <tr>
                    <td>{{ $key+1 }}</td>
                    <td>{{ $sla->name }}</td>
                    <td>{{ $sla->sla_time }} hrs</td>
                    <td>
                        <button class="btn btn-warning btn-sm editBtn"
                            data-id="{{ $sla->id }}"
                            data-name="{{ $sla->name }}"
                            data-time="{{ $sla->sla_time }}">
                            Edit
                        </button>

                        <button class="btn btn-danger btn-sm deleteBtn"
                            data-id="{{ $sla->id }}">
                            Delete
                        </button>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

</div>

<!-- EDIT MODAL -->
<div class="modal fade" id="editModal">
    <div class="modal-dialog">
        <div class="modal-content">

            <div class="modal-header">
                <h5>Edit SLA</h5>
            </div>

            <div class="modal-body">
                <input type="hidden" id="edit_id">

                <label>Name</label>
                <input type="text" id="edit_name" class="form-control mb-2">

                <label>SLA Time</label>
                <input type="number" id="edit_time" class="form-control">
            </div>

            <div class="modal-footer">
                <button class="btn btn-primary" id="updateBtn">Update</button>
            </div>

        </div>
    </div>
</div>

<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).ready(function(){

    // SAVE
    $('#slaForm').submit(function(e){
        e.preventDefault();

        $.post("/save-sla", $(this).serialize(), function(){
            alert("Saved");
            $('#slaForm')[0].reset();
            loadTable();
        });
    });

    // LOAD TABLE
    function loadTable(){
        $.get("/dashboard/configuresla", function(res){

            let html = '';

            res.slas.forEach((sla, i) => {
                html += `
                <tr>
                    <td>${i+1}</td>
                    <td>${sla.name}</td>
                    <td>${sla.sla_time} hrs</td>
                    <td>
                        <button class="btn btn-warning btn-sm editBtn"
                            data-id="${sla.id}"
                            data-name="${sla.name}"
                            data-time="${sla.sla_time}">
                            Edit
                        </button>

                        <button class="btn btn-danger btn-sm deleteBtn"
                            data-id="${sla.id}">
                            Delete
                        </button>
                    </td>
                </tr>`;
            });

            $('#slaTable').html(html);
        });
    }

    // EDIT OPEN
    $(document).on('click', '.editBtn', function(){
        $('#edit_id').val($(this).data('id'));
        $('#edit_name').val($(this).data('name'));
        $('#edit_time').val($(this).data('time'));

        $('#editModal').modal('show');
    });

    // UPDATE
    $('#updateBtn').click(function(){

        $.post("/save-sla", {
            _token: '{{ csrf_token() }}',
            id: $('#edit_id').val(),
            name: $('#edit_name').val(),
            sla_time: $('#edit_time').val()
        }, function(){
            alert("Updated Successfully");
            $('#editModal').modal('hide');
            loadTable();
        });

    });

    // DELETE
    $(document).on('click', '.deleteBtn', function(){

        if(!confirm("Delete this SLA?")) return;

        $.post("/delete-sla", {
            _token: '{{ csrf_token() }}',
            id: $(this).data('id')
        }, function(){
            alert("Deleted Successfully");
            loadTable();
        });

    });

});
</script>

@endsection