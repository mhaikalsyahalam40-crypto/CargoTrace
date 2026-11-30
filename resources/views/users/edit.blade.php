<x-app-layout>

    <x-slot name="header">
        <h2 class="text-xl font-bold text-slate-100">
            Edit User
        </h2>
    </x-slot>

    <div class="max-w-4xl space-y-6">

        {{-- PAGE HEADER --}}
        <div>
            <h2 class="text-2xl font-bold text-slate-100">
                Edit User Information
            </h2>

            <p class="text-sm text-slate-400 mt-1">
                Update account information and access permissions.
            </p>
        </div>


        {{-- FORM CARD --}}
        <div class="bg-[#172554] border border-slate-700/60 rounded-xl overflow-hidden">

            <div class="p-5 border-b border-slate-700/60">

                <h3 class="font-bold text-slate-100">
                    User Information
                </h3>

                <p class="text-xs text-slate-400 mt-1">
                    Editing account: {{ $user->name }}
                </p>

            </div>


            <form method="POST"
                  action="{{ route('admin.users.update', $user) }}"
                  class="p-6 space-y-6">

                @csrf
                @method('PUT')


                {{-- NAME --}}
                <div>
                    <label class="block text-sm font-medium text-slate-300 mb-2">
                        Full Name *
                    </label>

                    <input type="text"
                           name="name"
                           value="{{ old('name', $user->name) }}"
                           required
                           maxlength="255"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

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
                           value="{{ old('email', $user->email) }}"
                           required
                           maxlength="255"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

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
                           value="{{ old('phone', $user->phone) }}"
                           maxlength="20"
                           class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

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

                        <option value="admin"
                            {{ old('role', $user->role) === 'admin' ? 'selected' : '' }}>
                            Administrator
                        </option>

                        <option value="logistics_operator"
                            {{ old('role', $user->role) === 'logistics_operator' ? 'selected' : '' }}>
                            Logistics Operator
                        </option>

                        <option value="customer"
                            {{ old('role', $user->role) === 'customer' ? 'selected' : '' }}>
                            Customer
                        </option>

                    </select>

                    @error('role')
                        <p class="text-red-400 text-sm mt-2">{{ $message }}</p>
                    @enderror
                </div>


                {{-- PASSWORD --}}
                <div class="border-t border-slate-700/60 pt-6">

                    <h3 class="text-slate-100 font-semibold">
                        Change Password
                    </h3>

                    <p class="text-xs text-slate-400 mt-1 mb-4">
                        Leave password fields empty if you do not want to change the password.
                    </p>

                    <div class="space-y-4">

                        <input type="password"
                               name="password"
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="New password (optional)"
                               class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

                        @error('password')
                            <p class="text-red-400 text-sm">{{ $message }}</p>
                        @enderror

                        <input type="password"
                               name="password_confirmation"
                               minlength="8"
                               autocomplete="new-password"
                               placeholder="Confirm new password"
                               class="w-full bg-[#111C33] border border-slate-600 rounded-lg text-white px-4 py-3">

                    </div>

                </div>


                {{-- BUTTONS --}}
                <div class="flex flex-col sm:flex-row justify-end gap-3 pt-5 border-t border-slate-700/60">

                    <a href="{{ route('admin.users.index') }}"
                       class="bg-slate-700 hover:bg-slate-600 text-white text-center px-6 py-3 rounded-lg font-semibold">

                        Cancel

                    </a>

                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded-lg font-semibold">

                        Update User

                    </button>

                </div>

            </form>

        </div>

    </div>

</x-app-layout>
