{{-- Form untuk game dengan tipe transaksi: phone --}}
<div class="form-group">
    <label for="game_phone" class="block text-gray-700 dark:text-gray-300 font-medium mb-2">
        No. HP Akun Game <span class="text-red-500">*</span>
    </label>
    <input type="tel" name="account_data[phone]" id="game_phone" required
           class="w-full px-4 py-3 rounded-lg border border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white focus:ring-2 focus:ring-blue-500 focus:border-transparent"
           placeholder="08xxxxxxxxxx">
    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">
        <i class="fas fa-info-circle mr-1"></i>Nomor HP yang terdaftar di akun game
    </p>
</div>
