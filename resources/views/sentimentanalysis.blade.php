@extends('main')
<style>
    #dataTable_length{
        display:none;
    }
    #dataTable_filter{
        display:none;
    }
    .dataTables_paginate {
        display:none;
    }
    .dataTables_info{
        display:none;
    }
    .table-container {
        max-height: 350px;
        overflow: auto;
        border-radius: 8px;
        box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        background: #fff;
    }

    table {
        width: 100%;
        border-collapse: collapse;
        min-width: 1000px;
    }

    thead th {
        position: sticky;
        top: 0;
        background: #c54f85;
        color: #fff;
        padding: 10px 15px;
        font-weight: 600;
        text-align: left;
    }

    tbody td {
        padding: 12px 15px;
        border-bottom: 1px solid #ddd;
    }

    tbody tr:hover {
        background-color: #f0f8ff;
    }

    .status-pending {
        background: #ffeb3b;
        padding: 4px 8px;
        border-radius: 4px;
        color: #333;
        font-weight: 500;
    }

    .priority-high {
        background: #f44336;
        color: #fff;
        padding: 4px 8px;
        border-radius: 4px;
        font-weight: bold;
    }
    #audioModal table thead th {
    text-align: center;
}

.vertical-divider {
    position: absolute;
    top: 0;
    bottom: 0;
    left: 50%;
    width: 2px;
    background-color: #dee2e6;
}
</style>
@section('dynamic_page')
<div id="content-wrapper" class="d-flex flex-column">
    <div id="content">
        @include('layouts.topbar')
        <div class="container-fluid">
            <div class="card shadow ">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">{{__('List of call recordings')}}</h6>
                    <form method="GET" action="{{ route('sentimentanalysis') }}" class="d-flex align-items-center m-0">
                        From 
                        <input type="date" name="from_date" class="form-control form-control mx-1" value="{{ request('from_date') }}">
                        To 
                        <input type="date" name="to_date" class="form-control form-control mx-1" value="{{ request('to_date') }}">
                        <button type="submit" class="btn btn-primary">Search</button>
                       <button type="button" class="btn btn-secondary ml-2" onclick="resetFilters()">Reset</button>
                       <a href="{{ route('sentimentanalysis.export', [
                            'from_date' => request('from_date'),
                            'to_date' => request('to_date')
                        ]) }}" 
                        class="btn btn-success ml-2"> Excel
                        </a>
                    </form>
                    <a href="{{ url()->previous() }}" class="btn btn-success">
                        ← Back
                    </a>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th>#</th>
                                    <th>Recording ID</th>
                                    <th>Channel</th>
                                    <th>Server IP</th>
                                    <th>Start Time</th>
                                    <th>Duration</th>
                                    <th>Recording</th>
                                    <th>Action</th>
                                </tr>
                            </thead>

                            <tbody>
                                @forelse($data as $index => $item)
                                    <tr>
                                        <td>{{ $loop->iteration }}</td>

                                        <td>{{ $item['recording_id'] ?? '-' }}</td>

                                        <td>{{ $item['channel'] ?? '-' }}</td>

                                        <td>{{ $item['server_ip'] ?? '-' }}</td>

                                        <td>
                                            {{ !empty($item['start_time']) 
                                                ? \Carbon\Carbon::parse($item['start_time'])->format('d/m/Y H:i:s') 
                                                : '-' 
                                            }}
                                        </td>

                                        <td>
                                            {{ isset($item['length_in_min']) 
                                                ? number_format((float)$item['length_in_min'], 2) . ' min' 
                                                : '-' }}
                                        </td>

                                        <td>
                                            @if(!empty($item['location']))
                                                <audio controls style="width:200px;">
                                                    <source src="{{ $item['location'] }}" type="audio/mpeg">
                                                </audio>
                                            @else
                                                <span class="">No Audio</span>
                                            @endif
                                        </td>

                                        <td>

                                            {{-- Give Score --}}
                                            <button class="btn btn-sm btn-warning me-1"
                                                onclick="openScoreModal('{{ $item['recording_id'] ?? '' }}')"
                                                {{ empty($item['recording_id']) ? 'disabled' : '' }}>
                                                ⭐ Give Score
                                            </button>

                                            {{-- View Score --}}
                                            <button class="btn btn-sm btn-info"
                                                onclick="viewScore('{{ $item['recording_id'] ?? '' }}')"
                                                {{ empty($item['recording_id']) ? 'disabled' : '' }}>
                                                👁 View Score
                                            </button>

                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="8" class="text-center ">
                                            No recordings found
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>

                        <div class="d-flex justify-content-between align-items-center mt-3">

                            <div>
                                Showing page <b>{{ $current_page }}</b> of <b>{{ $last_page }}</b>
                            </div>

                            <div>

                                {{-- Previous --}}
                                @if($current_page > 1)
                                    <a href="?page={{ $current_page - 1 }}&from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" class="btn btn-sm btn-primary">
                                        ← Prev
                                    </a>
                                @endif

                                {{-- Page Numbers --}}
                                @for($i = 1; $i <= $last_page; $i++)
                                    <a href="?page={{ $i }}&from_date={{ request('from_date') }}&to_date={{ request('to_date') }}"
                                    class="btn btn-sm {{ $i == $current_page ? 'btn-dark' : 'btn-light' }}">
                                        {{ $i }}
                                    </a>
                                @endfor

                                {{-- Next --}}
                                @if($current_page < $last_page)
                                    <a href="?page={{ $current_page + 1 }}&from_date={{ request('from_date') }}&to_date={{ request('to_date') }}" class="btn btn-sm btn-primary">
                                        Next →
                                    </a>
                                @endif

                            </div>
                        </div>

                        <!-- QA Modal -->
                        <div class="modal fade" id="qaModal" tabindex="-1">
                            <div class="modal-dialog modal-lg modal-dialog-centered">
                                <div class="modal-content">

                                    <div class="modal-header bg-success text-white">
                                        <h5 class="modal-title">QA Evaluation</h5>
                                        <button type="button" class="close" data-dismiss="modal">
                                            <span>&times;</span>
                                        </button>
                                    </div>

                                    <div class="modal-body">

                                        <form id="qaForm">
                                            @csrf

                                            <input type="hidden" id="recording_id" name="recording_id">

                                            <div class="mb-3 text-center">
                                                <label>Select QA Score</label>
                                                <select name="qa_score" id="qa_score" class="form-control w-50 mx-auto">
                                                    <option value="">Choose Score</option>
                                                    <option value="5">⭐ 5</option>
                                                    <option value="4">⭐ 4</option>
                                                    <option value="3">⭐ 3</option>
                                                    <option value="2">⭐ 2</option>
                                                    <option value="1">⭐ 1</option>
                                                </select>
                                            </div>

                                            <div class="row">
                                                <div class="col-md-6 mb-2">
                                                    <label>Agent Tone(out of 5)</label>
                                                    <input type="number" name="agent_tone" class="form-control" min="1" max="10">
                                                </div>

                                                <div class="col-md-6 mb-2">
                                                    <label>Professionalism(out of 5)</label>
                                                    <input type="number" name="professionalism" class="form-control" min="1" max="10">
                                                </div>

                                                <div class="col-md-6 mb-2">
                                                    <label>Clarity(out of 5)</label>
                                                    <input type="number" name="clarity" class="form-control" min="1" max="10">
                                                </div>

                                                <div class="col-md-6 mb-2">
                                                    <label>Empathy(out of 5)</label>
                                                    <input type="number" name="empathy" class="form-control" min="1" max="10">
                                                </div>
                                            </div>

                                            <div class="text-center mt-3">
                                                <button type="submit" class="btn btn-primary">Submit Score</button>
                                            </div>

                                        </form>

                                    </div>

                                </div>
                            </div>
                        </div>

                        <div class="modal fade" id="viewScoreModal" tabindex="-1">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content">

            <div class="modal-header bg-info text-white">
                <h5 class="modal-title">Score Details</h5>
                <button type="button" class="close" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>

            <div class="modal-body">

                <div class="vertical-divider"></div>
                <div class="row">

                    <!-- AI Score -->
                    <div class="col-md-6 border-end">
                        <h5 class="">🤖 AI Score</h5>
                        <div id="aiScoreContent" class="p-3">
                            No data available
                        </div>
                    </div>

                    <!-- Manual Score -->
                    <div class="col-md-6">
                        <h5 class="text-right">🧑 Manual QA Score</h5>
                        <div id="manualScoreContent" class="p-3 text-right">
                            Loading...
                        </div>
                    </div>

                    <!-- Transcription -->
                    <div class="col-md-6">
                        <h5 class="text-left">📝 Transcription</h5>
                        <div id="transcriptContent" class="p-3 text-right">
                            Loading...
                        </div>
                    </div>


                </div>

            </div>

        </div>
    </div>
</div>
                    </div>
                </div>

                
            </div>
        </div>
    </div>
    @include('layouts.footer')
</div>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/js/toastr.min.js"></script>
<script>
   
function openScoreModal(recordingId)
{
    $('#recording_id').val(recordingId);
    $('#qaModal').modal('show');
}

$('#qaForm').submit(function (e) {

    e.preventDefault();

    let recordingId = $('#recording_id').val();
    let qaScore = $('#qa_score').val();

    if (!recordingId) {
        toastr.error("Recording ID missing");
        return;
    }

    if (!qaScore) {
        toastr.warning("Please select QA score");
        return;
    }

    let formData = $(this).serialize();

    $.ajax({
        url: "{{ url('save-qa-score-sa') }}",
        method: "POST",
        data: formData,

        success: function () {
            toastr.success("QA Score submitted successfully");
            $('#qaModal').modal('hide');
            location.reload();
        },

        error: function () {
            toastr.error("Failed to submit score");
        }
    });
});

function viewScore(recordingId)
{
    if (!recordingId) {
        toastr.error("Invalid recording ID");
        return;
    }

    $('#manualScoreContent').html("Loading...");
    $('#aiScoreContent').html("Loading...");

    $('#viewScoreModal').modal('show');

    //  MANUAL SCORE
    $.ajax({
        url: "/get-score/" + recordingId,
        method: "GET",
        success: function(res) {

            if (res.data) {

                let s = res.data;
                let stars = "⭐".repeat(s.qa_score || 0);

                let html = `
                    <p><b>Score:</b> ${stars || '-'}</p>
                    <p><b>Agent Tone:</b> ${s.agent_tone ?? '-'}</p>
                    <p><b>Professionalism:</b> ${s.professionalism ?? '-'}</p>
                    <p><b>Clarity:</b> ${s.clarity ?? '-'}</p>
                    <p><b>Empathy:</b> ${s.empathy ?? '-'}</p>
                `;

                $('#manualScoreContent').html(html);

            } else {
                $('#manualScoreContent').html("Please submit a score for this recording.");
            }
        }
    });

    function getCurrentPage() {
    const urlParams = new URLSearchParams(window.location.search);
    return urlParams.get('page') || 1;
    }
    let currentPage = getCurrentPage();
    //  AI SCORE (NEW)
    $.ajax({
        url: "/get-ai-score/" + recordingId + "?page=" + currentPage,
        method: "GET",

        success: function(res) {

            if (res.data) {

                let s = res.data;

                let html = `
                    <p><b>Overall Score:</b> ${s.overallScore_score ?? '-'}</p>
                    <p><b>Agent Tone:</b> ${s.agentTone ?? '-'}</p>
                    <p><b>Professionalism:</b> ${s.professionalism_score ?? '-'}</p>
                    <p><b>Clarity:</b> ${s.clarity_score ?? '-'}</p>
                    <p><b>Empathy:</b> ${s.empathy_score ?? '-'}</p>
                    <p><b>Resolution:</b> ${s.resolutionEffectiveness_score ?? '-'}</p>
                `;

                $('#aiScoreContent').html(html);
                 let transcriptHtml = `
                    <div style="text-align:left;">
                        ${s.transcript ?? 'No transcript available'}
                    </div>
                `;

                $('#transcriptContent').html(transcriptHtml);

            } else {
                $('#aiScoreContent').html(`
                    <div class="text-center ">
                        No data available
                    </div>
                `);
            }
        },

        error: function() {
            $('#aiScoreContent').html(`
                <div class="text-danger text-center">
                    Error loading AI data
                </div>
            `);
        }
    });
}

function resetFilters() {
    window.location.href = "{{ route('sentimentanalysis') }}"; 
}

function formatDate(dateStr) {
    const date = new Date(dateStr);

    const day = String(date.getDate()).padStart(2, '0');
    const month = String(date.getMonth() + 1).padStart(2, '0'); // Month is 0-indexed
    const year = date.getFullYear();

    const hours = String(date.getHours()).padStart(2, '0');
    const minutes = String(date.getMinutes()).padStart(2, '0');
    const seconds = String(date.getSeconds()).padStart(2, '0');

    return `${day}/${month}/${year} ${hours}:${minutes}:${seconds}`;
}
</script>
@endsection