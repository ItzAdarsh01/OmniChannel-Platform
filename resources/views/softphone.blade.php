<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<title>CRM Softphone — VICIDial WebRTC</title>

<!-- JsSIP for SIP over WebSocket/WebRTC -->
<script src="https://jssip.net/download/releases/jssip-3.10.0.min.js"></script>

<style>
  @import url('https://fonts.googleapis.com/css2?family=IBM+Plex+Mono:wght@400;500;600&family=IBM+Plex+Sans:wght@300;400;500;600&display=swap');

  :root {
    --bg:        #0d0f14;
    --surface:   #13161e;
    --surface2:  #1a1e2a;
    --border:    #252a38;
    --accent:    #00e5a0;
    --accent2:   #0090ff;
    --danger:    #ff4b6e;
    --warn:      #ffb731;
    --text:      #e8ecf4;
    --muted:     #5a6278;
    --mono:      'IBM Plex Mono', monospace;
    --sans:      'IBM Plex Sans', sans-serif;
  }

  *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }

  body {
    background: var(--bg);
    color: var(--text);
    font-family: var(--sans);
    min-height: 100vh;
    display: flex;
    align-items: center;
    justify-content: center;
    padding: 20px;
  }

  /* ── PHONE SHELL ── */
  .phone {
    width: 340px;
    background: var(--surface);
    border: 1px solid var(--border);
    border-radius: 20px;
    overflow: hidden;
    box-shadow: 0 32px 80px rgba(0,0,0,.6), 0 0 0 1px rgba(255,255,255,.04) inset;
    position: relative;
  }

  /* ── CONFIG PANEL (hidden by default) ── */
  .config-panel {
    display: none;
    padding: 20px;
    border-bottom: 1px solid var(--border);
    background: var(--surface2);
    gap: 10px;
    flex-direction: column;
  }
  .config-panel.open { display: flex; }
  .config-panel h3 {
    font-family: var(--mono);
    font-size: 11px;
    text-transform: uppercase;
    letter-spacing: 2px;
    color: var(--accent);
    margin-bottom: 4px;
  }
  .cfg-row { display: flex; gap: 8px; align-items: center; }
  .cfg-row label { font-size: 11px; color: var(--muted); width: 80px; flex-shrink: 0; font-family: var(--mono); }
  .cfg-row input {
    flex: 1;
    background: var(--bg);
    border: 1px solid var(--border);
    color: var(--text);
    font-family: var(--mono);
    font-size: 12px;
    padding: 6px 10px;
    border-radius: 6px;
    outline: none;
    transition: border-color .2s;
  }
  .cfg-row input:focus { border-color: var(--accent2); }
  .btn-connect {
    margin-top: 4px;
    background: var(--accent2);
    color: #fff;
    border: none;
    border-radius: 8px;
    padding: 9px;
    font-family: var(--mono);
    font-size: 12px;
    font-weight: 600;
    cursor: pointer;
    transition: opacity .2s;
  }
  .btn-connect:hover { opacity: .85; }
  .btn-connect.danger { background: var(--danger); }

  /* ── STATUS BAR ── */
  .status-bar {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 14px 18px 10px;
    border-bottom: 1px solid var(--border);
  }
  .status-left { display: flex; align-items: center; gap: 8px; }
  .dot {
    width: 8px; height: 8px;
    border-radius: 50%;
    background: var(--muted);
    transition: background .3s;
    flex-shrink: 0;
  }
  .dot.registered  { background: var(--accent); box-shadow: 0 0 8px var(--accent); }
  .dot.ringing     { background: var(--warn); animation: pulse 1s infinite; }
  .dot.incall      { background: var(--accent2); box-shadow: 0 0 8px var(--accent2); animation: pulse 2s infinite; }
  .dot.error       { background: var(--danger); }
  @keyframes pulse {
    0%,100% { opacity: 1; }
    50% { opacity: .3; }
  }
  .status-text { font-family: var(--mono); font-size: 11px; color: var(--muted); }
  .btn-settings {
    background: none; border: 1px solid var(--border);
    color: var(--muted); border-radius: 6px;
    width: 28px; height: 28px;
    display: flex; align-items: center; justify-content: center;
    cursor: pointer; transition: all .2s; font-size: 14px;
  }
  .btn-settings:hover { border-color: var(--accent2); color: var(--accent2); }

  /* ── DISPLAY ── */
  .display {
    padding: 18px 20px 10px;
    min-height: 80px;
    display: flex;
    flex-direction: column;
    justify-content: flex-end;
  }
  .caller-info {
    font-size: 11px;
    color: var(--muted);
    font-family: var(--mono);
    height: 16px;
    margin-bottom: 4px;
    overflow: hidden;
    text-overflow: ellipsis;
    white-space: nowrap;
  }
  .number-field {
    font-family: var(--mono);
    font-size: 28px;
    font-weight: 500;
    color: var(--text);
    letter-spacing: 2px;
    min-height: 38px;
    word-break: break-all;
    line-height: 1.2;
  }
  .number-field.placeholder { color: var(--muted); font-size: 16px; padding-top: 8px; }
  .timer {
    font-family: var(--mono);
    font-size: 13px;
    color: var(--accent2);
    margin-top: 4px;
    height: 18px;
  }

  /* ── KEYPAD ── */
  .keypad {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    padding: 14px 20px;
  }
  .key {
    background: var(--surface2);
    border: 1px solid var(--border);
    color: var(--text);
    border-radius: 12px;
    height: 58px;
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    user-select: none;
    transition: background .1s, transform .1s, border-color .15s;
    position: relative;
    overflow: hidden;
  }
  .key:active, .key.pressed {
    background: var(--border);
    transform: scale(.94);
  }
  .key:hover { border-color: rgba(255,255,255,.12); }
  .key .digit {
    font-family: var(--mono);
    font-size: 20px;
    font-weight: 600;
    line-height: 1;
  }
  .key .letters {
    font-size: 8px;
    letter-spacing: 1.5px;
    color: var(--muted);
    margin-top: 2px;
    font-family: var(--mono);
  }
  .key.special .digit { font-size: 22px; color: var(--muted); }

  /* ── ACTION BUTTONS ── */
  .actions {
    display: grid;
    grid-template-columns: repeat(3, 1fr);
    gap: 8px;
    padding: 4px 20px 20px;
  }
  .action-btn {
    border: none;
    border-radius: 12px;
    height: 54px;
    display: flex;
    align-items: center;
    justify-content: center;
    cursor: pointer;
    font-size: 20px;
    transition: transform .1s, opacity .2s, box-shadow .2s;
    position: relative;
  }
  .action-btn:active { transform: scale(.92); }
  .action-btn:disabled { opacity: .28; cursor: default; }

  .btn-call {
    background: linear-gradient(135deg, #00e5a0, #00b87a);
    box-shadow: 0 6px 20px rgba(0,229,160,.25);
    grid-column: 2;
  }
  .btn-call:hover:not(:disabled) { box-shadow: 0 8px 28px rgba(0,229,160,.4); }

  .btn-hangup {
    background: linear-gradient(135deg, #ff4b6e, #cc2244);
    box-shadow: 0 6px 20px rgba(255,75,110,.25);
    grid-column: 2;
  }
  .btn-hangup:hover:not(:disabled) { box-shadow: 0 8px 28px rgba(255,75,110,.4); }

  .btn-mute {
    background: var(--surface2);
    border: 1px solid var(--border);
    color: var(--text);
    grid-column: 1;
  }
  .btn-mute.active { background: var(--warn); color: #000; border-color: var(--warn); }

  .btn-hold {
    background: var(--surface2);
    border: 1px solid var(--border);
    color: var(--text);
    grid-column: 3;
  }
  .btn-hold.active { background: var(--accent2); color: #fff; border-color: var(--accent2); }

  .btn-backspace {
    background: var(--surface2);
    border: 1px solid var(--border);
    color: var(--muted);
    grid-column: 3;
  }
  .btn-backspace:hover:not(:disabled) { color: var(--danger); border-color: var(--danger); }

  /* ── INCOMING CALL OVERLAY ── */
  .incoming-overlay {
    display: none;
    position: absolute;
    inset: 0;
    background: rgba(13,15,20,.92);
    backdrop-filter: blur(8px);
    flex-direction: column;
    align-items: center;
    justify-content: center;
    gap: 16px;
    z-index: 10;
    border-radius: 20px;
  }
  .incoming-overlay.show { display: flex; }
  .incoming-avatar {
    width: 72px; height: 72px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--accent2), #7040ff);
    display: flex; align-items: center; justify-content: center;
    font-size: 28px;
    animation: ringScale 1.2s ease-in-out infinite;
  }
  @keyframes ringScale {
    0%,100% { box-shadow: 0 0 0 0 rgba(0,144,255,.4); }
    50% { box-shadow: 0 0 0 20px rgba(0,144,255,0); }
  }
  .incoming-label { font-size: 11px; color: var(--muted); font-family: var(--mono); letter-spacing: 2px; }
  .incoming-number { font-family: var(--mono); font-size: 22px; font-weight: 600; }
  .incoming-actions { display: flex; gap: 24px; margin-top: 8px; }
  .btn-answer, .btn-reject {
    width: 60px; height: 60px;
    border-radius: 50%;
    border: none;
    font-size: 22px;
    cursor: pointer;
    transition: transform .15s, box-shadow .2s;
  }
  .btn-answer { background: linear-gradient(135deg, #00e5a0, #00b87a); box-shadow: 0 6px 20px rgba(0,229,160,.3); }
  .btn-reject  { background: linear-gradient(135deg, #ff4b6e, #cc2244); box-shadow: 0 6px 20px rgba(255,75,110,.3); }
  .btn-answer:hover { transform: scale(1.08); }
  .btn-reject:hover  { transform: scale(1.08); }

  /* ── LOG STRIP ── */
  .log-strip {
    padding: 0 20px 16px;
    max-height: 64px;
    overflow: hidden;
  }
  .log-line {
    font-family: var(--mono);
    font-size: 10px;
    color: var(--muted);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
    line-height: 1.8;
  }
  .log-line.ok    { color: var(--accent); }
  .log-line.info  { color: var(--accent2); }
  .log-line.error { color: var(--danger); }

  /* hidden audio */
  audio { display: none; }

  /* Ripple */
  .ripple {
    position: absolute;
    border-radius: 50%;
    background: rgba(255,255,255,.15);
    transform: scale(0);
    animation: ripple-anim .4s linear;
    pointer-events: none;
  }
  @keyframes ripple-anim {
    to { transform: scale(4); opacity: 0; }
  }
</style>
</head>
<body>

<div class="phone" id="phone">

  <!-- Hidden audio elements -->
  <audio id="remoteAudio" autoplay></audio>
  <audio id="ringAudio" loop>
    <!-- inline ring tone via oscillator, no external file needed -->
  </audio>

  <!-- ── INCOMING OVERLAY ── -->
  <div class="incoming-overlay" id="incomingOverlay">
    <div class="incoming-avatar">📞</div>
    <div class="incoming-label">INCOMING CALL</div>
    <div class="incoming-number" id="incomingNumber">Unknown</div>
    <div class="incoming-actions">
      <button class="btn-answer" id="btnAnswer" title="Answer">📲</button>
      <button class="btn-reject" id="btnReject" title="Reject">📵</button>
    </div>
  </div>

  <!-- ── CONFIG PANEL ── -->
  <div class="config-panel" id="configPanel">
    <h3>⚙ VICIDial / Asterisk SIP Config</h3>
    <div class="cfg-row">
      <label>WS Server</label>
      <input id="cfgWs" type="text" placeholder="wss://your-vicidial-ip:8089/ws" value="">
    </div>
    <div class="cfg-row">
      <label>SIP Domain</label>
      <input id="cfgDomain" type="text" placeholder="your-vicidial-ip" value="">
    </div>
    <div class="cfg-row">
      <label>Extension</label>
      <input id="cfgExt" type="text" placeholder="8300" value="">
    </div>
    <div class="cfg-row">
      <label>Password</label>
      <input id="cfgPass" type="password" placeholder="SIP password" value="">
    </div>
    <div class="cfg-row">
      <label>Display Name</label>
      <input id="cfgName" type="text" placeholder="Agent 1" value="">
    </div>
    <button class="btn-connect" id="btnConnect">Connect to Asterisk</button>
  </div>

  <!-- ── STATUS BAR ── -->
  <div class="status-bar">
    <div class="status-left">
      <div class="dot" id="statusDot"></div>
      <span class="status-text" id="statusText">Not connected</span>
    </div>
    <button class="btn-settings" id="btnSettings" title="SIP Settings">⚙</button>
  </div>

  <!-- ── DISPLAY ── -->
  <div class="display">
    <div class="caller-info" id="callerInfo"></div>
    <div class="number-field placeholder" id="numberField">Enter number…</div>
    <div class="timer" id="callTimer"></div>
  </div>

  <!-- ── KEYPAD ── -->
  <div class="keypad" id="keypad">
    <div class="key" data-digit="1"><span class="digit">1</span><span class="letters"> </span></div>
    <div class="key" data-digit="2"><span class="digit">2</span><span class="letters">ABC</span></div>
    <div class="key" data-digit="3"><span class="digit">3</span><span class="letters">DEF</span></div>
    <div class="key" data-digit="4"><span class="digit">4</span><span class="letters">GHI</span></div>
    <div class="key" data-digit="5"><span class="digit">5</span><span class="letters">JKL</span></div>
    <div class="key" data-digit="6"><span class="digit">6</span><span class="letters">MNO</span></div>
    <div class="key" data-digit="7"><span class="digit">7</span><span class="letters">PQRS</span></div>
    <div class="key" data-digit="8"><span class="digit">8</span><span class="letters">TUV</span></div>
    <div class="key" data-digit="9"><span class="digit">9</span><span class="letters">WXYZ</span></div>
    <div class="key special" data-digit="*"><span class="digit">✱</span></div>
    <div class="key" data-digit="0"><span class="digit">0</span><span class="letters">+</span></div>
    <div class="key special" data-digit="#"><span class="digit">#</span></div>
  </div>

  <!-- ── ACTION BUTTONS (idle) ── -->
  <div class="actions" id="actionsIdle">
    <button class="action-btn btn-mute" id="btnMuteIdle" disabled title="Mute">🎙</button>
    <button class="action-btn btn-call" id="btnCall" title="Call">📞</button>
    <button class="action-btn btn-backspace" id="btnBackspace" title="Delete">⌫</button>
  </div>

  <!-- ── ACTION BUTTONS (in-call, hidden initially) ── -->
  <div class="actions" id="actionsCall" style="display:none">
    <button class="action-btn btn-mute" id="btnMute" title="Mute">🎙</button>
    <button class="action-btn btn-hangup" id="btnHangup" title="Hang Up">📵</button>
    <button class="action-btn btn-hold" id="btnHold" title="Hold">⏸</button>
  </div>

  <!-- ── LOG STRIP ── -->
  <div class="log-strip" id="logStrip">
    <div class="log-line">Ready. Configure SIP settings to connect.</div>
  </div>

</div>

<script>
/* =========================================================
   VICIDIAL / ASTERISK WebRTC Softphone
   Uses JsSIP for SIP signalling over WebSocket (WSS)
   Asterisk must have:
     - chan_pjsip or chan_sip with WebRTC transport
     - http.conf / pjsip.conf configured for WSS
   ========================================================= */

const $ = id => document.getElementById(id);

// ── State ──────────────────────────────────────────────────
let ua = null;         // JsSIP UserAgent
let session = null;    // current call session
let callInterval = null;
let callSeconds = 0;
let isMuted = false;
let isOnHold = false;
let dialedNumber = '';

// ── Ring tone (oscillator, no file needed) ─────────────────
let audioCtx = null;
let ringOsc = null;
function startRing() {
  try {
    audioCtx = new (window.AudioContext || window.webkitAudioContext)();
    const gain = audioCtx.createGain();
    gain.gain.value = 0.25;
    gain.connect(audioCtx.destination);
    function beep(freq, start, dur) {
      const o = audioCtx.createOscillator();
      o.type = 'sine'; o.frequency.value = freq;
      o.connect(gain);
      o.start(audioCtx.currentTime + start);
      o.stop(audioCtx.currentTime + start + dur);
    }
    function ring() {
      beep(440, 0, .4); beep(480, 0, .4);
      beep(440, .5, .4); beep(480, .5, .4);
    }
    ring();
    ringOsc = setInterval(ring, 2000);
  } catch(e) {}
}
function stopRing() {
  clearInterval(ringOsc);
  if (audioCtx) { audioCtx.close(); audioCtx = null; }
}

// ── Log ────────────────────────────────────────────────────
function log(msg, type = '') {
  const strip = $('logStrip');
  strip.innerHTML = '';
  const el = document.createElement('div');
  el.className = 'log-line ' + type;
  el.textContent = new Date().toLocaleTimeString() + '  ' + msg;
  strip.appendChild(el);
}

// ── Display ────────────────────────────────────────────────
function setDisplay(num) {
  const field = $('numberField');
  if (num) {
    field.textContent = num;
    field.classList.remove('placeholder');
  } else {
    field.textContent = 'Enter number…';
    field.classList.add('placeholder');
  }
}

function setStatus(state, text) {
  const dot = $('statusDot');
  dot.className = 'dot ' + state;
  $('statusText').textContent = text;
}

// ── Keypad ─────────────────────────────────────────────────
document.querySelectorAll('.key').forEach(key => {
  key.addEventListener('click', e => {
    const digit = key.dataset.digit;
    // Ripple
    const r = document.createElement('span');
    r.className = 'ripple';
    const rect = key.getBoundingClientRect();
    const size = Math.max(rect.width, rect.height);
    r.style.cssText = `width:${size}px;height:${size}px;left:${e.clientX-rect.left-size/2}px;top:${e.clientY-rect.top-size/2}px`;
    key.appendChild(r);
    setTimeout(() => r.remove(), 400);

    dialedNumber += digit;
    setDisplay(dialedNumber);

    // Send DTMF if in call
    if (session && session.isEstablished()) {
      try { session.sendDTMF(digit); } catch(ex) {}
    }
  });
});

// Backspace
$('btnBackspace').addEventListener('click', () => {
  dialedNumber = dialedNumber.slice(0, -1);
  setDisplay(dialedNumber);
});

// ── Settings toggle ────────────────────────────────────────
$('btnSettings').addEventListener('click', () => {
  $('configPanel').classList.toggle('open');
});

// ── Connect / Disconnect ───────────────────────────────────
$('btnConnect').addEventListener('click', () => {
  if (ua && ua.isRegistered()) {
    ua.unregister(); ua.stop(); ua = null;
    $('btnConnect').textContent = 'Connect to Asterisk';
    $('btnConnect').classList.remove('danger');
    setStatus('', 'Disconnected');
    log('Disconnected from Asterisk');
    return;
  }

  const ws     = $('cfgWs').value.trim();
  const domain = $('cfgDomain').value.trim();
  const ext    = $('cfgExt').value.trim();
  const pass   = $('cfgPass').value.trim();
  const name   = $('cfgName').value.trim() || ext;

  if (!ws || !domain || !ext || !pass) {
    log('Please fill all SIP configuration fields.', 'error'); return;
  }

  try {
    JsSIP.debug.disable('JsSIP:*'); // remove for verbose debug

    const socket = new JsSIP.WebSocketInterface(ws);
    ua = new JsSIP.UA({
      sockets: [socket],
      uri: `sip:${ext}@${domain}`,
      password: pass,
      display_name: name,
      register: true,
      register_expires: 300,
      session_timers: false,
      // These headers help Asterisk with WebRTC
      extra_headers: [],
    });

    ua.on('connecting', () => { setStatus('', 'Connecting…'); log('Connecting to ' + ws); });
    ua.on('connected',  () => { setStatus('', 'Authenticating…'); log('WebSocket connected', 'info'); });
    ua.on('disconnected', () => {
      setStatus('error', 'WS Disconnected');
      log('WebSocket disconnected', 'error');
    });
    ua.on('registered', () => {
      setStatus('registered', `Registered — ${ext}@${domain}`);
      log(`✓ Registered as ${ext}@${domain}`, 'ok');
      $('btnConnect').textContent = 'Disconnect';
      $('btnConnect').classList.add('danger');
      $('configPanel').classList.remove('open');
    });
    ua.on('unregistered', () => {
      setStatus('', 'Unregistered');
      log('Unregistered');
    });
    ua.on('registrationFailed', e => {
      setStatus('error', 'Registration failed');
      log('Registration failed: ' + (e.cause || ''), 'error');
    });

    // ── Incoming call ──
    ua.on('newRTCSession', e => {
      if (e.originator === 'remote') {
        handleIncomingCall(e.session);
      }
    });

    ua.start();
    log('Starting SIP UserAgent…');
  } catch(err) {
    log('Error: ' + err.message, 'error');
  }
});

// ── Outgoing call ──────────────────────────────────────────
$('btnCall').addEventListener('click', () => {
  if (!ua || !ua.isRegistered()) { log('Not registered. Configure SIP first.', 'error'); return; }
  if (!dialedNumber) { log('Enter a number to dial.', 'error'); return; }
  placeCall(dialedNumber);
});

function placeCall(number) {
  const domain = $('cfgDomain').value.trim();
  const target = `sip:${number}@${domain}`;
  log(`Dialing ${number}…`, 'info');
  setStatus('ringing', 'Calling…');
  $('callerInfo').textContent = 'OUTGOING → ' + number;

  const callOptions = {
    mediaConstraints: { audio: true, video: false },
    rtcOfferConstraints: { offerToReceiveAudio: true, offerToReceiveVideo: false },
    pcConfig: {
      iceServers: [{ urls: 'stun:stun.l.google.com:19302' }]
    }
  };

  try {
    session = ua.call(target, callOptions);
    attachSessionEvents(session);
  } catch(err) {
    log('Call error: ' + err.message, 'error');
    setStatus('registered', 'Registered');
  }
}

// ── Incoming call handler ──────────────────────────────────
function handleIncomingCall(s) {
  session = s;
  const from = s.remote_identity.uri.user || s.remote_identity.display_name || 'Unknown';
  $('incomingNumber').textContent = from;
  $('incomingOverlay').classList.add('show');
  setStatus('ringing', 'Incoming…');
  log(`Incoming call from ${from}`, 'info');
  startRing();

  $('btnAnswer').onclick = () => {
    stopRing();
    $('incomingOverlay').classList.remove('show');
    s.answer({
      mediaConstraints: { audio: true, video: false },
      pcConfig: { iceServers: [{ urls: 'stun:stun.l.google.com:19302' }] }
    });
    attachSessionEvents(s);
  };

  $('btnReject').onclick = () => {
    stopRing();
    $('incomingOverlay').classList.remove('show');
    s.terminate();
    setStatus('registered', 'Registered');
    log('Call rejected');
  };

  attachSessionEvents(s);
}

// ── Session event handlers ─────────────────────────────────
function attachSessionEvents(s) {
  s.on('progress',    () => { setStatus('ringing', 'Ringing…'); log('Remote ringing…', 'info'); });
  s.on('accepted',    () => onCallAccepted(s));
  s.on('confirmed',   () => onCallAccepted(s));
  s.on('ended',       e => onCallEnded(e));
  s.on('failed',      e => onCallEnded(e));

  s.on('peerconnection', e => {
    const pc = e.peerconnection;
    pc.ontrack = ev => {
      const audio = $('remoteAudio');
      if (!audio.srcObject) audio.srcObject = new MediaStream();
      audio.srcObject.addTrack(ev.track);
      audio.play().catch(()=>{});
    };
  });
}

function onCallAccepted(s) {
  setStatus('incall', 'In Call');
  log('Call connected ✓', 'ok');
  $('actionsIdle').style.display = 'none';
  $('actionsCall').style.display = 'grid';
  $('keypad').style.opacity = '.7';
  callSeconds = 0;
  callInterval = setInterval(() => {
    callSeconds++;
    const m = String(Math.floor(callSeconds/60)).padStart(2,'0');
    const s2 = String(callSeconds%60).padStart(2,'0');
    $('callTimer').textContent = m + ':' + s2;
  }, 1000);
}

function onCallEnded(e) {
  stopRing();
  clearInterval(callInterval);
  callInterval = null;
  $('callTimer').textContent = '';
  $('callerInfo').textContent = '';
  $('actionsIdle').style.display = 'grid';
  $('actionsCall').style.display = 'none';
  $('keypad').style.opacity = '1';
  $('incomingOverlay').classList.remove('show');
  dialedNumber = '';
  setDisplay('');
  isMuted = false; isOnHold = false;
  $('btnMute').classList.remove('active');
  $('btnHold').classList.remove('active');
  setStatus('registered', 'Registered');
  const cause = e.cause ? ` (${e.cause})` : '';
  log('Call ended' + cause);
  session = null;
}

// ── Hang up ────────────────────────────────────────────────
$('btnHangup').addEventListener('click', () => {
  if (session) { try { session.terminate(); } catch(e){} }
});

// ── Mute ──────────────────────────────────────────────────
$('btnMute').addEventListener('click', () => {
  if (!session) return;
  isMuted = !isMuted;
  if (isMuted) { session.mute();   $('btnMute').classList.add('active'); }
  else          { session.unmute(); $('btnMute').classList.remove('active'); }
  log(isMuted ? 'Microphone muted' : 'Microphone unmuted');
});

// ── Hold ──────────────────────────────────────────────────
$('btnHold').addEventListener('click', async () => {
  if (!session) return;
  isOnHold = !isOnHold;
  try {
    if (isOnHold) { await session.hold();   $('btnHold').classList.add('active'); log('Call on hold'); }
    else           { await session.unhold(); $('btnHold').classList.remove('active'); log('Call resumed'); }
  } catch(e) { log('Hold error: ' + e.message, 'error'); }
});

// ── Keyboard support ───────────────────────────────────────
document.addEventListener('keydown', e => {
  if (['0','1','2','3','4','5','6','7','8','9','*','#'].includes(e.key)) {
    dialedNumber += e.key;
    setDisplay(dialedNumber);
    if (session && session.isEstablished()) {
      try { session.sendDTMF(e.key); } catch(ex) {}
    }
  }
  if (e.key === 'Backspace' && !['INPUT','TEXTAREA'].includes(document.activeElement.tagName)) {
    e.preventDefault();
    dialedNumber = dialedNumber.slice(0,-1);
    setDisplay(dialedNumber);
  }
  if (e.key === 'Enter') { $('btnCall').click(); }
});

// ── Public API for PHP CRM integration ────────────────────
// Call this from your PHP-rendered pages:
// window.CRMPhone.dial('0998877665');
window.CRMPhone = {
  /** Dial a number programmatically from your CRM */
  dial(number) {
    if (!ua || !ua.isRegistered()) {
      log('SIP not registered. Open settings (⚙).', 'error'); return;
    }
    dialedNumber = number;
    setDisplay(number);
    placeCall(number);
  },
  /** Set config and connect */
  configure(ws, domain, ext, pass, displayName) {
    $('cfgWs').value     = ws;
    $('cfgDomain').value = domain;
    $('cfgExt').value    = ext;
    $('cfgPass').value   = pass;
    $('cfgName').value   = displayName || ext;
    $('btnConnect').click();
  },
  /** Check registration status */
  isRegistered() { return !!(ua && ua.isRegistered()); },
  /** Hang up active call */
  hangup() { $('btnHangup').click(); }
};
</script>
</body>
</html>
