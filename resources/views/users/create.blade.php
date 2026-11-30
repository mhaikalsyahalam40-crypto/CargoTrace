<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-100">
            Add New User
        </h2>
    </x-slot>

    <div class="max-w-4xl space-y-6">

        {{-- HEADER --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-100">
                Create New User
            </h2>

            <p class="text-sm text-slate-400 mt-1">
                Register a new user and assign system access.
            </p>
        </div>


        {{-- FORM CARD --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">
                <h3 class="font-bold text-slate-100">
                    User Information
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Complete the information below.
                </p>
            </div>


            <form method="POST"
                  action="{{ route('admin.users.store') }}"
                  class="p-6 space-y-6">

                @csrf


                {{-- NAME --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Full Name *
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name') }}"
                           required
                           maxlength="255"
                           placeholder="Enter full name"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3 focus:ring-blue-500">

                    @error('name')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                {{-- EMAIL --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Email Address *
                    </label>

                    <input type="email"
                           name="email"
                           value="{{ old('email') }}"
                           required
                           maxlength="255"
                           placeholder="example@email.com"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3 focus:ring-blue-500">

                    @error('email')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                {{-- PHONE --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Phone Number
                    </label>

                    <input type="text"
                           name="phone"
                           value="{{ old('phone') }}"
                           maxlength="20"
                           placeholder="Enter phone number"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3 focus:ring-blue-500">

                    @error('phone')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                {{-- ROLE --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        User Role *
                    </label>

                    <select name="role"
                            required
                            class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

                        <option value="">Select User Role</option>

                        <option value="admin"
                            {{ old('role') === 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>

                        <option value="logistics_operator"
                            {{ old('role') === 'logistics_operator' ? 'selected' : '' }}>
                            Logistics Operator
                        </option>

                        <option value="customer"
                            {{ old('role') === 'customer' ? 'selected' : '' }}>
                            Customer
                        </option>

                    </select>

                    @error('role')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                {{-- PASSWORD --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Password *
                    </label>

                    <input type="password"
                           name="password"
                           required
                           minlength="8"
                           autocomplete="new-password"
                           placeholder="Minimum 8 characters"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

                    @error('password')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                {{-- CONFIRM PASSWORD --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Confirm Password *
                    </label>

                    <input type="password"
                           name="password_confirmation"
                           required
                           minlength="8"
                           autocomplete="new-password"
                           placeholder="Re-enter password"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">
                </div>


                {{-- BUTTONS --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-700/60">

                    <a href="{{ route('admin.users.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white text-center px-6 py-3 rounded-lg font-semibold">

                        Cancel

                    </a>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">

                        Create User

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
