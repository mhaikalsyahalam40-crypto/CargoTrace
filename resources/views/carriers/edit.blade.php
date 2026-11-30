<x-app-layout>

    <x-slot name="header">
        <span class="font-bold text-slate-100">Edit Carrier</span>
    </x-slot>

    <div class="max-w-5xl mx-auto space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-slate-100">Edit Carrier</h2>
            <p class="text-sm text-slate-400 mt-1">
                Update logistics company information.
            </p>
        </div>

        <div class="bg-[#172554] border border-slate-700/60 rounded-xl p-6">

            @if ($errors->any())
                <div class="mb-5 p-4 rounded-lg bg-red-500/10 border border-red-500/30 text-red-400">
                    <ul class="list-disc pl-5">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST"
                action="{{ route('admin.carriers.update', $carrier) }}"
                class="space-y-5">

                @csrf
                @method('PUT')

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Company Name *</label>
                    <input type="text" name="name"
                        value="{{ old('name', $carrier->name) }}" required
                        class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Contact Person</label>
                    <input type="text" name="contact_person"
                        value="{{ old('contact_person', $carrier->contact_person) }}"
                        class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Email</label>
                        <input type="email" name="email"
                            value="{{ old('email', $carrier->email) }}"
                            class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">
                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">Phone Number</label>
                        <input type="text" name="phone"
                            value="{{ old('phone', $carrier->phone) }}"
                            class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">
                    </div>

                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Service Type</label>
                    <input type="text" name="service_type"
                        value="{{ old('service_type', $carrier->service_type) }}"
                        placeholder="Air Freight, Sea Freight, Land Transport"
                        class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">
                </div>

                <div>
                    <label class="block text-sm text-slate-300 mb-2">Carrier Status *</label>
                    <select name="is_active" required
                        class="w-full bg-[#0B1220] border border-slate-600 text-slate-200 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">

                        <option value="1"
                            @selected((string) old('is_active', (int) $carrier->is_active) === '1')>
                            Active
                        </option>

                        <option value="0"
                            @selected((string) old('is_active', (int) $carrier->is_active) === '0')>
                            Inactive
                        </option>

                    </select>
                </div>

                <div class="flex flex-wrap gap-3 pt-4 border-t border-slate-700">

                    <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Update Carrier
                    </button>

                    <a href="{{ route('admin.carriers.index') }}"
                        class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-lg transition">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
