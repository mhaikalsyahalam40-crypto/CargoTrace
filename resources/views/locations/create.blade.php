<x-app-layout>

    <x-slot name="header">
        <span class="font-bold text-slate-100">Add New Location</span>
    </x-slot>

    <div class="space-y-6 max-w-5xl">

        {{-- PAGE HEADER --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-100">
                Add New Location
            </h2>

            <p class="text-sm text-slate-400 mt-1">
                Register a new origin or destination location.
            </p>
        </div>

        {{-- VALIDATION ERRORS --}}
        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl p-4">
                <p class="font-semibold mb-2">Please check the following errors:</p>

                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- FORM CARD --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            {{-- CARD HEADER --}}
            <div class="px-6 py-5 border-b border-slate-700/60">
                <div class="flex items-center gap-3">

                    <div class="w-11 h-11 rounded-lg bg-blue-600/20 flex items-center justify-center text-blue-400 text-xl">
                        ⌖
                    </div>

                    <div>
                        <h3 class="text-lg font-bold text-slate-100">
                            Location Information
                        </h3>

                        <p class="text-xs text-slate-400 mt-1">
                            Enter the location details below.
                        </p>
                    </div>

                </div>
            </div>

            {{-- FORM BODY --}}
            <form method="POST" action="{{ route('admin.locations.store') }}"
                  class="p-6 space-y-6">

                @csrf

                {{-- BASIC INFORMATION --}}
                <div>
                    <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-4">
                        Basic Information
                    </h4>

                    <div class="space-y-5">

                        {{-- LOCATION NAME --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">
                                Location Name <span class="text-red-400">*</span>
                            </label>

                            <input
                                type="text"
                                name="name"
                                value="{{ old('name') }}"
                                placeholder="e.g. Jakarta Main Warehouse"
                                required
                                maxlength="255"
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                            >

                            @error('name')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- CITY AND COUNTRY --}}
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-2">
                                    City <span class="text-red-400">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="city"
                                    value="{{ old('city') }}"
                                    placeholder="e.g. Jakarta"
                                    required
                                    maxlength="255"
                                    class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                                >

                                @error('city')
                                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="block text-sm font-medium text-slate-300 mb-2">
                                    Country <span class="text-red-400">*</span>
                                </label>

                                <input
                                    type="text"
                                    name="country"
                                    value="{{ old('country') }}"
                                    placeholder="e.g. Indonesia"
                                    required
                                    maxlength="255"
                                    class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                                >

                                @error('country')
                                    <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                                @enderror
                            </div>

                        </div>

                        {{-- ADDRESS --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">
                                Full Address
                            </label>

                            <textarea
                                name="address"
                                rows="3"
                                maxlength="255"
                                placeholder="Enter complete location address..."
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                            >{{ old('address') }}</textarea>

                            @error('address')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>
                </div>

                {{-- GEOLOCATION --}}
                <div class="border-t border-slate-700/60 pt-6">

                    <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-2">
                        Geographic Coordinates
                    </h4>

                    <p class="text-xs text-slate-400 mb-5">
                        Optional. Enter the latitude and longitude of this location.
                    </p>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        {{-- LATITUDE --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">
                                Latitude
                            </label>

                            <input
                                type="number"
                                name="latitude"
                                value="{{ old('latitude') }}"
                                placeholder="e.g. -6.2087630"
                                step="any"
                                min="-90"
                                max="90"
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                            >

                            @error('latitude')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- LONGITUDE --}}
                        <div>
                            <label class="block text-sm font-medium text-slate-300 mb-2">
                                Longitude
                            </label>

                            <input
                                type="number"
                                name="longitude"
                                value="{{ old('longitude') }}"
                                placeholder="e.g. 106.8455990"
                                step="any"
                                min="-180"
                                max="180"
                                class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 placeholder-slate-500 focus:border-blue-500 focus:ring-1 focus:ring-blue-500 focus:outline-none"
                            >

                            @error('longitude')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                </div>

                {{-- FORM ACTIONS --}}
                <div class="flex flex-wrap items-center gap-3 border-t border-slate-700/60 pt-6">

                    <button
                        type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Save Location
                    </button>

                    <a
                        href="{{ route('admin.locations.index') }}"
                        class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-lg font-medium transition">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
