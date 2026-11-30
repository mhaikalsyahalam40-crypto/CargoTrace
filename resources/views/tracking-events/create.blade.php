<x-app-layout>

    <x-slot name="header">
        <h2 class="font-bold text-xl text-slate-100">
            Add Tracking Event
        </h2>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-slate-100">
                Add Tracking Event
            </h2>
            <p class="text-sm text-slate-400 mt-1">
                Record a new shipment tracking activity.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl p-4">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-6 border-b border-slate-700/60">
                <h3 class="text-lg font-bold text-slate-100">
                    Tracking Information
                </h3>
                <p class="text-xs text-slate-400 mt-1">
                    Complete the shipment tracking details.
                </p>
            </div>

            @php
                $routePrefix = auth()->user()->role === 'admin' ? 'admin' : 'operator';
            @endphp

            <form method="POST"
                  action="{{ route($routePrefix . '.tracking-events.store') }}"
                  class="p-6 space-y-6">

                @csrf

                {{-- SHIPMENT --}}
                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Shipment *
                    </label>

                    <select name="shipment_id" required
                            class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                        <option value="">Select Shipment</option>

                        @foreach ($shipments as $shipment)
                            <option value="{{ $shipment->id }}"
                                @selected(old('shipment_id', $selectedShipmentId ?? null) == $shipment->id)>
                                {{ $shipment->shipment_number }}
                                - {{ $shipment->customer->name ?? 'Customer' }}
                            </option>
                        @endforeach

                    </select>

                    @error('shipment_id')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- EVENT TYPE --}}
                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Event Type *
                    </label>

                    <select name="event_type" required
                            class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                        <option value="">Select Event Type</option>

                        @foreach (config('cargotrace.tracking_event_types', []) as $value => $label)

                            <option value="{{ $value }}"
                                @selected(old('event_type') == $value)>
                                {{ $label }}
                            </option>

                        @endforeach

                    </select>

                    @error('event_type')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- STATUS AND LOCATION --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Shipment Status
                        </label>

                        <select name="status"
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                            <option value="">No Status Change</option>

                            @foreach (config('cargotrace.shipment_statuses', []) as $value => $label)

                                <option value="{{ $value }}"
                                    @selected(old('status') == $value)>
                                    {{ $label }}
                                </option>

                            @endforeach

                        </select>

                        @error('status')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Current Location
                        </label>

                        <select name="location_id"
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                            <option value="">Select Location</option>

                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}"
                                    @selected(old('location_id') == $location->id)>
                                    {{ $location->name }} - {{ $location->city }}
                                </option>
                            @endforeach

                        </select>

                        @error('location_id')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- EVENT TIME AND ESTIMATED ARRIVAL --}}
                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Event Date and Time *
                        </label>

                        <input type="datetime-local"
                               name="event_time"
                               value="{{ old('event_time') }}"
                               required
                               class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                        @error('event_time')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Updated Estimated Arrival (ETA)
                        </label>

                        <input type="datetime-local"
                               name="estimated_arrival_at"
                               value="{{ old('estimated_arrival_at') }}"
                               class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                        @error('estimated_arrival_at')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                {{-- COORDINATES --}}
                <div class="border-t border-slate-700/60 pt-6">

                    <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-4">
                        Geographic Coordinates
                    </h4>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                Latitude
                            </label>

                            <input type="number"
                                   name="latitude"
                                   step="any"
                                   min="-90"
                                   max="90"
                                   value="{{ old('latitude') }}"
                                   placeholder="-6.208763"
                                   class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                            @error('latitude')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                Longitude
                            </label>

                            <input type="number"
                                   name="longitude"
                                   step="any"
                                   min="-180"
                                   max="180"
                                   value="{{ old('longitude') }}"
                                   placeholder="106.845599"
                                   class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">

                            @error('longitude')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- DESCRIPTION --}}
                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Description
                    </label>

                    <textarea name="description"
                              rows="4"
                              placeholder="Enter tracking activity details..."
                              class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3">{{ old('description') }}</textarea>

                    @error('description')
                        <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                    @enderror
                </div>

                {{-- BUTTONS --}}
                <div class="flex flex-wrap gap-3 border-t border-slate-700/60 pt-6">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">
                        Save Tracking Event
                    </button>

                    <a href="{{ route($routePrefix . '.tracking-events.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-lg">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
