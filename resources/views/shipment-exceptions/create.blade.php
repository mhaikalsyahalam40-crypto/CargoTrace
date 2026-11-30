<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Report Shipment Exception
        </h2>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        {{-- HEADER --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-100">
                Report New Exception
            </h2>
            <p class="text-sm text-slate-400 mt-1">
                Record a problem or incident related to a shipment.
            </p>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 rounded-lg p-4">
                <ul class="list-disc pl-5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            @php
                $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'operator';
            @endphp

            <form method="POST"
                  action="{{ route($routePrefix . '.shipment-exceptions.store') }}"
                  class="space-y-6">

                @csrf

                {{-- SHIPMENT --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        Select Shipment <span class="text-red-400">*</span>
                    </label>

                    <select name="shipment_id"
                            required
                            class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                        <option value="">Choose Shipment</option>

                        @forelse($shipments as $shipment)
                            <option value="{{ $shipment->id }}"
                                @selected(old('shipment_id', $selectedShipmentId ?? null) == $shipment->id)>
                                {{ $shipment->shipment_number }}
                                - {{ $shipment->customer->name ?? 'Unknown Customer' }}
                            </option>
                        @empty
                            <option value="" disabled>
                                No shipment available. Create a shipment first.
                            </option>
                        @endforelse

                    </select>
                </div>

                {{-- EXCEPTION TYPE --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        Exception Type <span class="text-red-400">*</span>
                    </label>

                    <select name="exception_type"
                            required
                            class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                        <option value="">Select Exception Type</option>

                        @foreach(config('cargotrace.exception_types', []) as $value => $label)

                            <option value="{{ $value }}"
                                @selected(strtoupper((string) old('exception_type')) === $value)>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>
                </div>

                {{-- SEVERITY AND STATUS --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            Severity <span class="text-red-400">*</span>
                        </label>

                        <select name="severity"
                                required
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                            @foreach(config('cargotrace.exception_severities', []) as $value => $label)
                                <option value="{{ $value }}" @selected(strtolower((string) old('severity', 'medium')) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            Status <span class="text-red-400">*</span>
                        </label>

                        <select name="status"
                                required
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                            @foreach(config('cargotrace.exception_statuses', []) as $value => $label)
                                <option value="{{ $value }}" @selected(strtoupper((string) old('status', 'OPEN')) === $value)>
                                    {{ $label }}
                                </option>
                            @endforeach

                        </select>
                    </div>

                </div>

                {{-- DETECTED AT AND ESTIMATED ARRIVAL --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            Detection Date and Time <span class="text-red-400">*</span>
                        </label>

                        <input type="datetime-local"
                               name="detected_at"
                               value="{{ old('detected_at') }}"
                               required
                               class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">
                    </div>

                    <div>
                        <label class="block text-sm font-semibold text-slate-300 mb-2">
                            Updated Estimated Arrival (ETA)
                        </label>

                        <input type="datetime-local"
                               name="estimated_arrival_at"
                               value="{{ old('estimated_arrival_at') }}"
                               class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">
                    </div>

                </div>

                {{-- DESCRIPTION --}}
                <div>
                    <label class="block text-sm font-semibold text-slate-300 mb-2">
                        Exception Description <span class="text-red-400">*</span>
                    </label>

                    <textarea name="description"
                              rows="5"
                              required
                              placeholder="Describe what happened to the shipment..."
                              class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">{{ old('description') }}</textarea>
                </div>

                {{-- BUTTONS --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-4 border-t border-slate-700/60">

                    <a href="{{ route($routePrefix . '.shipment-exceptions.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-lg text-center">
                        Cancel
                    </a>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                        Save Exception
                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
