<x-app-layout>

    <x-slot name="header">
        <span class="text-slate-100 font-bold">Edit Shipment</span>
    </x-slot>

    @php
        $prefix = Auth::user()->role === 'admin' ? 'admin' : 'operator';
        $allStatuses = config('cargotrace.shipment_statuses', []);
    @endphp

    <div class="max-w-5xl mx-auto space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-slate-100">Edit Shipment</h2>
            <p class="text-sm text-slate-400 mt-1">{{ $shipment->shipment_number }}</p>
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

        @if ($shipment->isDelivered())
            <div class="bg-emerald-500/10 border border-emerald-500/30 text-emerald-300 p-4 rounded-lg text-sm">
                This shipment is <strong>DELIVERED</strong> (terminal status) and cannot transition back to an earlier status.
            </div>
        @endif

        <form method="POST"
              action="{{ route($prefix . '.shipments.update', $shipment) }}"
              class="bg-[#172554] border border-slate-700/60 rounded-xl p-6 space-y-6">

            @csrf
            @method('PUT')

            <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                <div>
                    <label class="block text-sm text-slate-300 mb-2">Customer *</label>
                    <select name="customer_id" required class="form-input">
                        @foreach ($customers as $customer)
                            <option value="{{ $customer->id }}"
                                @selected(old('customer_id', $shipment->customer_id) == $customer->id)>
                                {{ $customer->name }} ({{ $customer->email }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Carrier</label>
                    <select name="carrier_id" class="form-input">
                        <option value="">Not Assigned</option>
                        @foreach ($carriers as $carrier)
                            <option value="{{ $carrier->id }}"
                                @selected(old('carrier_id', $shipment->carrier_id) == $carrier->id)>
                                {{ $carrier->name }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Cargo Type *</label>
                    <input type="text" name="cargo_type"
                           value="{{ old('cargo_type', $shipment->cargo_type) }}"
                           required class="form-input">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Weight (kg)</label>
                    <input type="number" step="0.01" min="0.01" name="weight"
                           value="{{ old('weight', $shipment->weight) }}" class="form-input">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Volume (m³)</label>
                    <input type="number" step="0.01" min="0.01" name="volume"
                           value="{{ old('volume', $shipment->volume) }}" class="form-input">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">
                        Status (Sequence: CREATED → BOOKED → PICKED_UP → IN_TRANSIT → DELIVERED)
                    </label>
                    <select name="current_status" required class="form-input">
                        @foreach ($availableStatuses as $status)
                            <option value="{{ $status }}"
                                @selected(old('current_status', $shipment->current_status) === $status)>
                                {{ strtoupper($status) }} ({{ $allStatuses[$status] ?? $status }})
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Origin *</label>
                    <select name="origin_location_id" required class="form-input">
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}"
                                @selected(old('origin_location_id', $shipment->origin_location_id) == $location->id)>
                                {{ $location->name }} - {{ $location->city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Destination *</label>
                    <select name="destination_location_id" required class="form-input">
                        @foreach ($locations as $location)
                            <option value="{{ $location->id }}"
                                @selected(old('destination_location_id', $shipment->destination_location_id) == $location->id)>
                                {{ $location->name }} - {{ $location->city }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Expected Departure</label>
                    <input type="datetime-local" name="expected_departure_at"
                           value="{{ old('expected_departure_at', $shipment->expected_departure_at?->format('Y-m-d\TH:i')) }}"
                           class="form-input">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Expected Arrival</label>
                    <input type="datetime-local" name="expected_arrival_at"
                           value="{{ old('expected_arrival_at', $shipment->expected_arrival_at?->format('Y-m-d\TH:i')) }}"
                           class="form-input">
                </div>

                <div class="md:col-span-2">
                    <label class="block text-sm text-slate-300 mb-2">Estimated Arrival (ETA)</label>
                    <input type="datetime-local" name="estimated_arrival_at"
                           value="{{ old('estimated_arrival_at', $shipment->estimated_arrival_at?->format('Y-m-d\TH:i')) }}"
                           class="form-input">
                </div>
            </div>

            {{-- CARGO ITEMS --}}
            <div class="border-t border-slate-700 pt-5">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg font-semibold text-slate-100">Cargo Items</h3>
                    <button type="button" id="add-edit-item-btn"
                            class="bg-slate-700 hover:bg-slate-600 text-white px-3 py-2 rounded-lg text-xs font-semibold">
                        + Add Item
                    </button>
                </div>

                <div id="edit-items-container" class="space-y-3">
                    @forelse ($shipment->items as $idx => $item)
                        <div class="grid grid-cols-1 md:grid-cols-5 gap-3 bg-[#0B1220] p-4 rounded-lg border border-slate-700">
                            <div class="md:col-span-2">
                                <input type="text" name="items[{{ $idx }}][item_name]" value="{{ $item->item_name }}" placeholder="Item Name" class="form-input text-sm">
                            </div>
                            <div>
                                <input type="number" name="items[{{ $idx }}][quantity]" min="1" value="{{ $item->quantity }}" placeholder="Qty" class="form-input text-sm">
                            </div>
                            <div>
                                <input type="number" step="0.01" min="0" name="items[{{ $idx }}][weight]" value="{{ $item->weight }}" placeholder="Weight (kg)" class="form-input text-sm">
                            </div>
                            <div class="flex gap-2">
                                <input type="number" step="0.01" min="0" name="items[{{ $idx }}][declared_value]" value="{{ $item->declared_value }}" placeholder="Value" class="form-input text-sm">
                                <button type="button" onclick="this.closest('.grid').remove()" class="px-2.5 text-red-400 hover:text-red-300">✕</button>
                            </div>
                        </div>
                    @empty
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
                    @endforelse
                </div>
            </div>

            <div class="flex justify-end gap-3 border-t border-slate-700 pt-5">
                <a href="{{ route($prefix . '.shipments.show', $shipment) }}"
                   class="px-5 py-3 rounded-lg bg-slate-700 text-white">Cancel</a>

                <button type="submit"
                        class="px-5 py-3 rounded-lg bg-blue-600 hover:bg-blue-700 text-white font-semibold">
                    Save Changes
                </button>
            </div>

        </form>

    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function () {
            const container = document.getElementById('edit-items-container');
            const addBtn = document.getElementById('add-edit-item-btn');
            let itemIndex = {{ max(1, $shipment->items->count()) }};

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
