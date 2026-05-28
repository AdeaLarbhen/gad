<x-app-layout>

@php
    $today = \Carbon\Carbon::now();

    $month = request('month', $today->month);
    $year = request('year', $today->year);

    $current = \Carbon\Carbon::create($year, $month, 1);
    $start = $current->copy()->startOfMonth();
    $daysInMonth = $start->daysInMonth;

    $appointmentDates = collect($appointments ?? [])
        ->pluck('appointment_date')
        ->map(fn($d) => \Carbon\Carbon::parse($d)->format('Y-m-d'))
        ->toArray();

    $upcomingAppointmentReminders = \App\Models\Appointment::whereDate('appointment_date', '>=', now()->toDateString())
        ->orderBy('appointment_date', 'asc')
        ->limit(8)
        ->get();
    $upcomingReminderCount = $upcomingAppointmentReminders->count();
@endphp

<style>
    .notif-card {
        position: relative;
        overflow: visible;
    }

    .notif-wrapper {
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 14px;
        position: relative;
    }

    .notif-trigger {
        width: 42px;
        height: 42px;
        border: 1px solid #dbeafe;
        border-radius: 999px;
        background: #eff6ff;
        color: #1e3a8a;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        font-size: 0;
        cursor: pointer;
        transition: background .2s ease, border-color .2s ease, color .2s ease;
    }

    .notif-trigger::before {
        content: "\1F514";
        font-size: 20px;
        line-height: 1;
    }

    .notif-trigger:hover,
    .notif-trigger[aria-expanded="true"] {
        background: #1e3a8a;
        border-color: #1e3a8a;
        color: #fff;
    }

    .notif-badge {
        position: absolute;
        top: -7px;
        right: -7px;
        min-width: 20px;
        height: 20px;
        padding: 0 6px;
        border-radius: 999px;
        background: #dc2626;
        color: #fff;
        border: 2px solid #fff;
        font-size: 11px;
        font-weight: 800;
        line-height: 16px;
        text-align: center;
    }

    .notif-panel {
        position: absolute;
        top: calc(100% + 12px);
        right: 0;
        width: min(340px, calc(100vw - 48px));
        max-height: 360px;
        overflow-y: auto;
        background: #fff;
        border: 1px solid #e5e7eb;
        border-radius: 10px;
        box-shadow: 0 18px 35px rgba(15, 23, 42, .18);
        padding: 8px;
        z-index: 1300;
    }

    .notif-panel.hidden {
        display: none;
    }

    .notif-item {
        padding: 10px 12px;
        border-radius: 8px;
        border-bottom: 1px solid #f1f5f9;
    }

    .notif-item:last-child {
        border-bottom: 0;
    }

    .appointment-modal {
        z-index: 2000;
    }
</style>

<div class="grid grid-cols-12 gap-6">

    <div class="col-span-8">
        <div class="card-box" style="display:flex;justify-content:space-between;align-items:center;border-left:5px solid #1e3a8a;padding:22px;">
            <div>
                <div style="font-size:22px;font-weight:800;">Dashboard Overview</div>
                <div style="font-size:13px;color:#6b7280;">Statistics Summary</div>
            </div>
        </div>
    </div>

    <div class="col-span-4">
        <div class="card-box notif-card" id="dashboardNotifCard">
            <div class="notif-wrapper">
                <div>
                    <div style="font-size:16px;font-weight:700;">Reminders</div>
                    <div style="font-size:13px;color:#6b7280;">Upcoming Appointments</div>
                </div>

                <button
                    type="button"
                    class="notif-trigger"
                    id="dashboardNotifTrigger"
                    aria-label="Toggle reminders"
                    aria-controls="dashboardNotifPanel"
                    aria-expanded="false">
                    🔔
                </button>

                @if($upcomingReminderCount > 0)
                    <span class="notif-badge">{{ $upcomingReminderCount }}</span>
                @endif
            </div>

            <div class="notif-panel hidden" id="dashboardNotifPanel">
                @forelse($upcomingAppointmentReminders as $reminder)
                    <div class="notif-item">
                        <div style="font-size:12px;font-weight:700;color:#1e3a8a;">
                            {{ \Carbon\Carbon::parse($reminder->appointment_date)->format('M d, Y') }}
                        </div>
                        <div style="font-size:13px;color:#334155;">
                            {{ $reminder->title ?: 'Appointment reminder' }}
                        </div>
                    </div>
                @empty
                    <div class="notif-item" style="color:#64748b;">No upcoming appointments.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- ================= LEFT  ================= -->
    <div class="col-span-8 flex flex-col gap-5">

        <!-- ================= STATS ================= -->
        <div class="card-box">
            <div class="grid grid-cols-4 gap-4">

                <div class="card-box flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center bg-gray-100 rounded-xl">
                        <img src="{{ asset('images/totalclients.png') }}" class="w-6 h-6">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">{{ $total }}</h2>
                        <p class="text-gray-500 text-sm">Total Clients</p>
                    </div>
                </div>

                <div class="card-box flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center bg-gray-100 rounded-xl">
                        <img src="{{ asset('images/male.png') }}" class="w-6 h-6">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">{{ $male }}</h2>
                        <p class="text-gray-500 text-sm">Male</p>
                    </div>
                </div>

                <div class="card-box flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center bg-gray-100 rounded-xl">
                        <img src="{{ asset('images/female.png') }}" class="w-6 h-6">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">{{ $female }}</h2>
                        <p class="text-gray-500 text-sm">Female</p>
                    </div>
                </div>

                <div class="card-box flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center bg-gray-100 rounded-xl">
                        <img src="{{ asset('images/youth.png') }}" class="w-6 h-6">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">{{ $youth }}</h2>
                        <p class="text-gray-500 text-sm">Youth</p>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-3 gap-4 mt-4">
                <div class="card-box flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center bg-gray-100 rounded-xl">
                        <img src="{{ asset('images/senior.png') }}" class="w-6 h-6">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">{{ $senior }}</h2>
                        <p class="text-gray-500 text-sm">Senior Citizens</p>
                    </div>
                </div>

                <div class="card-box flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center bg-gray-100 rounded-xl">
                        <img src="{{ asset('images/soloparent.png') }}" class="w-6 h-6">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">{{ $solo_parent }}</h2>
                        <p class="text-gray-500 text-sm">Solo Parent</p>
                    </div>
                </div>

                <div class="card-box flex items-center gap-3">
                    <div class="w-11 h-11 flex items-center justify-center bg-gray-100 rounded-xl">
                        <img src="{{ asset('images/pwd.png') }}" class="w-6 h-6">
                    </div>
                    <div>
                        <h2 class="text-xl font-bold">{{ $pwd }}</h2>
                        <p class="text-gray-500 text-sm">PWD</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- ================= APPLICATION MODULE STATS ================= -->
        <div class="card-box">
            <div class="flex items-center justify-between mb-3">
                <h2 class="text-lg font-bold">Application Modules Statistics</h2>
                <span class="text-xs text-gray-500">Application Count</span>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                @foreach(($applicationModuleStats ?? []) as $module)
                    <a href="{{ $module['url'] }}"
                       class="border rounded-xl p-3 bg-gray-50 hover:bg-blue-50 hover:border-blue-200 transition block">
                        <div class="text-xs text-gray-500">{{ $module['label'] }}</div>
                        <div class="text-2xl font-bold text-gray-800 mt-1">{{ $module['count'] }}</div>
                        @if(!empty($module['hint']))
                            <div class="text-[11px] text-gray-500 mt-2 leading-snug">{{ $module['hint'] }}</div>
                        @endif
                        <div class="text-[11px] text-blue-700 mt-2">Open</div>
                    </a>
                @endforeach
            </div>
        </div>

        <!-- ================= RECENT ================= -->
        <div class="card-box">

            <div class="flex justify-between mb-3">
                <h2 class="text-lg font-bold">Recent Activity</h2>
                <a href="{{ route('clients.index') }}" class="text-blue-600 hover:underline">
                    View All
                </a>
            </div>

            <table class="w-full text-sm border">
                <thead>
                <tr class="bg-gray-100">
                    <th class="p-2 border">Name</th>
                    <th class="p-2 border">Gender</th>
                    <th class="p-2 border">Age</th>
                    <th class="p-2 border">Category</th>
                    <th class="p-2 border">Date</th>
                </tr>
                </thead>

                <tbody>
                @forelse($recentClients as $client)
                    <tr class="hover:bg-gray-50">
                        <td class="p-2 border">{{ $client->full_name }}</td>
                        <td class="p-2 border">{{ $client->gender }}</td>
                        <td class="p-2 border">{{ $client->age }}</td>

                        <td class="p-2 border">
                            @php
                                if ($client->is_pwd) $category = 'PWD';
                                elseif ($client->is_solo_parent) $category = 'Solo Parent';
                                elseif ($client->is_indigenous) $category = 'Indigenous';
                                elseif ($client->sector) $category = $client->sector;
                                elseif ($client->category) $category = $client->category;
                                else $category = 'Unclassified';
                            @endphp
                            {{ $category }}
                        </td>

                        <td class="p-2 border">
                            {{ $client->created_at->format('M d, Y') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center p-4 text-gray-500">
                            No recent records
                        </td>
                    </tr>
                @endforelse
                </tbody>

            </table>

            @if($recentClients->hasPages())
                <div class="mt-3">
                    {{ $recentClients->links() }}
                </div>
            @endif

        </div>

    </div>

    <!-- ================= RIGHT SIDE ================= -->
    <div class="col-span-4 flex flex-col gap-5">

        <!-- CALENDAR -->
        <div class="card-box relative">

            <div class="flex justify-between items-center mb-3">
                <a href="?month={{ $current->copy()->subMonth()->month }}&year={{ $current->copy()->subMonth()->year }}"
                   class="px-3 py-1 bg-gray-100 rounded">◀</a>

                <h2 class="font-bold text-lg">{{ $current->format('F Y') }}</h2>

                <a href="?month={{ $current->copy()->addMonth()->month }}&year={{ $current->copy()->addMonth()->year }}"
                   class="px-3 py-1 bg-gray-100 rounded">▶</a>
            </div>

            <div class="grid grid-cols-7 text-center text-xs font-semibold text-gray-500 mb-2">
                <div>Sun</div><div>Mon</div><div>Tue</div>
                <div>Wed</div><div>Thu</div><div>Fri</div><div>Sat</div>
            </div>

            <div class="grid grid-cols-7 text-center text-sm gap-1">

                @for($i = 0; $i < $start->dayOfWeek; $i++)
                    <div></div>
                @endfor

                @for($day = 1; $day <= $daysInMonth; $day++)
                    @php
                        $date = $start->copy()->day($day)->format('Y-m-d');
                        $hasAppointment = in_array($date, $appointmentDates);
                    @endphp

                    <div class="h-9 flex items-center justify-center rounded border relative
                        {{ $hasAppointment ? 'bg-blue-600 text-white' : '' }}">

                        {{ $day }}

                        @if($hasAppointment)
                            <span class="absolute bottom-1 w-1.5 h-1.5 bg-white rounded-full"></span>
                        @endif
                    </div>
                @endfor

            </div>

            <button id="openAppointmentModal"
                class="absolute bottom-3 right-3 bg-blue-700 hover:bg-blue-800 text-white text-[11px] px-2.5 py-1 rounded-full shadow-sm">
                + Set Appointment
            </button>

        </div>

        <!-- UPCOMING -->
        <div class="card-box">

            <h2 class="text-lg font-bold mb-3">Upcoming Appointments</h2>

            <div class="space-y-2">

                @forelse($appointments as $appointment)
                    <div class="border-b pb-3 flex justify-between items-start gap-3">

                        <div class="flex-1">
                            <p class="font-medium text-gray-800">
                                📅 {{ \Carbon\Carbon::parse($appointment->appointment_date)->format('M d, Y') }}
                            </p>
                            <p class="text-xs text-gray-500">
                                {{ $appointment->title }}
                            </p>
                        </div>

                        <form action="{{ route('appointments.destroy', $appointment->id) }}"
                              method="POST"
                              onsubmit="return confirm('Delete this appointment?')">
                            @csrf
                            @method('DELETE')

                            <button class="text-xs px-2 py-1 bg-red-500 text-white rounded">
                                Delete
                            </button>
                        </form>

                    </div>
                @empty
                    <p class="text-gray-400 text-center py-2">No appointments yet</p>
                @endforelse

            </div>

        </div>

    </div>

</div>

<!-- MODAL -->
<div id="appointmentModal"
     class="appointment-modal hidden fixed inset-0 bg-black/50 flex items-center justify-center">

    <div class="bg-white p-6 rounded-lg w-96">

        <h2 class="text-lg font-bold mb-4">Set Appointment</h2>

        <form method="POST" action="{{ route('appointments.store') }}">
            @csrf

            <input type="date" name="appointment_date"
                   class="w-full border p-2 rounded mb-3" required>

            <input type="text" name="title"
                   class="w-full border p-2 rounded mb-3"
                   placeholder="Title">

            <div class="flex justify-end gap-2">
                <button type="button" onclick="closeModal()"
                        class="px-4 py-2 bg-gray-300 rounded">
                    Cancel
                </button>

                <button class="px-4 py-2 bg-blue-600 text-white rounded">
                    Save
                </button>
            </div>

        </form>

    </div>
</div>

<!-- SCRIPT -->
<script>
document.addEventListener('DOMContentLoaded', function () {

    // =======================
    // APPOINTMENT MODAL
    // =======================
    const btn = document.getElementById('openAppointmentModal');
    const modal = document.getElementById('appointmentModal');

    if (btn && modal) {
        btn.addEventListener('click', () => modal.classList.remove('hidden'));
    }

    window.closeModal = function () {
        if (modal) {
            modal.classList.add('hidden');
        }
    };

    // =======================
    // NOTIF BELL (ADDED FIX)
    // =======================
    const notifBtn = document.getElementById('dashboardNotifTrigger');
    const notifPanel = document.getElementById('dashboardNotifPanel');

    if (notifBtn && notifPanel) {

        const setNotifOpen = function (open) {
            notifPanel.classList.toggle('hidden', !open);
            notifBtn.setAttribute('aria-expanded', open ? 'true' : 'false');
        };

        // toggle panel on bell click
        notifBtn.addEventListener('click', function (e) {
            e.stopPropagation();
            setNotifOpen(notifPanel.classList.contains('hidden'));
        });

        // close when clicking outside
        document.addEventListener('click', function (e) {
            if (!notifPanel.contains(e.target) && !notifBtn.contains(e.target)) {
                setNotifOpen(false);
            }
        });

        // close on ESC key
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') {
                setNotifOpen(false);
            }
        });
    }

});
</script>

</x-app-layout>
