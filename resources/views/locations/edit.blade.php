<x-app-layout>

    <x-slot name="header">
        <span class="font-bold text-slate-100">Edit Location</span>
    </x-slot>

    <div class="max-w-5xl space-y-6">

        <div>
            <h2 class="text-2xl font-bold text-slate-100">
                Edit Location
            </h2>
            <p class="text-sm text-slate-400 mt-1">
                Update location information and geographic coordinates.
            </p>
        </div>

        @if ($errors->any())
            <div class="bg-red-500/10 border border-red-500/30 text-red-400 rounded-xl p-4">
                <ul class="list-disc pl-5 text-sm space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="px-6 py-5 border-b border-slate-700/60">
                <h3 class="text-lg font-bold text-slate-100">
                    Location Information
                </h3>
                <p class="text-xs text-slate-400 mt-1">
                    Update the information below.
                </p>
            </div>

            <form method="POST"
                  action="{{ route('admin.locations.update', $location) }}"
                  class="p-6 space-y-6">

                @csrf
                @method('PUT')

                <div class="space-y-5">

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Location Name *
                        </label>

                        <input type="text"
                               name="name"
                               value="{{ old('name', $location->name) }}"
                               required
                               maxlength="255"
                               class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">

                        @error('name')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">

                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                City *
                            </label>

                            <input type="text"
                                   name="city"
                                   value="{{ old('city', $location->city) }}"
                                   required
                                   maxlength="255"
                                   class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">

                            @error('city')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                        <div>
                            <label class="block text-sm text-slate-300 mb-2">
                                Country *
                            </label>

                            <input type="text"
                                   name="country"
                                   value="{{ old('country', $location->country) }}"
                                   required
                                   maxlength="255"
                                   class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">

                            @error('country')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                    <div>
                        <label class="block text-sm text-slate-300 mb-2">
                            Full Address
                        </label>

                        <textarea name="address"
                                  rows="3"
                                  maxlength="255"
                                  class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">{{ old('address', $location->address) }}</textarea>

                        @error('address')
                            <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                        @enderror
                    </div>

                </div>

                <div class="border-t border-slate-700/60 pt-6">

                    <h4 class="text-sm font-bold uppercase tracking-wider text-blue-400 mb-2">
                        Geographic Coordinates
                    </h4>

                    <p class="text-xs text-slate-400 mb-5">
                        Latitude and longitude are optional.
                    </p>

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
                                   value="{{ old('latitude', $location->latitude) }}"
                                   class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">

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
                                   value="{{ old('longitude', $location->longitude) }}"
                                   class="w-full bg-[#0B1220] border border-slate-600 text-slate-100 rounded-lg px-4 py-3 focus:border-blue-500 focus:outline-none">

                            @error('longitude')
                                <p class="text-red-400 text-xs mt-2">{{ $message }}</p>
                            @enderror
                        </div>

                    </div>

                </div>

                <div class="flex flex-wrap gap-3 border-t border-slate-700/60 pt-6">

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold transition">
                        Update Location
                    </button>

                    <a href="{{ route('admin.locations.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white px-6 py-3 rounded-lg transition">
                        Cancel
                    </a>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
