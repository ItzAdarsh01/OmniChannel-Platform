@extends('main')
<link href="{{asset('csss/roster.css')}}" rel="stylesheet">

@section('dynamic_page')
<div class="container-fluid mt-4 px-4">

    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h3 class="fw-bold">📊 Attendance Roster</h3>
        {{-- <a href="{{ route('roster.view') }}" class="btn btn-primary btn-lg">View Roster</a> --}}
    </div>

    <div class="row">
        
<nav class="navbar navbar-expand-lg navbar-dark new-nav rounded" style="width:100%; height:70px; margin: 0 30px;">
  {{-- <span class="brand">
    <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="#fff" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
    CC Roster Manager
  </span> --}}
  <div class="nav-tabs">
    <div class="ntab active" id="nt-master" onclick="showPage('master',this)">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
      Agent Master
    </div>
    <div class="ntab" id="nt-add" onclick="showPage('add',this)">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
      Add to Roster
    </div>
    <div class="ntab" id="nt-roster" onclick="showPage('roster',this)">
      <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
      Roster <span class="nbadge" id="rbadge">0</span>
    </div>
  </div>
</nav>

<!-- ══════════════════════════════════════
     PAGE 1 · AGENT MASTER
══════════════════════════════════════ -->
<div class="page active" id="page-master">
  <div class="ph align-items-center">
    <div><div class="ph-title">Agent Master</div><div class="ph-sub">Manage your process-wise agent directory</div></div>
    <div class="ph-actions">
      <button class="btn btn-pri" onclick="openAddAgentModal()">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><line x1="12" y1="5" x2="12" y2="19"/><line x1="5" y1="12" x2="19" y2="12"/></svg>
        Add Agent
      </button>
    </div>
  </div>

  <div class="master-layout">
    <!-- Process sidebar -->
    <div class="card card-sm">
      <div class="sec">Processes</div>
      <div class="process-list" id="processList"></div>
    </div>
    <!-- Agent list -->
    <div class="card card-sm">
      <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:14px">
        <div>
          <div style="font-size:15px;font-weight:600;color:var(--teal-dk)" id="masterProcTitle">All Agents</div>
          <div style="font-size:12px;color:var(--text3);margin-top:2px" id="masterProcSub"></div>
        </div>
        <div class="search-box">
          <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
          <input type="search" placeholder="Search agents…" oninput="filterMasterTable(this.value)" id="masterSearch"/>
        </div>
      </div>
      <div class="agent-table-wrap" id="masterTableWrap">
        <div class="no-agents">No agents yet. Click <strong>Add Agent</strong> to begin.</div>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════
     PAGE 2 · ADD TO ROSTER
══════════════════════════════════════ -->
<div class="page" id="page-add">
  <div class="ph">
    <div><div class="ph-title">Add to Roster</div><div class="ph-sub">Add a single agent or bulk-add a team for a shift</div></div>
  </div>

  <!-- Mode switcher -->
  <div class="mode-switcher">
    <button class="mode-btn active" id="modeBtn-single" onclick="switchMode('single')">Single Agent</button>
    <button class="mode-btn" id="modeBtn-bulk" onclick="switchMode('bulk')">Bulk Add</button>
  </div>

  <!-- ── SINGLE PANEL ── -->
  <div class="single-panel" id="singlePanel">
    <div class="card">
      <div style="font-size:15px;font-weight:600;color:var(--teal-dk);margin-bottom:2px">Single Agent Entry</div>
      <div style="font-size:13px;color:var(--text3);margin-bottom:1.25rem">Search from Agent Master or fill manually</div>

      <div class="sec">Agent details</div>
      <div class="grid2">
        <div class="field">
          <label class="fl">Agent name <span class="req">*</span></label>
          <div style="position:relative">
            <input type="text" id="sAgentName" placeholder="Type or pick from master…" oninput="showAgentSuggest(this.value)" autocomplete="off"/>
            <div id="agentSuggest" style="display:none;position:absolute;top:100%;left:0;right:0;background:#fff;border:1px solid var(--border);border-radius:0 0 var(--r) var(--r);box-shadow:0 4px 16px rgba(0,0,0,.12);z-index:50;max-height:200px;overflow-y:auto"></div>
          </div>
        </div>
        <div class="field">
          <label class="fl">Process <span class="req">*</span></label>
          <select id="sProcess" onchange="onSingleProcessChange()">
            <option value="" disabled selected>Select process</option>
          </select>
        </div>
        <div class="field">
          <label class="fl">Skills</label>
          <input type="text" id="sSkills" placeholder="e.g. DOP (Hindi/English)"/>
        </div>
      </div>

      <div class="field" style="margin-bottom:16px">
        <label class="fl">Gender <span class="req">*</span></label>
        <div class="gender-row">
          <label class="tog" onclick="setTog('sGender','Male',this)"><input type="radio" name="sgen">Male</label>
          <label class="tog" onclick="setTog('sGender','Female',this)"><input type="radio" name="sgen">Female</label>
          <label class="tog" onclick="setTog('sGender','Non-binary',this)"><input type="radio" name="sgen">Non-binary</label>
          <label class="tog" onclick="setTog('sGender','Other',this)"><input type="radio" name="sgen">Prefer not to say</label>
        </div>
      </div>

      <hr class="dv">
      <div class="sec">Schedule</div>
      <div class="field" style="margin-bottom:16px">
        <label class="fl">Shift timing <span class="req">*</span></label>
        <div class="scard-grid" id="sShiftGrid">
          <div class="scard" onclick="setSingleShift('08:00-17:00',this)"><div class="sname">Morning</div><div class="stime">08:00–17:00</div></div>
          <div class="scard" onclick="setSingleShift('09:00-18:00',this)"><div class="sname">General</div><div class="stime">09:00–18:00</div></div>
          <div class="scard" onclick="setSingleShift('11:00-20:00',this)"><div class="sname">Afternoon</div><div class="stime">11:00–20:00</div></div>
          <div class="scard" onclick="setSingleShift('22:00-06:00',this)"><div class="sname">Night</div><div class="stime">22:00–06:00</div></div>
          <div class="scard" onclick="setSingleShift('Split',this)"><div class="sname">Split</div><div class="stime">Flexible</div></div>
        </div>
      </div>

      <div class="grid3">
        <div class="field">
          <label class="fl">Week off count <span class="req">*</span></label>
          <div class="wo-row">
            <button class="stpr" onclick="changeN('sWO',-1)">−</button>
            <input type="number" id="sWO" value="1" min="0" max="7"/>
            <button class="stpr" onclick="changeN('sWO',1)">+</button>
            <span style="font-size:12px;color:var(--text3)">days/wk</span>
          </div>
        </div>
        <div class="field">
          <label class="fl">Roster start date</label>
          <input type="date" id="sDate"/>
        </div>
      </div>

      <hr class="dv">
      <div style="display:flex;gap:10px;justify-content:flex-end">
        <button class="btn btn-sec cancel" onclick="clearSingle()">Clear</button>
        <button class="btn btn-pri submit" onclick="submitSingle()">Add to Roster →</button>
      </div>
    </div>
  </div>

  <!-- ── BULK PANEL ── -->
  <div class="bulk-panel" id="bulkPanel">
    <div class="card">
      <div style="font-size:15px;font-weight:600;color:var(--teal-dk);margin-bottom:2px">Bulk Add Agents</div>
      <div style="font-size:13px;color:var(--text3);margin-bottom:1.25rem">Pick a process & shift, then select agents from the master list</div>

      <div class="sec">Filter agents</div>
      <div class="grid2" style="margin-bottom:20px">
        <div class="field">
          <label class="fl">Process <span class="req">*</span></label>
          <select id="bProcess" onchange="loadBulkAgents()">
            <option value="" disabled selected>Select process</option>
          </select>
        </div>
        <div class="field">
          <label class="fl">Shift timing <span class="req">*</span></label>
          <select id="bShift">
            <option value="" disabled selected>Select shift</option>
            <option value="08:00-17:00">Morning (08:00–17:00)</option>
            <option value="09:00-18:00">General (09:00–18:00)</option>
            <option value="11:00-20:00">Afternoon (11:00–20:00)</option>
            <option value="22:00-06:00">Night (22:00–06:00)</option>
            <option value="Split">Split / Flexible</option>
          </select>
        </div>
        <div class="field">
          <label class="fl">Roster start date</label>
          <input type="date" id="bDate"/>
        </div>
        <div class="field">
          <label class="fl">Week off count (applied to all)</label>
          <div class="wo-row">
            <button class="stpr" onclick="changeN('bWO',-1)">−</button>
            <input type="number" id="bWO" value="1" min="0" max="7"/>
            <button class="stpr" onclick="changeN('bWO',1)">+</button>
            <span style="font-size:12px;color:var(--text3)">days/wk</span>
          </div>
        </div>
      </div>

      <div class="sec">Select agents</div>
      <div class="agent-picker">
        <div class="picker-header">
          <div style="position:relative;flex:1">
            <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" style="position:absolute;left:8px;top:50%;transform:translateY(-50%);color:var(--text3)"><circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/></svg>
            <input type="search" style="padding-left:30px" placeholder="Search agents in this process…" oninput="filterBulkPicker(this.value)" id="bulkSearch"/>
          </div>
          <button class="sel-all-btn" onclick="toggleSelectAll()">Select all</button>
          <span class="sel-count" id="selCount">0 selected</span>
        </div>
        <div class="picker-list" id="pickerList">
          <div style="padding:2rem;text-align:center;color:var(--text3);font-size:13px">Select a process above to see available agents</div>
        </div>
      </div>

      <div style="display:flex;gap:10px;justify-content:flex-end;margin-top:1.25rem">
        <button class="btn btn-sec cancel" onclick="clearBulk()">Clear</button>
        <button class="btn btn-pri submit" onclick="submitBulk()">
          <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
          Add Selected to Roster
        </button>
      </div>
    </div>
  </div>
</div>

<!-- ══════════════════════════════════════
     PAGE 3 · ROSTER
══════════════════════════════════════ -->
<div class="page" id="page-roster">
  <div class="ph">
    <div>
      <div class="ph-title">Agent Roster</div>
      <div class="ph-sub" id="rosterSub">No agents on roster</div>
    </div>
    <div class="ph-actions">
      <div class="legend">
        <div class="leg"><div class="leg-dot" style="background:var(--wo)"></div>WO</div>
        <div class="leg"><div class="leg-dot" style="background:var(--lwp)"></div>LWP</div>
        <div class="leg"><div class="leg-dot" style="background:var(--leave)"></div>Leave</div>
        <div class="leg"><div class="leg-dot" style="background:var(--exit)"></div>EXIT</div>
      </div>
      <button class="btn btn-pri" onclick="dlExcel()">
        <svg width="13" height="13" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
        Download Excel
      </button>
    </div>
  </div>
  <div class="edit-hint">
    <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M11 4H4a2 2 0 0 0-2 2v14a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2v-7"/><path d="M18.5 2.5a2.121 2.121 0 0 1 3 3L12 15l-4 1 1-4 9.5-9.5z"/></svg>
    Click any date cell to mark WO · LWP · Leave · EXIT
  </div>
  <div class="tbl-wrap">
    <div id="rosterContainer">
      <div class="empty">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg>
        <p>No agents on roster yet.</p>
      </div>
    </div>
  </div>
</div>
<style>
    .ab-modal{max-width:400px; z-index: 9; top: 50%;left: 50%;transform: translate(-50%, -50%); opacity: 1;background: #fff; display: block; height: auto;}
</style>
<!-- ══ MODALS ══ -->
<!-- Add Agent to Master -->
<div class="modal-overlay" id="modalAddAgent">
  <div class="modal ab-modal">
    <h3>Add Agent to Master</h3>
    <p class="msub">This agent will be saved in the Agent Master and can be added to rosters</p>
    <div class="grid2">
      <div class="field">
        <label class="fl">Full name <span class="req">*</span></label>
        <input type="text" id="mName" placeholder="e.g. Priya Sharma"/>
      </div>
      <div class="field">
        <label class="fl">Process <span class="req">*</span></label>
        <select id="mProcess">
          <option value="" disabled selected>Select process</option>
          <option>DOP</option><option>Inbound Sales</option><option>Outbound Collections</option>
          <option>Customer Support</option><option>Technical Helpdesk</option>
          <option>Retention</option><option>Back Office</option>
        </select>
      </div>
      <div class="field">
        <label class="fl">Skills</label>
        <input type="text" id="mSkills" placeholder="e.g. DOP (Hindi/English)"/>
      </div>
      <div class="field">
        <label class="fl">Gender <span class="req">*</span></label>
        <select id="mGender">
          <option value="" disabled selected>Select</option>
          <option>Male</option><option>Female</option><option>Non-binary</option><option>Other</option>
        </select>
      </div>
    </div>
    <div class="modal-actions">
      <button class="btn btn-sec cancel" onclick="closeModal('modalAddAgent')">Cancel</button>
      <button class="btn btn-pri submit" onclick="saveMasterAgent()">Save Agent</button>
    </div>
  </div>
</div>

<!-- Cell popover -->
<div class="cpop" id="cellPop">
  <div class="cpop-title">Mark cell as</div>
  <div class="cpop-opt" onclick="setCellVal('WO')"><div class="cswatch" style="background:var(--wo)"></div>WO — Week Off</div>
  <div class="cpop-opt" onclick="setCellVal('LWP')"><div class="cswatch" style="background:var(--lwp)"></div>LWP — Leave Without Pay</div>
  <div class="cpop-opt" onclick="setCellVal('Leave')"><div class="cswatch" style="background:var(--leave)"></div>Leave</div>
  <div class="cpop-opt" onclick="setCellVal('EXIT')"><div class="cswatch" style="background:var(--exit)"></div>EXIT</div>
  <div class="cpop-opt cpop-clear" onclick="setCellVal('')">✕ &nbsp;Clear cell</div>
</div>

<div id="toast"></div>
    </div>

</div>
<script src="https://cdnjs.cloudflare.com/ajax/libs/xlsx/0.18.5/xlsx.full.min.js"></script>
<script>
    let processes = @json($processes);
</script>
<script src="{{ asset('jss/roster.js') }}"></script>

@endsection