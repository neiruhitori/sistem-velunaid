{{-- Form untuk game dengan tipe transaksi: username --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="form-group">
        <label for="username" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
            Username / Riot ID <span class="text-red-500">*</span>
        </label>
        <input type="text" name="account_data[username]" id="username" required
               class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Masukkan Username">
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            <i class="fas fa-info-circle mr-1"></i>Username akun game Anda
        </p>
    </div>
    <div class="form-group">
        <label for="display_name" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
            Display Name (opsional)
        </label>
        <input type="text" name="account_data[display_name]" id="display_name"
               class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Masukkan Display Name">
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            <i class="fas fa-info-circle mr-1"></i>Contoh: Vaolina
        </p>
    </div>
</div>
