
/* ═══════════════════════════════════════
   STATE
═══════════════════════════════════════ */
// Agent Master: { id, name, process, skills, gender }
const masterAgents = [
  // Seed with sample DOP agents matching the reference image
  {id:1,name:'Anil Nayak',process:'DOP',skills:'DOP (Hindi/English)',gender:'Male'},
  {id:2,name:'Akash Raghav',process:'DOP',skills:'DOP (Hindi/English)',gender:'Male'},
  {id:3,name:'Vishakha Kumari',process:'DOP',skills:'DOP (Hindi/English)',gender:'Female'},
  {id:4,name:'Sunny Kumar',process:'DOP',skills:'DOP (Supervisor)',gender:'Male'},
  {id:5,name:'Rupam Chakma',process:'DOP',skills:'DOP (Assamese)',gender:'Male'},
  {id:6,name:'Shivangi',process:'DOP',skills:'DOP (Hindi/English)',gender:'Female'},
  {id:7,name:'Sonia Sen',process:'DOP',skills:'DOP (Hindi/English)',gender:'Female'},
  {id:8,name:'Deepak Rajput',process:'DOP',skills:'DOP (Marathi)',gender:'Male'},
  {id:9,name:'Salim Ansari',process:'DOP',skills:'DOP (Hindi/English)',gender:'Male'},
  {id:10,name:'Priyanka',process:'DOP',skills:'DOP (Hindi/English)',gender:'Female'},
  {id:11,name:'Neeraj Tyagi',process:'DOP',skills:'DOP (Hindi/English)',gender:'Male'},
  {id:12,name:'Arun Kumar',process:'DOP',skills:'DOP (Hindi/English)',gender:'Male'},
  {id:13,name:'Divya',process:'DOP',skills:'DOP (Hindi/English)',gender:'Female'},
  {id:14,name:'Puja',process:'DOP',skills:'DOP (Hindi/English)',gender:'Female'},
];
let nextMasterId = 15;

// Roster agents: { name, process, skills, gender, shift, wo, date }
const rosterAgents = [];
// cellOverrides[idx][colIdx] = 'WO'|'LWP'|'Leave'|'EXIT'|''
const cellOverrides = {};

let selSingleGender = '', selSingleShift = '';
let activeCell = null;
let activeMasterProcess = 'ALL';
let masterSearchVal = '';
let bulkSelectedIds = new Set();

const PROCESSES = ['DOP','Inbound Sales','Outbound Collections','Customer Support','Technical Helpdesk','Retention','Back Office'];
const SHIFTS = [{v:'08:00-17:00',l:'Morning'},{v:'09:00-18:00',l:'General'},{v:'11:00-20:00',l:'Afternoon'},{v:'22:00-06:00',l:'Night'},{v:'Split',l:'Split'}];

/* ═══════════════════════════════════════
   INIT
═══════════════════════════════════════ */
function init() {
  const today = new Date().toISOString().split('T')[0];
  document.getElementById('sDate').value = today;
  document.getElementById('bDate').value = today;
  populateProcessDropdowns();
  renderProcessSidebar();
  renderMasterTable();
}

function populateProcessDropdowns() {
  ['sProcess','bProcess'].forEach(id => {
    const sel = document.getElementById(id);
    sel.innerHTML = '<option value="" disabled selected>Select process</option>';
    PROCESSES.forEach(p => { const o = document.createElement('option'); o.value = o.textContent = p; sel.appendChild(o); });
  });
}

/* ═══════════════════════════════════════
   NAV
═══════════════════════════════════════ */
function showPage(id, el) {
  document.querySelectorAll('.page').forEach(p => p.classList.remove('active'));
  document.querySelectorAll('.ntab').forEach(t => t.classList.remove('active'));
  document.getElementById('page-' + id).classList.add('active');
  el.classList.add('active');
  if (id === 'roster') renderRoster();
  if (id === 'master') { renderProcessSidebar(); renderMasterTable(); }
}

/* ═══════════════════════════════════════
   AGENT MASTER
═══════════════════════════════════════ */
function renderProcessSidebar() {
  const list = document.getElementById('processList');
  const counts = {};
  masterAgents.forEach(a => counts[a.process] = (counts[a.process]||0) + 1);
  const total = masterAgents.length;
  let html = `<div class="proc-item ${activeMasterProcess==='ALL'?'active':''}" onclick="setMasterProcess('ALL',this)">
    <span class="proc-name">All Processes</span><span class="proc-count">${total}</span></div>`;
  PROCESSES.forEach(p => {
    const c = counts[p]||0;
    html += `<div class="proc-item ${activeMasterProcess===p?'active':''}" onclick="setMasterProcess('${p}',this)">
      <span class="proc-name">${p}</span><span class="proc-count">${c}</span></div>`;
  });
  list.innerHTML = html;
}
function setMasterProcess(p, el) {
  activeMasterProcess = p;
  document.querySelectorAll('.proc-item').forEach(i => i.classList.remove('active'));
  el.classList.add('active');
  document.getElementById('masterProcTitle').textContent = p === 'ALL' ? 'All Agents' : p;
  renderMasterTable();
}
function filterMasterTable(v) { masterSearchVal = v; renderMasterTable(); }
function renderMasterTable() {
  const wrap = document.getElementById('masterTableWrap');
  let list = masterAgents;
  if (activeMasterProcess !== 'ALL') list = list.filter(a => a.process === activeMasterProcess);
  if (masterSearchVal) {
    const q = masterSearchVal.toLowerCase();
    list = list.filter(a => a.name.toLowerCase().includes(q) || a.skills.toLowerCase().includes(q));
  }
  document.getElementById('masterProcSub').textContent = list.length + ' agent' + (list.length!==1?'s':'');
  if (!list.length) { wrap.innerHTML = '<div class="no-agents">No agents found.</div>'; return; }
  let html = `<table class="agent-table"><thead><tr>
    <th>#</th><th>Name</th><th>Process</th><th>Skills</th><th>Gender</th><th></th>
  </tr></thead><tbody>`;
  list.forEach((a,i) => {
    const gpill = a.gender==='Male'?'gm':a.gender==='Female'?'gf':'go';
    html += `<tr>
      <td style="color:var(--text3);font-size:11px">${i+1}</td>
      <td style="font-weight:500">${a.name}</td>
      <td><span class="badge bprocess">${a.process}</span></td>
      <td style="color:var(--text2)">${a.skills}</td>
      <td><span class="gender-pill ${gpill}">${a.gender}</span></td>
      <td><button class="btn btn-sec btn-sm btn-icon" onclick="deleteMasterAgent(${a.id})" title="Remove">
        <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6l-1 14H6L5 6"/><path d="M10 11v6"/><path d="M14 11v6"/></svg>
      </button></td>
    </tr>`;
  });
  html += '</tbody></table>';
  wrap.innerHTML = html;
}
function deleteMasterAgent(id) {
  const i = masterAgents.findIndex(a => a.id===id);
  if (i > -1) { masterAgents.splice(i,1); renderProcessSidebar(); renderMasterTable(); toast('Agent removed from master'); }
}
function openAddAgentModal() { 
  alert("hiii");
  document.getElementById('modalAddAgent').classList.add('show'); }
function closeModal(id) { document.getElementById(id).classList.remove('show'); }
function saveMasterAgent() {
  const name = document.getElementById('mName').value.trim();
  const process = document.getElementById('mProcess').value;
  const skills = document.getElementById('mSkills').value.trim();
  const gender = document.getElementById('mGender').value;
  if (!name||!process||!gender) { toast('Fill all required fields','err'); return; }
  masterAgents.push({id:nextMasterId++, name, process, skills:skills||'—', gender});
  closeModal('modalAddAgent');
  document.getElementById('mName').value=''; document.getElementById('mProcess').value='';
  document.getElementById('mSkills').value=''; document.getElementById('mGender').value='';
  renderProcessSidebar(); renderMasterTable();
  toast('✓ '+name+' added to Agent Master');
}

/* ═══════════════════════════════════════
   SINGLE ADD
═══════════════════════════════════════ */
function switchMode(m) {
  document.getElementById('singlePanel').classList.toggle('hide', m!=='single');
  document.getElementById('bulkPanel').classList.toggle('show', m==='bulk');
  document.getElementById('modeBtn-single').classList.toggle('active', m==='single');
  document.getElementById('modeBtn-bulk').classList.toggle('active', m==='bulk');
}
function setTog(stateKey, val, el) {
  if (stateKey==='sGender') selSingleGender=val;
  el.closest('.gender-row').querySelectorAll('.tog').forEach(t=>t.classList.remove('on'));
  el.classList.add('on');
}
function setSingleShift(v, el) {
  selSingleShift=v;
  document.getElementById('sShiftGrid').querySelectorAll('.scard').forEach(c=>c.classList.remove('on'));
  el.classList.add('on');
}
function changeN(id, d) {
  const el = document.getElementById(id);
  el.value = Math.max(0, Math.min(7, parseInt(el.value||0)+d));
}
function onSingleProcessChange() {
  // auto-populate skills hint if agent found in master
  const pv = document.getElementById('sProcess').value;
  const name = document.getElementById('sAgentName').value.trim();
  if (name) {
    const found = masterAgents.find(a=>a.name.toLowerCase()===name.toLowerCase()&&a.process===pv);
    if (found) { document.getElementById('sSkills').value=found.skills; setGenderByVal(found.gender); }
  }
}
function showAgentSuggest(q) {
  const box = document.getElementById('agentSuggest');
  if (!q||q.length<1) { box.style.display='none'; return; }
  const pv = document.getElementById('sProcess').value;
  let list = masterAgents.filter(a=>a.name.toLowerCase().includes(q.toLowerCase()));
  if (pv) list = list.filter(a=>a.process===pv);
  if (!list.length) { box.style.display='none'; return; }
  box.innerHTML = list.slice(0,8).map(a=>`<div class="picker-item" onclick="pickSuggestAgent(${a.id})" style="padding:8px 12px;cursor:pointer">
    <span style="font-weight:500">${a.name}</span>
    <span class="picker-meta">${a.process} · ${a.gender}</span>
  </div>`).join('');
  box.style.display='block';
}
function pickSuggestAgent(id) {
  const a = masterAgents.find(x=>x.id===id);
  if (!a) return;
  document.getElementById('sAgentName').value = a.name;
  document.getElementById('sProcess').value = a.process;
  document.getElementById('sSkills').value = a.skills;
  setGenderByVal(a.gender);
  document.getElementById('agentSuggest').style.display='none';
}
function setGenderByVal(v) {
  selSingleGender = v;
  document.querySelectorAll('#singlePanel .tog').forEach(t => {
    const matches = t.querySelector('input')?.value===v || t.textContent.trim()===v;
    t.classList.toggle('on', matches);
  });
}
function clearSingle() {
  document.getElementById('sAgentName').value='';
  document.getElementById('sProcess').value='';
  document.getElementById('sSkills').value='';
  document.getElementById('sWO').value=1;
  document.getElementById('sDate').value=new Date().toISOString().split('T')[0];
  document.querySelectorAll('#singlePanel .tog').forEach(t=>t.classList.remove('on'));
  document.querySelectorAll('#sShiftGrid .scard').forEach(c=>c.classList.remove('on'));
  selSingleGender=''; selSingleShift='';
}
function submitSingle() {
  const name=document.getElementById('sAgentName').value.trim();
  const process=document.getElementById('sProcess').value;
  const skills=document.getElementById('sSkills').value.trim();
  const wo=parseInt(document.getElementById('sWO').value);
  const date=document.getElementById('sDate').value;
  if (!name||!process||!selSingleGender||!selSingleShift) { toast('Please fill all required fields','err'); return; }
  addToRoster({name,process,skills:skills||'—',gender:selSingleGender,shift:selSingleShift,wo,date});
  toast('✓ '+name+' added to roster');
  clearSingle();
}

/* ═══════════════════════════════════════
   BULK ADD
═══════════════════════════════════════ */
function loadBulkAgents() {
  const p = document.getElementById('bProcess').value;
  bulkSelectedIds.clear();
  updateSelCount();
  renderPickerList(p, '');
  document.getElementById('bulkSearch').value='';
}
function renderPickerList(process, q) {
  const el = document.getElementById('pickerList');
  if (!process) { el.innerHTML='<div style="padding:2rem;text-align:center;color:var(--text3);font-size:13px">Select a process to see agents</div>'; return; }
  let list = masterAgents.filter(a=>a.process===process);
  // exclude already on roster
  const onRoster = new Set(rosterAgents.map(a=>a.name+'|'+a.process));
  if (q) { const lq=q.toLowerCase(); list=list.filter(a=>a.name.toLowerCase().includes(lq)||a.skills.toLowerCase().includes(lq)); }
  if (!list.length) { el.innerHTML='<div style="padding:2rem;text-align:center;color:var(--text3);font-size:13px">No agents found in this process</div>'; return; }
  el.innerHTML = list.map(a => {
    const sel = bulkSelectedIds.has(a.id);
    const inRoster = onRoster.has(a.name+'|'+a.process);
    return `<div class="picker-item ${sel?'sel':''} ${inRoster?'in-roster':''}" onclick="togglePickerAgent(${a.id})" id="pi-${a.id}">
      <input type="checkbox" ${sel?'checked':''} ${inRoster?'disabled':''} onclick="event.stopPropagation();togglePickerAgent(${a.id})"/>
      <span style="font-weight:${sel?'500':'400'}">${a.name}</span>
      ${inRoster?'<span style="font-size:11px;color:var(--teal-dk);background:var(--teal-lt);border-radius:8px;padding:1px 8px;margin-left:auto">On roster</span>':'<span class="picker-meta">'+a.gender+' · '+a.skills+'</span>'}
    </div>`;
  }).join('');
}
function togglePickerAgent(id) {
  const a = masterAgents.find(x=>x.id===id);
  if (!a) return;
  const onRoster = rosterAgents.some(r=>r.name===a.name&&r.process===a.process);
  if (onRoster) return;
  if (bulkSelectedIds.has(id)) bulkSelectedIds.delete(id);
  else bulkSelectedIds.add(id);
  updateSelCount();
  const p = document.getElementById('bProcess').value;
  renderPickerList(p, document.getElementById('bulkSearch').value);
}
function toggleSelectAll() {
  const p = document.getElementById('bProcess').value;
  if (!p) return;
  const available = masterAgents.filter(a=>a.process===p&&!rosterAgents.some(r=>r.name===a.name&&r.process===a.process));
  const allSel = available.every(a=>bulkSelectedIds.has(a.id));
  available.forEach(a=>{ if (allSel) bulkSelectedIds.delete(a.id); else bulkSelectedIds.add(a.id); });
  updateSelCount();
  renderPickerList(p, document.getElementById('bulkSearch').value);
}
function filterBulkPicker(q) {
  const p = document.getElementById('bProcess').value;
  renderPickerList(p, q);
}
function updateSelCount() {
  document.getElementById('selCount').textContent = bulkSelectedIds.size + ' selected';
}
function clearBulk() {
  document.getElementById('bProcess').value='';
  document.getElementById('bShift').value='';
  document.getElementById('bWO').value=1;
  document.getElementById('bDate').value=new Date().toISOString().split('T')[0];
  bulkSelectedIds.clear();
  updateSelCount();
  document.getElementById('pickerList').innerHTML='<div style="padding:2rem;text-align:center;color:var(--text3);font-size:13px">Select a process above to see available agents</div>';
  document.getElementById('bulkSearch').value='';
}
function submitBulk() {
  const shift = document.getElementById('bShift').value;
  const wo = parseInt(document.getElementById('bWO').value);
  const date = document.getElementById('bDate').value;
  if (!shift) { toast('Please select a shift','err'); return; }
  if (!bulkSelectedIds.size) { toast('No agents selected','err'); return; }
  let added=0;
  bulkSelectedIds.forEach(id=>{
    const a=masterAgents.find(x=>x.id===id);
    if (!a) return;
    if (rosterAgents.some(r=>r.name===a.name&&r.process===a.process)) return;
    addToRoster({name:a.name,process:a.process,skills:a.skills,gender:a.gender,shift,wo,date});
    added++;
  });
  toast('✓ '+added+' agent'+(added!==1?'s':'')+' added to roster','info');
  bulkSelectedIds.clear();
  updateSelCount();
  const p=document.getElementById('bProcess').value;
  renderPickerList(p,'');
}

/* ═══════════════════════════════════════
   SHARED ROSTER HELPERS
═══════════════════════════════════════ */
function addToRoster(agent) {
  const idx = rosterAgents.length;
  rosterAgents.push(agent);
  cellOverrides[idx] = {};
  updateRosterBadge();
}
function updateRosterBadge() {
  document.getElementById('rbadge').textContent = rosterAgents.length;
  document.getElementById('rosterSub').textContent =
    rosterAgents.length + ' agent'+(rosterAgents.length!==1?'s':'')+' on roster';
}

/* ═══════════════════════════════════════
   DATE COLUMNS
═══════════════════════════════════════ */
function getDateCols() {
  if (!rosterAgents.length) return [];
  const base = rosterAgents.reduce((mn,a)=>(!a.date||a.date>mn)?mn:a.date, rosterAgents[0].date||new Date().toISOString().split('T')[0]);
  const start=new Date(base||new Date());
  const DAYS=['Sunday','Monday','Tuesday','Wednesday','Thursday','Friday','Saturday'];
  const MON=['Jan','Feb','Mar','Apr','May','Jun','Jul','Aug','Sep','Oct','Nov','Dec'];
  return Array.from({length:7},(_,i)=>{
    const d=new Date(start); d.setDate(d.getDate()+i);
    return {label:`${String(d.getDate()).padStart(2,'0')}-${MON[d.getMonth()]}-${String(d.getFullYear()).slice(2)}`, day:DAYS[d.getDay()]};
  });
}
function getDefaultWO(count,total) {
  if (!count) return [];
  const step=Math.floor(total/count)||1;
  return Array.from({length:count},(_,i)=>Math.min(total-1,total-1-i*step));
}
function getCellVal(ai,ci,defaultWO) {
  const ov=cellOverrides[ai];
  if (ov&&ov[ci]!==undefined) return ov[ci];
  return defaultWO.includes(ci)?'WO':'';
}
function badgeHTML(v) {
  if (!v) return '';
  const c={WO:'bwo',LWP:'blwp',Leave:'bleave',EXIT:'bexit'};
  return `<span class="badge ${c[v]||''}">${v}</span>`;
}

/* ═══════════════════════════════════════
   ROSTER RENDER
═══════════════════════════════════════ */
function renderRoster() {
  const cont=document.getElementById('rosterContainer');
  if (!rosterAgents.length) {
    cont.innerHTML='<div class="empty"><svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5"><rect x="3" y="3" width="18" height="18" rx="2"/><line x1="3" y1="9" x2="21" y2="9"/><line x1="9" y1="21" x2="9" y2="9"/></svg><p>No agents on roster yet.</p></div>';
    return;
  }
  const cols=getDateCols();
  let html='<table class="rt"><thead><tr>';
  html+='<th>Agent Name</th><th>Process</th><th>Skills</th><th>Gender</th><th>Shift</th>';
  cols.forEach(c=>html+=`<th><div class="th-date">${c.label}</div><div class="th-day">${c.day}</div></th>`);
  html+='<th>WO</th></tr></thead><tbody>';
  rosterAgents.forEach((a,ai)=>{
    const dWO=getDefaultWO(a.wo,cols.length);
    let woCount=0;
    html+=`<tr><td>${a.name}</td><td><span class="badge bprocess">${a.process}</span></td>`;
    html+=`<td style="max-width:150px;white-space:normal;text-align:left;font-size:11px;line-height:1.5">${a.skills}</td>`;
    html+=`<td>${a.gender}</td><td style="font-family:var(--mono);font-size:11px">${a.shift}</td>`;
    cols.forEach((_,ci)=>{
      const v=getCellVal(ai,ci,dWO);
      if(v==='WO') woCount++;
      html+=`<td class="date-cell" data-ai="${ai}" data-ci="${ci}">${badgeHTML(v)}</td>`;
    });
    html+=`<td><span class="wo-ball">${woCount}</span></td></tr>`;
  });
  html+='</tbody></table>';
  cont.innerHTML=html;
  cont.querySelectorAll('.date-cell').forEach(td=>td.addEventListener('click',e=>openPop(e,td)));
}

/* ═══════════════════════════════════════
   CELL POPOVER
═══════════════════════════════════════ */
function openPop(e,td) {
  e.stopPropagation();
  activeCell={ai:+td.dataset.ai,ci:+td.dataset.ci};
  const pop=document.getElementById('cellPop');
  pop.style.display='block';
  const r=td.getBoundingClientRect();
  const pw=200,ph=215;
  let top=r.bottom+6+window.scrollY, left=r.left+window.scrollX;
  if (left+pw>window.innerWidth-8) left=Math.max(4,window.innerWidth-pw-8);
  if (top-window.scrollY+ph>window.innerHeight-8) top=r.top+window.scrollY-ph-6;
  pop.style.top=top+'px'; pop.style.left=left+'px';
}
function setCellVal(v) {
  if (!activeCell) return;
  cellOverrides[activeCell.ai][activeCell.ci]=v;
  closePop(); renderRoster();
  toast(v?'Marked as '+v:'Cell cleared');
}
function closePop(){ document.getElementById('cellPop').style.display='none'; activeCell=null; }
document.addEventListener('click',e=>{ if (!e.target.closest('#cellPop')&&!e.target.closest('.date-cell')) closePop(); });
document.addEventListener('keydown',e=>{ if(e.key==='Escape'){closePop(); closeModal('modalAddAgent');} });
document.addEventListener('click',e=>{ if (!e.target.closest('#agentSuggest')&&!e.target.closest('#sAgentName')) document.getElementById('agentSuggest').style.display='none'; });

/* ═══════════════════════════════════════
   EXCEL DOWNLOAD
═══════════════════════════════════════ */
function dlExcel() {
  if (!rosterAgents.length) { toast('No agents to export','err'); return; }
  const cols=getDateCols();
  const header=['Agent Name','Process','Skills','Gender','Shift Timing',...cols.map(c=>c.label+' ('+c.day+')'),'WO Count'];
  const rows=rosterAgents.map((a,ai)=>{
    const dWO=getDefaultWO(a.wo,cols.length); let wc=0;
    const dc=cols.map((_,ci)=>{ const v=getCellVal(ai,ci,dWO); if(v==='WO')wc++; return v; });
    return [a.name,a.process,a.skills,a.gender,a.shift,...dc,wc];
  });
  const wb=XLSX.utils.book_new();
  const ws=XLSX.utils.aoa_to_sheet([header,...rows]);
  ws['!cols']=[22,12,28,10,14,...cols.map(()=>14),7].map(w=>({wch:w}));
  ws['!rows']=[{hpt:26},...rows.map(()=>({hpt:18}))];
  XLSX.utils.book_append_sheet(wb,ws,'Roster');
  XLSX.writeFile(wb,'CallCenter_Roster.xlsx');
  toast('✓ Excel downloaded');
}

/* ═══════════════════════════════════════
   TOAST
═══════════════════════════════════════ */
function toast(msg, type) {
  const t=document.getElementById('toast');
  t.textContent=msg;
  t.className='show'+(type==='err'?' err':type==='info'?' info':'');
  setTimeout(()=>t.className='',2800);
}

init();