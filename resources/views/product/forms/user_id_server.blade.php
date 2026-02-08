{{-- Form untuk game dengan tipe transaksi: user_id_server --}}
<div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="form-group">
        <label for="user_id" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
            User ID <span class="text-red-500">*</span>
        </label>
        <input type="text" name="account_data[user_id]" id="user_id" required
               class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Masukkan User ID">
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            <i class="fas fa-info-circle mr-1"></i>User ID akun game Anda
        </p>
    </div>
    <div class="form-group">
        <label for="server_id" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
            Server <span class="text-red-500">*</span>
        </label>
        <input type="text" name="account_data[server_id]" id="server_id" required
               class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
               placeholder="Masukkan Server ID">
        <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
            <i class="fas fa-info-circle mr-1"></i>Server game Anda
        </p>
    </div>
</div>
