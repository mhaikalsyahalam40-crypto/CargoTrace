<x-app-layout>

    <x-slot name="header">
        <span class="text-slate-100 font-bold">Create Shipment</span>
    </x-slot>

    @php
        $prefix = Auth::user()->role === 'admin' ? 'admin' : 'operator';
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-slate-100">Create New Shipment</h2>
            <p class="text-slate-400 text-sm mt-1">Enter shipment details, schedule, and cargo items.</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 p-4 rounded-lg">
                <ul class="list-disc pl-5 text-sm">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form method="POST" action="{{ route($prefix . '.shipments.store') }}"
              class="bg-[#172554] border border-slate-700/60 rounded-xl p-6 space-y-6">

            @csrf

            <div>
                <h3 class="text-lg font-semibold text-slate-100 mb-4">Shipment Information</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Customer *</label>
                        <select name="customer_id" required class="form-input">
                            <option value="">Select Customer</option>
                            @foreach ($customers as $customer)
                                <option value="{{ $customer->id }}" @selected(old('customer_id') == $customer->id)>
                                    {{ $customer->name }} ({{ $customer->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Carrier</label>
                        <select name="carrier_id" class="form-input">
                            <option value="">Select Carrier (Optional)</option>
                            @foreach ($carriers as $carrier)
                                <option value="{{ $carrier->id }}" @selected(old('carrier_id') == $carrier->id)>
                                    {{ $carrier->name }} ({{ $carrier->service_type ?? 'General' }})
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Cargo Type *</label>
                        <input type="text" name="cargo_type" value="{{ old('cargo_type') }}" required maxlength="100"
                               placeholder="Example: Electronics" class="form-input">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Weight (kg)</label>
                        <input type="number" step="0.01" min="0.01" name="weight"
                               value="{{ old('weight') }}" placeholder="Example: 250" class="form-input">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Volume (m³)</label>
                        <input type="number" step="0.01" min="0.01" name="volume"
                               value="{{ old('volume') }}" placeholder="Example: 15" class="form-input">
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-700 pt-5">
                <h3 class="text-lg font-semibold text-slate-100 mb-4">Shipment Route</h3>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Origin *</label>
                        <select name="origin_location_id" required class="form-input">
                            <option value="">Select Origin</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('origin_location_id') == $location->id)>
                                    {{ $location->name }} - {{ $location->city }}, {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Destination *</label>
                        <select name="destination_location_id" required class="form-input">
                            <option value="">Select Destination</option>
                            @foreach ($locations as $location)
                                <option value="{{ $location->id }}" @selected(old('destination_location_id') == $location->id)>
                                    {{ $location->name }} - {{ $location->city }}, {{ $location->country }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
            </div>

            <div class="border-t border-slate-700 pt-5">
                <h3 class="text-lg font-semibold text-slate-100 mb-4">Delivery Schedule &amp; ETA</h3>

                <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Expected Departure</label>
                        <input type="datetime-local" name="expected_departure_at"
                               value="{{ old('expected_departure_at') }}" class="form-input">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Expected Arrival</label>
                        <input type="datetime-local" name="expected_arrival_at"
                               value="{{ old('expected_arrival_at') }}" class="form-input">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Estimated Arrival (ETA)</label>
                        <input type="datetime-local" name="estimated_arrival_at"
                               value="{{ old('estimated_arrival_at') }}" class="form-input">
                    </div>
                </div>
            </div>

            {{-- SHIPMENT ITEMS --}}
            <div class="border-t border-slate-700 pt-5">
                <div class="flex items-center justify-between mb-4">
                    <div>
                        <h3 class="text-lg font-semibold text-slate-100">Cargo Items (Optional)</h3>
                        <p class="text-xs text-slate-400">List specific items inside this shipment.</p>
                    </div>
                    <button type="button" id="add-item-btn"
                            class="bg-slate-700 hover:bg-slate-600 text-white px-3 py-2 rounded-lg text-xs font-semibold">
                        + Add Cargo Item
                    </button>
                </div>

                <div id="shipment-items-container" class="space-y-3">
                    <div class="grid grid-cols-1 md:grid-cols-5 gap-3 bg-[#0B1220] p-4 rounded-lg border border-slate-700">
                        <div class="md:col-span-2">
                            <input type="text" name="items[0][item_name]" placeholder="Item Name" class="form-input text-sm">
                        </div>
                        <div>
                            <input type="number" name="items[0][quantity]" min="1" value="1" placeholder="Qty" class="form-input text-sm">
                        </div>
                        <div>
                            <input type="number" step="0.01" min="0" name="items[0][weight]" placeholder="Weight (kg)" class="form-input text-sm">
                        </div>
                        <div>
                            <input type="number" step="0.01" min="0" name="items[0][declared_value]" placeholder="Value (USD)" class="form-input text-sm">
                        </div>
                    </div>
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-700 pt-5">
                <a href="{{ route($prefix . '.shipments.index') }}"
                   class="px-5 py-3 rounded-lg bg-slate-700 text-white">Cancel</a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                    Create Shipment
                </button>
            </div>
        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('shipment-items-container');
            const addBtn = document.getElementById('add-item-btn');
            let itemIndex = 1;

            addBtn?.addEventListener('click', function () {
                const row = document.createElement('div');
                row.className = 'grid grid-cols-1 md:grid-cols-5 gap-3 bg-[#0B1220] p-4 rounded-lg border border-slate-700';
                row.innerHTML = `
                    <div class="md:col-span-2">
                        <input type="text" name="items[${itemIndex}][item_name]" placeholder="Item Name" class="form-input text-sm">
                    </div>
                    <div>
                        <input type="number" name="items[${itemIndex}][quantity]" min="1" value="1" placeholder="Qty" class="form-input text-sm">
                    </div>
                    <div>
                        <input type="number" step="0.01" min="0" name="items[${itemIndex}][weight]" placeholder="Weight (kg)" class="form-input text-sm">
                    </div>
                    <div class="flex gap-2">
                        <input type="number" step="0.01" min="0" name="items[${itemIndex}][declared_value]" placeholder="Value (USD)" class="form-input text-sm">
                        <button type="button" onclick="this.closest('.grid').remove()" class="px-2.5 text-red-400 hover:text-red-300">✕</button>
                    </div>
                `;
                container.appendChild(row);
                itemIndex++;
            });
        });
    </script>

</x-app-layout>
