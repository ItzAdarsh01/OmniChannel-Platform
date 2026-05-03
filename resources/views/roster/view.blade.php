@extends('main')

@section('dynamic_page')

<div class="container-fluid mt-4 px-4">

    <h4 class="mb-3">All Agents Roster</h4>

    <table class="table table-bordered table-hover">
        <thead class="table-dark">
            <tr>
                <th>Agent</th>
                <th>Shift</th>
                <th>Date</th>
                <th>Status</th>
            </tr>
        </thead>

        <tbody>

        @foreach($agents as $agent)

            @php
                $agentRosters = $rosters[$agent->id] ?? collect();
            @endphp

            <!-- ✅ If agent has roster -->
            @if($agentRosters->count() > 0)

                @foreach($agentRosters as $r)
                    <tr>
                        <td>{{ $agent->name }}</td>

                        <!-- Shift -->
                        <td>
                            <select class="shift-change form-select"
                                data-id="{{ $agent->id }}">
                                @foreach($shifts as $s)
                                    <option value="{{ $s->id }}"
                                        {{ $agent->shift_id == $s->id ? 'selected' : '' }}>
                                        {{ $s->name }}
                                    </option>
                                @endforeach
                            </select>
                        </td>

                        <td>{{ date('d/m/Y', strtotime($r->date)) }}</td>

                        <!-- Status -->
                        <td>
                            <select class="status-change form-select"
                                data-agent="{{ $agent->id }}"
                                data-date="{{ $r->date }}">
                                
                                <option value="P" {{ $r->status == 'P' ? 'selected' : '' }}>P</option>
                                <option value="WO" {{ $r->status == 'WO' ? 'selected' : '' }}>WO</option>
                                <option value="LWP" {{ $r->status == 'LWP' ? 'selected' : '' }}>LWP</option>
                                <option value="Leave" {{ $r->status == 'Leave' ? 'selected' : '' }}>Leave</option>
                            </select>
                        </td>
                    </tr>
                @endforeach

            @else

                <!-- ✅ If NO roster exists -->
                <tr>
                    <td>{{ $agent->name }}</td>

                    <!-- Shift -->
                    <td>
                        <select class="shift-change form-select"
                            data-id="{{ $agent->id }}">
                            @foreach($shifts as $s)
                                <option value="{{ $s->id }}"
                                    {{ $agent->shift_id == $s->id ? 'selected' : '' }}>
                                    {{ $s->name }}
                                </option>
                            @endforeach
                        </select>
                    </td>

                    <td>-</td>

                    <!-- Insert new status -->
                    <td>
                        <select class="status-change form-select"
                            data-agent="{{ $agent->id }}"
                            data-date="{{ date('Y-m-d') }}">
                            
                            <option value="P">P</option>
                            <option value="WO">WO</option>
                            <option value="LWP">LWP</option>
                            <option value="Leave">Leave</option>
                        </select>
                    </td>
                </tr>

            @endif

        @endforeach

        </tbody>
    </table>

</div>

<script>
$.ajaxSetup({
    headers: {
        'X-CSRF-TOKEN': '{{ csrf_token() }}'
    }
});

// ✅ Status insert/update
$(document).on('change', '.status-change', function(){
    let agent_id = $(this).data('agent');
    let date = $(this).data('date');
    let status = $(this).val();

    $.post("{{ route('roster.updateStatus') }}", {
        agent_id: agent_id,
        date: date,
        status: status
    });
});

// ✅ Shift update
$(document).on('change', '.shift-change', function(){
    let agent_id = $(this).data('id');
    let shift_id = $(this).val();

    $.post("{{ route('agent.updateShift') }}", {
        agent_id: agent_id,
        shift_id: shift_id
    });
});
</script>

@endsection