<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Audit Log Details
        </h2>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        {{-- HEADER --}}
        <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4">

            <div>
                <h2 class="text-2xl font-bold text-slate-100">
                    Audit Log Details
                </h2>

                <p class="text-sm text-slate-400 mt-1">
                    Complete information about this system activity.
                </p>
            </div>

            <a href="{{ route('admin.audit-logs.index') }}"
               class="bg-slate-700 hover:bg-slate-600 text-white px-5 py-3 rounded-lg text-sm">

                Back to Audit Logs

            </a>

        </div>


        {{-- ACTIVITY INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">

                <p class="text-xs text-slate-400 uppercase tracking-wider">
                    Activity
                </p>

                <h3 class="text-2xl font-bold text-blue-400 mt-2">
                    {{ ucfirst(str_replace('_', ' ', $auditLog->action)) }}
                </h3>

            </div>

            <div class="p-6 grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <p class="text-xs text-slate-400">User</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $auditLog->user?->name ?? 'System / Deleted User' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">User ID</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $auditLog->user_id ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Module</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ class_basename($auditLog->entity_type) }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Entity ID</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $auditLog->entity_id ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">IP Address</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $auditLog->ip_address ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Activity Date</p>
                    <p class="text-slate-100 font-medium mt-2">
                        {{ $auditLog->created_at?->format('d F Y, H:i:s') ?? '-' }}
                    </p>
                </div>

            </div>

        </div>


        {{-- OLD VALUES --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    Previous Data
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Data values before the activity.
                </p>

            </div>

            <div class="p-5">

                @if($auditLog->old_values)

                    <pre class="bg-[#0B1220] text-slate-300 rounded-lg p-4 text-sm overflow-x-auto whitespace-pre-wrap">{{ json_encode($auditLog->old_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                @else

                    <p class="text-slate-400 text-sm">
                        No previous data available.
                    </p>

                @endif

            </div>

        </div>


        {{-- NEW VALUES --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    New Data
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Data values after the activity.
                </p>

            </div>

            <div class="p-5">

                @if($auditLog->new_values)

                    <pre class="bg-[#0B1220] text-slate-300 rounded-lg p-4 text-sm overflow-x-auto whitespace-pre-wrap">{{ json_encode($auditLog->new_values, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) }}</pre>

                @else

                    <p class="text-slate-400 text-sm">
                        No new data available.
                    </p>

                @endif

            </div>

        </div>


        {{-- USER AGENT --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            <h3 class="font-bold text-slate-100 mb-3">
                Browser Information
            </h3>

            <p class="text-sm text-slate-400 break-all">
                {{ $auditLog->user_agent ?? 'Not available' }}
            </p>

        </div>


        {{-- RECORD INFORMATION --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            <h3 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-5">
                Record Information
            </h3>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                <div>
                    <p class="text-xs text-slate-400">Created At</p>
                    <p class="text-sm text-slate-100 mt-2">
                        {{ $auditLog->created_at?->format('d M Y, H:i:s') ?? '-' }}
                    </p>
                </div>

                <div>
                    <p class="text-xs text-slate-400">Last Updated</p>
                    <p class="text-sm text-slate-100 mt-2">
                        {{ $auditLog->updated_at?->format('d M Y, H:i:s') ?? '-' }}
                    </p>
                </div>

            </div>

        </div>

    </div>

</x-app-layout>
