@php $isEdit = isset($user) && $user !== null; @endphp

<div class="space-y-4">

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Nama <span class="text-red-500">*</span>
        </label>
        <input type="text" name="name" value="{{ old('name', $user?->name) }}"
            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                   {{ $errors->has('name') ? 'border-red-400' : 'border-gray-200' }}">
        @error('name') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Email <span class="text-red-500">*</span>
        </label>
        <input type="email" name="email" value="{{ old('email', $user?->email) }}"
            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                   {{ $errors->has('email') ? 'border-red-400' : 'border-gray-200' }}">
        @error('email') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Role <span class="text-red-500">*</span>
        </label>
        <select name="role"
            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                   {{ $errors->has('role') ? 'border-red-400' : 'border-gray-200' }}">
            <option value="">— Pilih Role —</option>
            @foreach(['admin' => 'Administrator', 'staff' => 'Staff Operasional', 'supervisor' => 'Supervisor', 'manager' => 'Manager'] as $val => $label)
                <option value="{{ $val }}" {{ old('role', $user?->role) === $val ? 'selected' : '' }}>
                    {{ $label }}
                </option>
            @endforeach
        </select>
        @error('role') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Password {{ $isEdit ? '(kosongkan jika tidak diganti)' : '' }}
            @if(!$isEdit) <span class="text-red-500">*</span> @endif
        </label>
        <input type="password" name="password" autocomplete="new-password"
            class="w-full px-3 py-2 border rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400
                   {{ $errors->has('password') ? 'border-red-400' : 'border-gray-200' }}"
            placeholder="{{ $isEdit ? 'Kosongkan jika tidak diubah' : 'Minimal 8 karakter' }}">
        @error('password') <p class="text-red-500 text-xs mt-1">{{ $message }}</p> @enderror
    </div>

    <div>
        <label class="block text-sm font-medium text-gray-700 mb-1">
            Konfirmasi Password
            @if(!$isEdit) <span class="text-red-500">*</span> @endif
        </label>
        <input type="password" name="password_confirmation" autocomplete="new-password"
            class="w-full px-3 py-2 border border-gray-200 rounded-lg text-sm focus:outline-none focus:ring-2 focus:ring-blue-400"
            placeholder="Ulangi password">
    </div>

    <div>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="hidden" name="is_active" value="0">
            <input type="checkbox" name="is_active" value="1"
                {{ old('is_active', $user?->is_active ?? true) ? 'checked' : '' }}
                class="w-4 h-4 text-blue-600 rounded focus:ring-blue-400">
            <span class="text-sm font-medium text-gray-700">User Aktif</span>
        </label>
        <p class="text-xs text-gray-400 mt-0.5 ml-6">User yang tidak aktif tidak dapat login.</p>
    </div>

</div>
