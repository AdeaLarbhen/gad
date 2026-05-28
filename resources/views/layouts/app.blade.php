<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <link rel="icon" type="image/jpeg" href="{{ asset('images/mswdlogo.jpg') }}">
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>MSWD GAD System</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

<style>
/* ================= ROOT VARIABLES ================= */
:root {
    --sidebar-bg: #0b1b3a;
    --sidebar-width: 230px;
    --topbar-bg: #1e3a8a;
    --topbar-height: 60px;
    --footer-height: 40px;
    --accent-blue: #2563eb;
    --bg-gray: #f4f6f8;
    --text-main: #111827;
    --transition-speed: 0.25s;
}

/* ================= RESET ================= */
* { box-sizing: border-box; }

body {
    margin: 0;
    background: var(--bg-gray);
    font-family: 'Inter', system-ui, -apple-system, sans-serif;
    color: var(--text-main);
    line-height: 1.5;
}

/* ================= LOADING ================= */
#loadingScreen {
    position: fixed;
    inset: 0;
    background: linear-gradient(135deg, var(--sidebar-bg), var(--topbar-bg));
    display: flex;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    z-index: 9999;
    color: #fff;
}

.loader-circle {
    width: 48px;
    height: 48px;
    border: 4px solid rgba(255,255,255,0.1);
    border-top: 4px solid #fff;
    border-radius: 50%;
    animation: spin 0.8s cubic-bezier(0.4, 0, 0.2, 1) infinite;
    margin-bottom: 1rem;
}

@keyframes spin { to { transform: rotate(360deg); } }

/* ================= SIDEBAR ================= */
.sidebar {
    width: var(--sidebar-width);
    background: var(--sidebar-bg);
    position: fixed;
    top: 0; bottom: 0; left: 0;
    display: flex;
    flex-direction: column;
    z-index: 1100;
    box-shadow: 2px 0 10px rgba(0,0,0,0.1);
}

.sidebar-content {
    flex: 1;
    overflow-y: auto;
    padding-top: calc(var(--topbar-height) + 10px);
}

.sidebar-footer {
    padding: 12px;
    border-top: 1px solid rgba(255,255,255,0.08);
    background: rgba(0,0,0,0.2);
}

.sidebar-title {
    padding: 12px 20px 6px;
    font-size: 10px;
    font-weight: 800;
    color: rgba(255,255,255,0.4);
    text-transform: uppercase;
    letter-spacing: 1px;
}

.sidebar a {
    display: flex;
    align-items: center;
    gap: 12px;
    padding: 10px 16px;
    margin: 2px 10px;
    color: rgba(255,255,255,0.8);
    text-decoration: none;
    border-radius: 8px;
    font-size: 14px;
    transition: all var(--transition-speed);
    overflow: hidden;
}

.sidebar a span {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar a:hover {
    background: rgba(255,255,255,0.1);
    color: #fff;
}

.sidebar a.active {
    background: var(--accent-blue);
    color: #fff;
}

.sidebar-icon {
    width: 18px;
    height: 18px;
    filter: brightness(0) invert(1);
    opacity: 0.8;
}

.menu-arrow {
    margin-left: auto;
    transition: transform 0.3s ease;
    font-style: normal;
}

.sidebar-content {
    position: relative;
}

/* =========================
   NEON DIGITAL HEADER (WHITE TEXT)
   + PARTICLE BACKGROUND
========================= */

.sidebar-datetime {
    position: absolute;
    top: 0;
    left: 0;
    right: 0;

    padding: 10px 12px;
    text-align: center;

    background: #0b1220;
    border-bottom: 1px solid rgba(255, 255, 255, 0.08);

    z-index: 20;
    overflow: hidden;
}

/* DATE (WHITE) */
.sidebar-datetime #sidebar-date {
    font-size: 10px;
    letter-spacing: 2px;
    text-transform: uppercase;

    color: rgba(255, 255, 255, 0.65);

    position: relative;
    z-index: 2;
}

/* TIME (WHITE + CLEAN DIGITAL LOOK) */
.sidebar-datetime #sidebar-time {
    font-size: 16px;
    font-weight: 800;

    color: #ffffff;

    font-variant-numeric: tabular-nums;

    text-shadow: 0 0 6px rgba(255, 255, 255, 0.15);

    position: relative;
    z-index: 2;
}

/* =========================
   PARTICLE BACKGROUND
========================= */

/* dotted moving grid */
.sidebar-datetime::before {
    content: "";
    position: absolute;
    inset: 0;

    background-image: radial-gradient(circle, rgba(255,255,255,0.12) 1px, transparent 1px);
    background-size: 18px 18px;

    opacity: 0.25;
    animation: particleMove 14s linear infinite;

    z-index: 0;
}

/* soft ambient glow */
.sidebar-datetime::after {
    content: "";
    position: absolute;
    inset: -20px;

    background: radial-gradient(circle at 30% 50%, rgba(255,255,255,0.08), transparent 60%),
                radial-gradient(circle at 70% 50%, rgba(255,255,255,0.05), transparent 60%);

    animation: glowPulse 8s ease-in-out infinite;

    z-index: 0;
}

/* =========================
   ANIMATIONS
========================= */

@keyframes particleMove {
    0% {
        transform: translateY(0px);
    }
    100% {
        transform: translateY(-18px);
    }
}

@keyframes glowPulse {
    0%, 100% {
        opacity: 0.4;
        transform: scale(1);
    }
    50% {
        opacity: 0.7;
        transform: scale(1.05);
    }
}

.open .menu-arrow { transform: rotate(90deg); }

.sub-menu {
    max-height: 0;
    overflow: hidden;
    transition: max-height 0.3s ease-out;
    background: rgba(0,0,0,0.15);
}

.sub-menu.show { max-height: 800px; }

.sub-menu a {
    padding-left: 45px;
    font-size: 13px;
    color: rgba(255,255,255,0.65);
}

.sidebar-badge {
    margin-left: auto;
    min-width: 20px;
    height: 20px;
    padding: 0 6px;
    border-radius: 999px;
    background: #dc2626;
    color: #fff;
    font-size: 11px;
    font-weight: 800;
    line-height: 20px;
    text-align: center;
}

/* ================= TOPBAR ================= */
.topbar {
    position: fixed;
    top: 0; left: var(--sidebar-width); right: 0;
    height: var(--topbar-height);
    background: var(--topbar-bg);
    color: #fff;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    z-index: 1050;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.topbar-left {
    display: flex;
    align-items: center;
    gap: 15px;
}

.topbar-search {
    position: relative;
    width: min(460px, 42vw);
    margin-left: auto;
    margin-right: 18px;
}

.topbar-search input {
    width: 100%;
    height: 40px;
    border: 1px solid rgba(255,255,255,0.22);
    border-radius: 999px;
    background: rgba(255,255,255,0.12);
    color: #fff;
    padding: 0 42px 0 16px;
    outline: none;
    font-size: 13px;
    transition: background .2s ease, border-color .2s ease, box-shadow .2s ease;
}

.topbar-search input::placeholder { color: rgba(255,255,255,0.72); }

.topbar-search input:focus {
    background: rgba(255,255,255,0.18);
    border-color: rgba(255,255,255,0.55);
    box-shadow: 0 0 0 4px rgba(147,197,253,0.18);
}

.topbar-search button {
    position: absolute;
    right: 6px;
    top: 50%;
    transform: translateY(-50%);
    width: 30px;
    height: 30px;
    border: 0;
    border-radius: 999px;
    background: rgba(255,255,255,0.18);
    color: #fff;
    cursor: pointer;
}

.topbar-search-results {
    position: absolute;
    top: calc(100% + 10px);
    left: 0;
    right: 0;
    background: #fff;
    color: #111827;
    border: 1px solid #dbe4ef;
    border-radius: 12px;
    box-shadow: 0 18px 40px rgba(15, 23, 42, .18);
    overflow: hidden;
    display: none;
    max-height: 420px;
    overflow-y: auto;
}

.topbar-search-results.show { display: block; }

.topbar-search-item {
    display: block;
    padding: 11px 14px;
    text-decoration: none;
    color: #111827;
    border-bottom: 1px solid #eef2f7;
}

.topbar-search-item:hover,
.topbar-search-item.active { background: #eff6ff; }

.topbar-search-type {
    font-size: 10px;
    font-weight: 800;
    color: #1d4ed8;
    text-transform: uppercase;
    letter-spacing: .04em;
}

.topbar-search-label {
    font-size: 13px;
    font-weight: 700;
    margin-top: 2px;
}

.topbar-search-subtitle {
    font-size: 12px;
    color: #64748b;
    margin-top: 1px;
}

.topbar-logo {
    width: 40px;
    height: 40px;
    background: #fff;
    border-radius: 8px;
    padding: 3px;
}

.topbar-logo img {
    width: 100%; height: 100%;
    object-fit: contain;
}

/* ================= USER DROPDOWN ================= */
.user-menu { position: relative; width: 100%; }

.user-btn {
    width: 100%;
    background: rgba(255,255,255,0.05);
    border: 1px solid rgba(255,255,255,0.1);
    color: #fff;
    padding: 10px 14px;
    text-align: left;
    cursor: pointer;
    border-radius: 8px;
    font-size: 14px;
    display: flex;
    justify-content: space-between;
}

.dropdown {
    position: absolute;
    bottom: calc(100% + 10px);
    left: 0; right: 0;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 10px 25px rgba(0,0,0,0.2);
    display: none;
    z-index: 2000;
    overflow: hidden;
    border: 1px solid rgba(0,0,0,0.05);
}

.dropdown.show { display: block; animation: fadeInUp 0.2s ease; }

@keyframes fadeInUp {
    from { opacity: 0; transform: translateY(10px); }
    to { opacity: 1; transform: translateY(0); }
}

.dropdown a, .dropdown button {
    display: block;
    width: 100%;
    padding: 12px 16px;
    border: none;
    background: #fff;
    text-align: left;
    font-size: 13px;
    color: #374151;
    text-decoration: none;
    cursor: pointer;
}

.dropdown a:hover, .dropdown button:hover { background: #f9fafb; color: var(--accent-blue); }

/* ================= MAIN CONTENT ================= */
.main {
    margin-left: var(--sidebar-width);
    margin-top: var(--topbar-height);
    padding: 24px;
    min-height: calc(100vh - var(--topbar-height) - var(--footer-height));
}

/* ================= CARDS ================= */
.card-box {
    background: #fff;
    padding: 20px;
    border-radius: 12px;
    border: 1px solid rgba(0,0,0,0.05);
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1);
    transition: transform 0.2s ease, box-shadow 0.2s ease;
}

.card-box:hover {
    transform: translateY(-3px);
    box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1);
}

/* =========================
   CUSTOM SIDEBAR SCROLLBAR
========================= */

.sidebar-content {
    scrollbar-width: thin;              /* Firefox */
    scrollbar-color: rgba(96,165,250,0.6) transparent;
}

/* Chrome / Edge / Safari */
.sidebar-content::-webkit-scrollbar {
    width: 6px;
}

.sidebar-content::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-content::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #3b82f6, #60a5fa);
    border-radius: 10px;
    border: 1px solid rgba(255,255,255,0.08);
}

.sidebar-content::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #60a5fa, #93c5fd);
}

/* optional subtle glow */
.sidebar-content::-webkit-scrollbar-thumb {
    box-shadow: 0 0 6px rgba(96,165,250,0.4);
}

/* ================= SHINY EFFECT ================= */
.shiny-icon { position: relative; overflow: hidden; }
.shiny-icon::before {
    content: "";
    position: absolute;
    top: 0; left: -100%;
    width: 50%; height: 100%;
    background: linear-gradient(120deg, transparent, rgba(255,255,255,0.3), transparent);
    transform: skewX(-25deg);
    animation: shine 10s infinite;
}

@keyframes shine {
    0% { left: -100%; }
    20% { left: 100%; }
    100% { left: 100%; }
}

/* ================= FOOTER ================= */
.footer {
    position: fixed;
    bottom: 0; left: var(--sidebar-width); right: 0;
    height: var(--footer-height);
    background: #fff;
    border-top: 1px solid #e5e7eb;
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 0 20px;
    font-size: 12px;
    color: #6b7280;
    z-index: 1000;
}

</style>
</head>

<body>
@php
    $authUser = Auth::user();
    $canAccess = fn (string $module, string $action = 'view') => $authUser?->canAccess($module, $action);
    $pendingApprovalCount = 0;

    if ($authUser?->isHeadOffice()) {
        $pendingApprovalCount = collect(config('mswd.approval_models'))
            ->sum(fn ($config) => $config['class']::where('application_status', 'Pending')->count());
    }
@endphp

<!-- LOADING SCREEN -->
<div id="loadingScreen">
    <div class="loader-circle"></div>
    <div style="font-weight: 500; letter-spacing: 0.5px;">MSWD GAD System</div>
</div>

<!-- SIDEBAR -->
<aside class="sidebar">
    <div class="sidebar-content"><div class="sidebar-datetime">
    <div id="sidebar-date"></div>
    <div id="sidebar-time"></div>
</div>

        <div class="sidebar-title">Main Menu</div>

        @if($canAccess('dashboard'))
        <a href="{{ route('dashboard') }}" class="sidebar-link {{ request()->routeIs('dashboard') ? 'active' : '' }}">
            <img src="{{ asset('images/dashboard.png') }}" class="sidebar-icon">
            <span>Dashboard</span>
        </a>
        @endif

        <!-- Application Submenu -->
        @if($canAccess('clients') || $canAccess('residents') || $canAccess('general-intake') || $canAccess('indigency-scorecard') || $canAccess('scholarship-application') || $canAccess('scholarship-indigency') || $canAccess('pwd-cash-gift'))
        @php
            $applicationsOpen = request()->routeIs('clients.*')
                || request()->routeIs('residents.*')
                || request()->routeIs('applications.*')
                || request()->routeIs('general-intake.*')
                || request()->routeIs('indigency-scorecard.*')
                || request()->routeIs('scholarship-application.*')
                || request()->routeIs('scholarship-indigency.*')
                || request()->routeIs('pwd-cash-gift.*');
        @endphp
        <div class="menu-group">
            <a href="javascript:void(0)" onclick="toggleMenu('applicationMenu', this)" class="sidebar-link {{ $applicationsOpen ? 'active open' : '' }}">
                <img src="{{ asset('images/applications.png') }}" class="sidebar-icon">
                <span>Applications</span>
                <i class="menu-arrow">›</i>
            </a>
            <div id="applicationMenu" class="sub-menu {{ $applicationsOpen ? 'show' : '' }}">
                @if($canAccess('clients'))
                <a href="{{ route('clients.index') }}">All Records</a>
                @endif
                @if($canAccess('residents'))
                <a href="{{ route('residents.index') }}">Resident Registry</a>
                @endif
                <hr style="border: 0; border-top: 1px solid rgba(255,255,255,0.05); margin: 5px 0;">
                @if($canAccess('general-intake'))
                <a href="{{ route('general-intake.index') }}">General Intake Form</a>
                @endif
                @if($canAccess('indigency-scorecard'))
                <a href="{{ route('indigency-scorecard.index') }}">Indigency Scorecard</a>
                @endif
                @if($canAccess('scholarship-application'))
                <a href="{{ route('scholarship-application.index') }}">Scholarship Application</a>
                @endif
                @if($canAccess('scholarship-indigency'))
                <a href="{{ route('scholarship-indigency.index') }}">Scholarship Indigency</a>
                @endif
                @if($canAccess('pwd-cash-gift'))
                <a href="{{ route('pwd-cash-gift.index') }}">PWD Cash Gift</a>
                @endif
                @if($canAccess('clients'))
                @php
                    $forms = [
                        'scholarship-indigency' => 'Scholarship Indigency',
                        'aics-info-sheet' => 'AICS Info Sheet',
                        'ineligibility-certificate' => 'Ineligibility Cert',
                        'pwd-registry' => 'PWD Registry',
                        'identification-registration' => 'ID Registration',
                        'solo-parent-annex-b' => 'Solo Parent Annex B',
                        'solo-parent-application' => 'Solo Parent App',
                        'application-form' => 'General App Form'
                    ];
                @endphp
                @foreach($forms as $slug => $label)
                    <a href="{{ route('applications.show', $slug) }}">{{ $label }}</a>
                @endforeach
                @endif
            </div>
        </div>
        @endif

        <div class="sidebar-title">Management</div>

        @if($canAccess('approvals') && $authUser?->isHeadOffice())
        <a href="{{ route('approvals.pending') }}" class="sidebar-link shiny-icon {{ request()->routeIs('approvals.*') ? 'active' : '' }}">
            <img src="{{ asset('images/applications.png') }}" class="sidebar-icon">
            <span>Pending Applications</span>
            @if($pendingApprovalCount > 0)
                <span class="sidebar-badge">{{ $pendingApprovalCount }}</span>
            @endif
        </a>
        @endif

        @if($canAccess('leave-requests'))
        <a href="{{ route('leave-requests.index') }}" class="sidebar-link shiny-icon {{ request()->routeIs('leave-requests.*') ? 'active' : '' }}">
            <img src="{{ asset('images/applications.png') }}" class="sidebar-icon">
            <span>Leave Management</span>
        </a>
        @endif

        @if($canAccess('users'))
        <a href="javascript:void(0)" onclick="toggleMenu('userMenu', this)" class="sidebar-link shiny-icon">
            <img src="{{ asset('images/users.png') }}" class="sidebar-icon">
            <span>Users</span> <i class="menu-arrow">›</i>
        </a>
        <div id="userMenu" class="sub-menu">
            <a href="{{ route('users.index') }}">User List</a>
        </div>
        @endif

        @if($canAccess('forms'))
        <a href="javascript:void(0)" onclick="toggleMenu('formsMenu', this)" class="sidebar-link shiny-icon">
            <img src="{{ asset('images/forms.png') }}" class="sidebar-icon">
            <span>Forms</span> <i class="menu-arrow">›</i>
        </a>
        <div id="formsMenu" class="sub-menu">
            <a href="{{ route('forms.index') }}">Manage Forms</a>
        </div>
        @endif

        @if($canAccess('import-export'))
        <a href="javascript:void(0)" onclick="toggleMenu('importMenu', this)" class="sidebar-link shiny-icon">
            <img src="{{ asset('images/import-export.png') }}" class="sidebar-icon">
            <span>Data Exchange</span> <i class="menu-arrow">›</i>
        </a>
        <div id="importMenu" class="sub-menu">
            <a href="{{ route('import-export.index') }}">Import/Export Hub</a>
        </div>
        @endif

        @if($canAccess('activity'))
        <a href="{{ route('activity.index') }}" class="sidebar-link shiny-icon">
            <img src="{{ asset('images/dashboard.png') }}" class="sidebar-icon">
            <span>System Activity</span>
        </a>
        @endif

    </div>

    @auth
    <div class="sidebar-footer">
        <div class="user-menu">
            <button type="button" class="user-btn" onclick="toggleUserMenu(event)">
                <span>{{ Auth::user()->name }}</span>
                <span style="font-size: 10px;">▼</span>
            </button>

            <div id="userDropdown" class="dropdown">
                <a href="{{ route('profile.edit') }}">My Profile</a>
                @if($canAccess('settings'))
                    <a href="{{ route('settings.index') }}">System Settings</a>
                @endif
                <hr style="margin: 4px 0; border: 0; border-top: 1px solid #eee;">
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="logout-btn">Sign Out</button>
                </form>
            </div>
        </div>
    </div>
    @endauth
</aside>

<!-- TOPBAR -->
<header class="topbar">
    <div class="topbar-left">
        <div class="topbar-logo">
            <img src="{{ asset('images/mswdlogo.jpg') }}" alt="MSWD logo">
        </div>
        <div>
            <div style="font-weight: 700; font-size: 14px; letter-spacing: 0.3px;">MUNICIPAL SOCIAL WELFARE AND DEVELOPMENT</div>
            <div style="font-size: 10px; opacity: 0.8; font-weight: 500;">GENDER AND DEVELOPMENT UNIT</div>
        </div>
    </div>

    @auth
        @if($canAccess('dashboard'))
            <form class="topbar-search" action="{{ route('dashboard') }}" method="GET" role="search" autocomplete="off">
                <input
                    type="search"
                    id="globalSearchInput"
                    name="search"
                    value="{{ request('search') }}"
                    placeholder="Search names, records, applications..."
                    aria-label="Search names, records, and applications">
                <button type="submit" aria-label="Search">&#128269;</button>
                <div id="globalSearchResults" class="topbar-search-results" role="listbox"></div>
            </form>
        @endif
    @endauth
</header>

<!-- MAIN CONTENT -->
<main class="main">
    @isset($slot)
        {{ $slot }}
    @else
        @yield('content')
    @endisset
</main>

<!-- FOOTER -->
<footer class="footer">
    <div style="font-weight: 600;">MSWD GAD SYSTEM</div>
    <div id="clock" style="font-family: 'Courier New', monospace; font-weight: bold;"></div>
</footer>

<script>
/**
 * UI CONTROLS
 */

// Loading Screen Fade Out
window.addEventListener('load', () => {
    const loader = document.getElementById('loadingScreen');
    if (loader) {
        loader.style.transition = 'opacity 0.5s ease';
        loader.style.opacity = '0';
        setTimeout(() => loader.style.display = 'none', 500);
    }
});

// Failsafe for loader
setTimeout(() => {
    const loader = document.getElementById('loadingScreen');
    if (loader && loader.style.display !== 'none') {
        loader.style.display = 'none';
    }
}, 4000);

// Sidebar Submenus
function toggleMenu(id, el) {
    const menu = document.getElementById(id);
    if (!menu) return;

    const isShowing = menu.classList.contains('show');

    // Toggle menu
    menu.classList.toggle('show');
    el.classList.toggle('open');
}

// User Profile Dropdown
function toggleUserMenu(e) {
    if (e) e.stopPropagation();
    const dropdown = document.getElementById('userDropdown');
    if (dropdown) dropdown.classList.toggle('show');
}

// Global Click Listener for Dropdowns
document.addEventListener('click', (e) => {
    const userDropdown = document.getElementById('userDropdown');
    if (userDropdown && !e.target.closest('.user-menu')) {
        userDropdown.classList.remove('show');
    }

    const searchResults = document.getElementById('globalSearchResults');
    if (searchResults && !e.target.closest('.topbar-search')) {
        searchResults.classList.remove('show');
    }
});

// Smooth global search for names, records, and application modules.
const globalSearchInput = document.getElementById('globalSearchInput');
const globalSearchResults = document.getElementById('globalSearchResults');
let globalSearchTimer = null;

function escapeHtml(value) {
    return String(value || '').replace(/[&<>"']/g, (char) => ({
        '&': '&amp;',
        '<': '&lt;',
        '>': '&gt;',
        '"': '&quot;',
        "'": '&#039;',
    }[char]));
}

function renderGlobalSearchResults(groups) {
    if (!globalSearchResults) return;

    const items = [
        ...(groups.modules || []).map(item => ({ ...item, type: 'Module' })),
        ...(groups.clients || []),
        ...(groups.intakes || []),
        ...(groups.scorecards || []),
        ...(groups.scholarships || []),
        ...(groups.pwdCashGifts || []),
    ].slice(0, 12);

    if (!items.length) {
        globalSearchResults.innerHTML = '<div class="topbar-search-item"><div class="topbar-search-label">No matches found</div><div class="topbar-search-subtitle">Try a name, phone number, school, module, or application type.</div></div>';
        globalSearchResults.classList.add('show');
        return;
    }

    globalSearchResults.innerHTML = items.map(item => `
        <a class="topbar-search-item" href="${escapeHtml(item.url)}">
            <div class="topbar-search-type">${escapeHtml(item.type || 'Record')}</div>
            <div class="topbar-search-label">${escapeHtml(item.label || 'Untitled')}</div>
            ${item.subtitle ? `<div class="topbar-search-subtitle">${escapeHtml(item.subtitle)}</div>` : ''}
        </a>
    `).join('');
    globalSearchResults.classList.add('show');
}

if (globalSearchInput && globalSearchResults) {
    globalSearchInput.addEventListener('input', function () {
        clearTimeout(globalSearchTimer);
        const query = globalSearchInput.value.trim();

        if (query.length < 2) {
            globalSearchResults.classList.remove('show');
            globalSearchResults.innerHTML = '';
            return;
        }

        globalSearchTimer = setTimeout(async () => {
            const url = new URL('{{ route('dashboard') }}', window.location.origin);
            url.searchParams.set('search', query);
            url.searchParams.set('ajax', '1');

            try {
                const response = await fetch(url, { headers: { 'Accept': 'application/json' } });
                if (!response.ok) return;
                renderGlobalSearchResults(await response.json());
            } catch (error) {
                globalSearchResults.classList.remove('show');
            }
        }, 180);
    });

    globalSearchInput.addEventListener('keydown', function (event) {
        const items = Array.from(globalSearchResults.querySelectorAll('.topbar-search-item[href]'));
        const active = globalSearchResults.querySelector('.topbar-search-item.active');
        let index = active ? items.indexOf(active) : -1;

        if (event.key === 'ArrowDown' && items.length) {
            event.preventDefault();
            index = (index + 1) % items.length;
        } else if (event.key === 'ArrowUp' && items.length) {
            event.preventDefault();
            index = (index - 1 + items.length) % items.length;
        } else if (event.key === 'Enter' && active) {
            event.preventDefault();
            window.location.href = active.href;
            return;
        } else if (event.key === 'Escape') {
            globalSearchResults.classList.remove('show');
            return;
        } else {
            return;
        }

        items.forEach(item => item.classList.remove('active'));
        items[index].classList.add('active');
    });
}

// Real-time Clock (DATE + TIME)
function updateClock() {
    const clockEl = document.getElementById('clock');
    if (clockEl) {
        const now = new Date();

        clockEl.innerText = now.toLocaleString('en-US', { 
            hour12: true,
            year: 'numeric',
            month: 'long',   // Full month (e.g., May)
            day: '2-digit',
            hour: '2-digit',
            minute: '2-digit',
            second: '2-digit'
        });
    }
}

// Run clock
setInterval(updateClock, 1000);
updateClock();
</script>
<script>
function updateSidebarDateTime() {
    const now = new Date();

    const options = { year: 'numeric', month: 'long', day: 'numeric' };
    const date = now.toLocaleDateString('en-US', options);

    const time = now.toLocaleTimeString();

    document.getElementById('sidebar-date').textContent = date;
    document.getElementById('sidebar-time').textContent = time;
}

updateSidebarDateTime();
setInterval(updateSidebarDateTime, 1000);
</script>
</body>
</html>
