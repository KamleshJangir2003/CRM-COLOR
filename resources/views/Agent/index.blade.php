

@extends('Agent.common.app')
@section('main')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

   <style>
    /* =====================================================
 🌌 MASTER DASHBOARD THEME – SINGLE SOURCE OF TRUTH
===================================================== */
:root {
  --primary: #6366f1;
  --secondary: #a855f7;
  --success: #22c55e;
  --warning: #facc15;
  --danger: #ef4444;

  --glass-bg: linear-gradient(
    145deg,
    rgba(255,255,255,.14),
    rgba(255,255,255,.05)
  );

  --glass-border: rgba(255,255,255,.18);
  --text-main: #f9fafb;
  --text-muted: #9ca3af;
}

/* =====================================================
 🌌 GLOBAL BACKGROUND
===================================================== */
body {
  /* background:
    radial-gradient(1200px circle at 10% 10%, rgba(99,102,241,.15), transparent 40%),
    radial-gradient(1000px circle at 90% 20%, rgba(168,85,247,.18), transparent 45%),
    linear-gradient(135deg, #020617, #0f172a, #020617); */
  color: var(--text-main);
}

.page-wrapper,
.page-content {
  background: transparent !important;
}

/* =====================================================
 🧊 GLASS CARD BASE (ALL CARDS)
===================================================== */
.card,
.dash-card,
.agent-goal-box,
.stat-card,
.goal-insight-card {
  /* background: var(--glass-bg) !important; */
  backdrop-filter: blur(18px);
  /* border: 1px solid var(--glass-border); */
  border-radius: 22px;
  /* box-shadow:
    0 30px 90px rgba(0,0,0,.65),
    inset 0 1px 0 rgba(255,255,255,.12);
  transition: .35s ease; */
}

/* Hover */
.card:hover,
.dash-card:hover,
.stat-card:hover,
.goal-insight-card:hover {
  transform: translateY(-8px);
  box-shadow: 0 25px 32px rgba(99,102,241,.45);
}

/* =====================================================
 🔤 TYPOGRAPHY
===================================================== */
h1,h2,h3,h4,h5,h6,strong {
  color: var(--text-main) !important;
}

p, span, small {
  color: var(--text-muted) !important;
}

/* =====================================================
 📊 DASHBOARD METRIC CARDS
===================================================== */
.dashboard-cards {
  display: grid;
  grid-template-columns: repeat(auto-fit, minmax(240px,1fr));
  gap: 22px;
  margin-top: 24px;
}

.dash-card {
  padding: 22px;
  text-align: center;
  position: relative;
  overflow: hidden;
}

.dash-card::before {
  content:"";
  position:absolute;
  left:0;
  top:0;
  width:6px;
  height:100%;
}

/* .total::before { background: var(--primary); }
.pipeline::before { background: var(--success); }
.live::before { background: var(--warning); }
.loss::before { background: var(--danger); } */

/* ICONS */
.icon,
.stat-card i {
  width: 56px;
  height: 56px;
  margin: 0 auto 14px;
  display:flex;
  align-items:center;
  justify-content:center;
  border-radius: 16px;
  font-size: 26px;
  background: linear-gradient(135deg,var(--primary),var(--secondary));
  color:#fff;
  box-shadow:
    0 0 2px rgba(99,102,241,.6),
    0 0 4px rgba(168,85,247,.4);
}

/* =====================================================
 🎯 GOAL SECTION
===================================================== */
.goal-graph-wrapper {
  display:flex;
  gap:24px;
  margin-top:30px;
}

.agent-goal-box {
  width:95%;
  margin:0 auto;
  padding:26px;
}

.goal-header {
  display:flex;
  justify-content:space-between;
  align-items:center;
  margin-bottom:22px;
}

.goal-pill {
  background: linear-gradient(135deg,var(--primary),var(--secondary));
  color:#fff;
  padding:6px 16px;
  border-radius:30px;
  font-size:12px;
  font-weight:600;
}

.goal-body {
  display:flex;
  gap:36px;
  align-items:center;
}

/* =====================================================
 🔵 CIRCLE PROGRESS
===================================================== */
.circle-progress {
  position:relative;
  width:170px;
  height:170px;
  flex-shrink:0;
}

.bg-circle {
  fill:none;
  stroke: rgba(255,255,255,.15);
  stroke-width:14;
}

.progress-circle {
  fill:none;
  stroke-width:14;
  stroke-linecap:round;
  filter:
    drop-shadow(0 0 16px rgba(99,102,241,.9))
    drop-shadow(0 0 30px rgba(168,85,247,.6));
}

.circle-text {
  position:absolute;
  top:50%;
  left:50%;
  transform:translate(-50%,-50%);
  text-align:center;
}

.circle-text h3 {
  font-size:24px;
  font-weight:700;
}

/* =====================================================
 📈 GOAL STATS
===================================================== */
.goal-stats {
  display:grid;
  grid-template-columns:repeat(3,1fr);
  gap:18px;
  flex:1;
}

.stat-card {
  padding:18px;
  text-align:center;
}

.stat-card strong {
  font-size:24px;
  font-weight:800;
}

/* =====================================================
 🔎 INSIGHTS
===================================================== */
.goal-insights-wrapper {
  display:grid;
  grid-template-columns:repeat(auto-fit,minmax(130px,1fr));
  gap:14px;
  margin-top:22px;
  padding-top:18px;
  border-top:1px dashed rgba(255,255,255,.25);
}

/* =====================================================
 🕒 TIME CARDS
===================================================== */
.row-cols-1 .card {
  text-align:center;
}

/* =====================================================
 📱 RESPONSIVE
===================================================== */
@media(max-width:992px){
  .goal-graph-wrapper { flex-direction:column; }
  .agent-goal-box { width:100%; }
}

@media(max-width:768px){
  .dashboard-cards { grid-template-columns:1fr; }
  .goal-body { flex-direction:column; text-align:center; }
  .goal-stats { grid-template-columns:1fr; }
}

.card,
.dash-card,
.agent-goal-box,
.stat-card,
.goal-insight-card {
  position: relative;
}

.card::after,
.dash-card::after,
.agent-goal-box::after {
  content: "";
  position: absolute;
  inset: 0;
  border-radius: 22px;
  padding: 1px;
  background: linear-gradient(
    135deg,
    rgba(99,102,241,.6),
    rgba(168,85,247,.6),
    rgba(34,211,238,.4)
  );
  -webkit-mask:
    linear-gradient(#fff 0 0) content-box,
    linear-gradient(#fff 0 0);
  -webkit-mask-composite: xor;
  pointer-events: none;
}
/* ⏱ Time Cards Height Boost */
.row-cols-1 .card {
  min-height: 170px;        /* 👈 height yahan control hogi */
  display: flex;
  align-items: center;     /* vertical center */
  justify-content: center;
}

.row-cols-1 .card .card-body {
  padding: 26px 20px;      /* thoda spacious look */
}

@media (min-width: 1440px) {
  .dashboard-cards {
    gap: 26px;
  }

  .dash-card {
    padding: 26px;
  }

  .goal-graph-wrapper {
    margin-top: 40px;
  }
}
@media (max-width: 1399px) {
  .circle-progress {
    width: 150px;
    height: 150px;
  }
}
@media (max-width: 1199px) {
  .goal-body {
    flex-direction: column;
    gap: 28px;
    text-align: center;
  }

  .goal-stats {
    grid-template-columns: repeat(3, 1fr);
  }

  .circle-progress {
    margin: 0 auto;
  }
}
@media (max-width: 991px) {
  .dashboard-cards {
    grid-template-columns: repeat(2, 1fr);
  }

  .row-cols-xl-4 > .col {
    margin-bottom: 16px;
  }

  .row-cols-1 .card {
    min-height: 150px;
  }
}
@media (max-width: 767px) {

  /* Time cards */
  .row-cols-1 .card {
    min-height: 140px;
    border-radius: 18px;
  }

  /* Dashboard stat cards */
  .dashboard-cards {
    grid-template-columns: 1fr;
    gap: 16px;
  }

  .dash-card {
    padding: 20px;
  }

  .icon {
    width: 48px;
    height: 48px;
    font-size: 22px;
  }

  /* Goal section */
  .agent-goal-box {
    padding: 20px;
  }

  .circle-progress {
    width: 130px;
    height: 130px;
  }

  .circle-text h3 {
    font-size: 26px;
  }

  .goal-stats {
    grid-template-columns: 1fr;
    gap: 14px;
  }

  /* Insights */
  .goal-insights-wrapper {
    grid-template-columns: repeat(2, 1fr);
  }

  /* Map image */
  img {
    width: 100% !important;
  }
}
@media (max-width: 480px) {

  h4 {
    font-size: 18px;
  }

  h6 {
    font-size: 14px;
  }

  .goal-pill {
    padding: 4px 12px;
    font-size: 11px;
  }

  .icon {
    width: 44px;
    height: 44px;
    font-size: 20px;
  }
}


/* ===============================
 🎯 GOAL INSIGHTS – SUPER STYLE
================================ */

/* wrapper */
.goal-insights-wrapper {
  display: grid;
  grid-template-columns: repeat(4, 1fr);
  gap: 18px;
  margin-top: 26px;
  padding-top: 18px;
  border-top: 1px dashed rgba(255,255,255,.18);
}

/* card */
.goal-insight-card {
  background: linear-gradient(
    135deg,
    rgba(255,255,255,.08),
    rgba(255,255,255,.02)
  );
  backdrop-filter: blur(14px);
  border-radius: 18px;
  padding: 14px 16px;
  text-align: center;
  box-shadow:
    inset 0 1px 0 rgba(255,255,255,.12),
    0 12px 30px rgba(0,0,0,.45);
  transition: all .3s ease;
}

/* hover */
.goal-insight-card:hover {
  transform: translateY(-4px);
  box-shadow: 0 20px 45px rgba(99,102,241,.35);
}

/* label */
.goal-insight-card span {
  display: block;
  font-size: 12px;
  letter-spacing: .4px;
  text-transform: uppercase;
  color: var(--text-muted) !important;
  margin-bottom: 6px;
}

/* value */
.goal-insight-card strong {
  font-size: 20px;
  font-weight: 800;
  color: #fff;
}

/* highlight states */
.goal-insight-card.highlight {
  box-shadow:
    0 0 0 1px rgba(99,102,241,.4),
    0 18px 40px rgba(99,102,241,.45);
}

.goal-insight-card.warning {
  box-shadow:
    0 0 0 1px rgba(250,204,21,.45),
    0 18px 40px rgba(250,204,21,.35);
}

/* ===============================
 📱 MOBILE FIX
================================ */
@media (max-width: 767px) {
  .goal-insights-wrapper {
    grid-template-columns: repeat(2, 1fr);
    gap: 14px;
  }

  .goal-insight-card strong {
    font-size: 18px;
  }
}
/* ===== PROGRESS RING ENHANCEMENT ===== */
.progress-circle {
  fill: none;
  stroke-width: 10;
  stroke-linecap: round;
  stroke-dasharray: 452;
  animation: rotateGlow 6s linear infinite;
  filter: drop-shadow(0 0 12px rgba(168,85,247,.6));
}

@keyframes rotateGlow {
  from { transform: rotate(0deg); transform-origin: 50% 50%; }
  to   { transform: rotate(360deg); transform-origin: 50% 50%; }
}

/* ===== STAT CARD GLASS EFFECT ===== */
.stat-card {
  background: rgba(255,255,255,.05);
  backdrop-filter: blur(14px);
  border-radius: 16px;
  transition: .3s ease;
}

.stat-card:hover {
  transform: translateY(-6px) scale(1.03);
  box-shadow: 0 14px 35px rgba(0,0,0,.45);
}



   </style>
@if(isset($notice) && $notice)
<div class="dashboard-notice-wrap">
    <div class="dashboard-notice-marquee">
        <span>🔔 {{ $notice->message }}</span>
    </div>
</div>
@endif






    <!--start page wrapper -->
    <div class="page-wrapper">
        <div class="page-content">
           
            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-4">
                <div class="col">
                    <div class="card radius-10 border-start border-0 border-4" style="border-color: orangered !important;">
                        <div class="card-body">
                            @php
                                use Carbon\Carbon;
                                $current = Carbon::now('America/Los_Angeles'); // Pacific Time Zone
                                $curtime = $current->format('g:i A');
                                $curdate = $current->format('l, F j');
                            @endphp
                            <div style="text-align: center">
                                <p class="mb-0 text-secondary">Pacific Time</p>
                                <h4 class="my-1" style="color:orangered">{{ $curtime }}</h4>
                                <p class="mb-0 font-13">{{ $curdate }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card radius-10 border-start border-0 border-4 border-success">
                        @php
                            $current1 = Carbon::now('America/Denver'); // Mountain Time Zone
                            $curtime1 = $current1->format('g:i A');
                            $curdate1 = $current1->format('l, F j');
                        @endphp
                        <div class="card-body">
                            <div style="text-align: center">
                                <p class="mb-0 text-secondary">Mountain Time</p>
                                <h4 class="my-1 text-success">{{ $curtime1 }}</h4>
                                <p class="mb-0 font-13">{{ $curdate1 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card radius-10 border-start border-0 border-4 border-warning">
                        <div class="card-body">
                            @php
                                $current2 = Carbon::now('America/Chicago'); // Central Time Zone
                                $curtime2 = $current2->format('g:i A');
                                $curdate2 = $current2->format('l, F j');
                            @endphp
                            <div style="text-align: center">
                                <p class="mb-0 text-secondary">Central Time</p>
                                <h4 class="my-1 text-warning">{{ $curtime2 }}</h4>
                                <p class="mb-0 font-13">{{ $curdate2 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col">
                    <div class="card radius-10 border-start border-0 border-4 border-danger">
                        <div class="card-body">
                            @php
                                $current3 = Carbon::now('America/New_York'); // Eastern Time Zone
                                $curtime3 = $current3->format('g:i A');
                                $curdate3 = $current3->format('l, F j');
                            @endphp

                            <div style="text-align: center">
                                <p class="mb-0 text-secondary">Eastern Time</p>
                                <h4 class="my-1 text-danger">{{ $curtime3 }}</h4>
                                <p class="mb-0 font-13">{{ $curdate3 }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div><!--end row-->
  
<div class="dashboard-cards">

 <div class="dash-card total">
  <div class="icon"><i class="fa-solid fa-clipboard-check"></i>
</div>
  <h6>Total Interested Forms</h6>
  <h4>{{ $intrested_call }}</h4>
</div>

<div class="dash-card pipeline">
  <div class="icon"><i class="lni lni-network"></i>
</div>
  <h6>Pipeline</h6>
  <h4>{{ $pipeline_call }}</h4>
</div>


<div class="dash-card live">
    <div class="icon">
        <i class="fa-solid fa-headset"></i>
    </div>

    <h6>Live Transfer</h6>

    <div class="d-flex justify-content-center mt-3">
    <div class="text-center me-5">
        <small class="text-success fw-bold">Success</small>
        <h4>{{ $liveTransferSuccess }}</h4>
    </div>

    <div class="text-center">
        <small class="text-danger fw-bold">Failed</small>
        <h4>{{ $liveTransferPending }}</h4>
    </div>
</div>

</div>


<div class="dash-card loss">
    <div class="icon">
        <i class="fa-solid fa-folder-open"></i>
    </div>

    <h6>Loss Runs </h6>

    <div class="d-flex justify-content-center gap-5 mt-2">
        <div class="text-center">
            <small class="fw-bold">Required</small>
            <h3 class="mb-0">{{ $lossRunsRequired }}</h3>
        </div>

        <div class="text-center">
            <small class="fw-bold">Not Required</small>
            <h3 class="mb-0">{{ $lossRunsNotRequired }}</h3>
        </div>
    </div>
</div>



</div>

</div>
<div class="goal-graph-wrapper">
  <div class="agent-goal-box goal-ultra">

    <div class="goal-header">
      <div class="title">
        <h5>🎯 Monthley Performance</h5>
        <small>
          {{ $agentGoal ? \Carbon\Carbon::parse($agentGoal->target_month)->format('F Y') : 'No Target Set' }}
        </small>
      </div>
      <div class="goal-pill">Goal Tracker</div>
    </div>

    <div class="goal-body">

      <div class="circle-progress glow">
        <svg width="170" height="170" viewBox="0 0 170 170">
          <defs>
            <linearGradient id="ultraGradient" x1="1" y1="0" x2="0" y2="1">
              <stop offset="0%" stop-color="#22c55e"/>
              <stop offset="50%" stop-color="#3b82f6"/>
              <stop offset="100%" stop-color="#a855f7"/>
            </linearGradient>
          </defs>

          <circle cx="85" cy="85" r="72" class="bg-circle"/>
          <circle cx="85" cy="85" r="72" class="progress-circle"
            style="stroke-dashoffset: {{ 452 - (452 * ($goalPercent ?? 0) / 100) }};
                   stroke:url(#ultraGradient);" />
        </svg>

        <div class="circle-text">
          <h3>{{ $goalPercent ?? 0 }}%</h3>
          <p>Completed</p>
        </div>
      </div>

      <div class="goal-stats">
        <div class="stat-card">
          <i class="lni lni-target"></i>
          <span>Target</span><br>
          <strong>{{ (int)$targetValue }}</strong>
        </div>

        <div class="stat-card success">
          <i class="lni lni-checkmark-circle"></i>
          <span>Achieved</span><br>
          <strong>{{ $achievedLeads }}</strong>
        </div>

        <div class="stat-card danger">
          <i class="lni lni-warning"></i>
          <span>Remaining</span><br>
          <strong>{{ (int)$remainingLeads }}</strong>
        </div>

      </div>
      

    </div>
   <div class="goal-insights-wrapper">

  <div class="goal-insight-card">
    <span>Total Days</span>
    <strong>31</strong>
  </div>

  <div class="goal-insight-card">
    <span>Today</span>
    <strong>28 Jan</strong>
  </div>

  <div class="goal-insight-card highlight">
    <span>Days Reached</span>
    <strong>28</strong>
  </div>

  <div class="goal-insight-card warning">
    <span>Required Pace</span>
    <strong>3 / day</strong>
  </div>

</div>


  </div>
</div>




<div style="text-align:center;">
    <img src="{{ asset('Agent/assets/images/StateCoverage-1.png') }}" 
         alt="State Coverage Map" 
         style="width:80%;">
</div>





        </div>
    </div>





    
  



    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
const labels = @json($teamLabels);
const totalForms = @json($teamTotalForms);
const pipeline = @json($teamPipeline);
const lossRuns = @json($teamLossRuns);

const ctx = document.getElementById('dashboardChart');

new Chart(ctx, {
  type: 'bar',
  data: {
    labels: labels,
    datasets: [
      {
        label: 'Total Forms',
        data: totalForms,
        backgroundColor: '#4e73df',
        borderRadius: 6
      },
      {
        label: 'Pipeline',
        data: pipeline,
        backgroundColor: '#1cc88a',
        borderRadius: 6
      },
      {
        label: 'Loss Runs',
        data: lossRuns,
        backgroundColor: '#e74a3b',
        borderRadius: 6
      }
    ]
  },
  options: {
    responsive: true,
    scales: {
      y: {
        beginAtZero: true,
        title: { display: true, text: "Count" }
      },
      x: {
        title: { display: true, text: "Team Members" }
      }
    }
  }
});
</script>



    <script>
        var dialLines = document.getElementsByClassName('diallines');
        var clockEl = document.getElementsByClassName('clock')[0];

        for (var i = 1; i < 60; i++) {
            clockEl.innerHTML += "<div class='diallines'></div>";
            dialLines[i].style.transform = "rotate(" + 6 * i + "deg)";
        }

        function clock() {
            var weekday = [
                    "Sunday",
                    "Monday",
                    "Tuesday",
                    "Wednesday",
                    "Thursday",
                    "Friday",
                    "Saturday"
                ],
                d = new Date();
            h = d.getHours(),
                m = d.getMinutes(),
                s = d.getSeconds(),
                date = d.getDate(),
                month = d.getMonth() + 1,
                year = d.getFullYear(),

                hDeg = h * 30 + m * (360 / 720),
                mDeg = m * 6 + s * (360 / 3600),
                sDeg = s * 6,

                hEl = document.querySelector('.hour-hand'),
                mEl = document.querySelector('.minute-hand'),
                sEl = document.querySelector('.second-hand'),
                dateEl = document.querySelector('.date'),
                dayEl = document.querySelector('.day');

            var day = weekday[d.getDay()];

            if (month < 9) {
                month = "0" + month;
            }

            hEl.style.transform = "rotate(" + hDeg + "deg)";
            mEl.style.transform = "rotate(" + mDeg + "deg)";
            sEl.style.transform = "rotate(" + sDeg + "deg)";
            dateEl.innerHTML = date + "/" + month + "/" + year;
            dayEl.innerHTML = day;
        }

        setInterval("clock()", 100);
    </script>
    <script>
        var dialLines = document.getElementsByClassName('diallines1');
        var clockEl = document.getElementsByClassName('clock1')[0];

        for (var i = 1; i < 60; i++) {
            clockEl.innerHTML += "<div class='diallines1'></div>";
            dialLines[i].style.transform = "rotate(" + 6 * i + "deg)";
        }

        function clock1() {
            var weekday = [
                "Sunday",
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday",
                "Saturday"
            ];

            // Create a new Date object
            var d = new Date();

            // Convert to America/New_York timezone
            var nyTime = new Date(d.toLocaleString("en-US", {
                timeZone: "America/New_York"
            }));

            // Extract hours, minutes, seconds, date, month, and year
            var h = nyTime.getHours(),
                m = nyTime.getMinutes(),
                s = nyTime.getSeconds(),
                date = nyTime.getDate(),
                month = nyTime.getMonth() + 1,
                year = nyTime.getFullYear();

            var hDeg = h * 30 + m * (360 / 720),
                mDeg = m * 6 + s * (360 / 3600),
                sDeg = s * 6;

            var hEl = document.querySelector('.hour-hand1'),
                mEl = document.querySelector('.minute-hand1'),
                sEl = document.querySelector('.second-hand1'),
                dateEl = document.querySelector('.date1'),
                dayEl = document.querySelector('.day1');

            var day = weekday[nyTime.getDay()];

            if (month < 9) {
                month = "0" + month;
            }

            hEl.style.transform = "rotate(" + hDeg + "deg)";
            mEl.style.transform = "rotate(" + mDeg + "deg)";
            sEl.style.transform = "rotate(" + sDeg + "deg)";
            dateEl.innerHTML = date + "/" + month + "/" + year;
            dayEl.innerHTML = day;
        }

        setInterval(clock1, 1000); // Execute clock function every second
    </script>
    <script>
        var dialLines = document.getElementsByClassName('diallines2');
        var clockEl = document.getElementsByClassName('clock2')[0];

        for (var i = 1; i < 60; i++) {
            clockEl.innerHTML += "<div class='diallines2'></div>";
            dialLines[i].style.transform = "rotate(" + 6 * i + "deg)";
        }

        function clock2() {
            var weekday = [
                "Sunday",
                "Monday",
                "Tuesday",
                "Wednesday",
                "Thursday",
                "Friday",
                "Saturday"
            ]; Monthly Goal Target

            // Create a new Date object
            var d = new Date();

            // Convert to America/New_York timezone
            var nyTime = new Date(d.toLocaleString("en-US", {
                timeZone: "America/New_York"
            }));

            // Extract hours, minutes, seconds, date, month, and year
            var h = nyTime.getHours(),
                m = nyTime.getMinutes(),
                s = nyTime.getSeconds(),
                date = nyTime.getDate(),
                month = nyTime.getMonth() + 1,
                year = nyTime.getFullYear();

            var hDeg = h * 30 + m * (360 / 720),
                mDeg = m * 6 + s * (360 / 3600),
                sDeg = s * 6;

            var hEl = document.querySelector('.hour-hand2'),
                mEl = document.querySelector('.minute-hand2'),
                sEl = document.querySelector('.second-hand2'),
                dateEl = document.querySelector('.date2'),
                dayEl = document.querySelector('.day2');

            var day = weekday[nyTime.getDay()];

            if (month < 9) {
                month = "0" + month;
            }

            hEl.style.transform = "rotate(" + hDeg + "deg)";
            mEl.style.transform = "rotate(" + mDeg + "deg)";
            sEl.style.transform = "rotate(" + sDeg + "deg)";
            dateEl.innerHTML = date + "/" + month + "/" + year;
            dayEl.innerHTML = day;
        }

        setInterval(clock2, 1000); // Execute clock function every second
    </script>
    <script>
        // Define JavaScript variable with the data
        var formData = {
            totalForms: {{ $total_forms }},
            pipelineCall: {{ $pipeline_call }},
            intrestedCall: {{ $intrested_call }},
            won: {{ $total_call }},

            month_forms: {{ $month_forms }},
            month_pipeline: {{ $month_pipeline }},
            month_intrested: {{ $month_intrested }},
            month_won: {{ $totalmonth_call }}
        };
    </script>
    <script>
  let target = {{ $targetValue ?? 0 }};
  let achieved = {{ $achievedLeads ?? 0 }};
  let remaining = target - achieved;
  let percent = target > 0 ? Math.round((achieved / target) * 100) : 0;

  document.getElementById("goalPercent").innerText = percent + "%";
  document.getElementById("targetVal").innerText = target;
  document.getElementById("achievedVal").innerText = achieved;
  document.getElementById("remainingVal").innerText = remaining;

  let circumference = 440;

  let steps = [
    document.querySelector(".step-1"),
    document.querySelector(".step-2"),
    document.querySelector(".step-3"),
    document.querySelector(".step-4")
  ];

  // Reset all
  steps.forEach(s => s.style.strokeDashoffset = circumference);

  // Fill according to percentage
  if (percent > 0) {
    let offset = circumference - (circumference * percent) / 100;
    steps[Math.min(Math.floor(percent / 25), 3)].style.strokeDashoffset = offset;
  }
</script>

    
@endsection
