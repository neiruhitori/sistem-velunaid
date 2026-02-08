@extends('layouts.app')

@section('title', 'Hubungi Kami - Velunsid Store')

@section('content')
<div class="bg-gradient-to-r from-blue-600 to-purple-600 text-white py-16">
    <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
        <h1 class="text-4xl font-bold mb-4">Hubungi Kami</h1>
        <p class="text-xl">Kami siap membantu Anda 24/7</p>
    </div>
</div>

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
        <!-- Contact Form -->
        <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-8">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-6">Kirim Pesan</h2>
            
            <form id="contact-form">
                <div class="space-y-4">
                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">
                            Nama Lengkap
                        </label>
                        <input type="text" 
                               name="name" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               required>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">
                            Email
                        </label>
                        <input type="email" 
                               name="email" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               required>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">
                            WhatsApp
                        </label>
                        <div class="flex">
                            <span class="inline-flex items-center px-4 bg-gray-100 dark:bg-gray-700 border border-r-0 border-gray-300 dark:border-gray-600 rounded-l-lg text-gray-700 dark:text-gray-300">
                                +62
                            </span>
                            <input type="tel" 
                                   name="whatsapp" 
                                   class="flex-1 px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-r-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                   required>
                        </div>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">
                            Subjek
                        </label>
                        <input type="text" 
                               name="subject" 
                               class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                               required>
                    </div>

                    <div>
                        <label class="block text-gray-700 dark:text-gray-300 font-semibold mb-2">
                            Pesan
                        </label>
                        <textarea name="message" 
                                  rows="5" 
                                  class="w-full px-4 py-3 border border-gray-300 dark:border-gray-600 rounded-lg focus:ring-2 focus:ring-blue-500 focus:border-transparent dark:bg-gray-700 dark:text-white"
                                  required></textarea>
                    </div>

                    <button type="submit" 
                            class="w-full bg-gradient-to-r from-blue-600 to-purple-600 hover:from-blue-700 hover:to-purple-700 text-white font-bold py-4 rounded-lg transition-all duration-200">
                        <i class="fas fa-paper-plane mr-2"></i>
                        Kirim Pesan
                    </button>
                </div>
            </form>
        </div>

        <!-- Contact Information -->
        <div class="space-y-6">
            <!-- WhatsApp -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <div class="flex items-start space-x-4">
                    <div class="bg-green-100 dark:bg-green-900 w-14 h-14 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fab fa-whatsapp text-green-600 dark:text-green-400 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-2">WhatsApp</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-3">
                            Chat langsung dengan Customer Service kami
                        </p>
                        <a href="https://wa.me/6281234567890" 
                           target="_blank"
                           class="inline-block bg-green-500 hover:bg-green-600 text-white px-6 py-2 rounded-lg transition">
                            <i class="fab fa-whatsapp mr-2"></i>Chat Sekarang
                        </a>
                    </div>
                </div>
            </div>

            <!-- Email -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <div class="flex items-start space-x-4">
                    <div class="bg-blue-100 dark:bg-blue-900 w-14 h-14 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-envelope text-blue-600 dark:text-blue-400 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-2">Email</h3>
                        <p class="text-gray-600 dark:text-gray-400 mb-3">
                            Kirim email untuk pertanyaan detail
                        </p>
                        <a href="mailto:support@velunaid.com" 
                           class="text-blue-600 dark:text-blue-400 hover:underline">
                            support@velunaid.com
                        </a>
                    </div>
                </div>
            </div>

            <!-- Jam Operasional -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <div class="flex items-start space-x-4">
                    <div class="bg-purple-100 dark:bg-purple-900 w-14 h-14 rounded-full flex items-center justify-center flex-shrink-0">
                        <i class="fas fa-clock text-purple-600 dark:text-purple-400 text-2xl"></i>
                    </div>
                    <div>
                        <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-2">Jam Operasional</h3>
                        <p class="text-gray-600 dark:text-gray-400">
                            <strong class="text-green-600 dark:text-green-400">Buka 24/7</strong><br>
                            Customer Service kami siap melayani Anda setiap saat
                        </p>
                    </div>
                </div>
            </div>

            <!-- Social Media -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-lg p-6">
                <h3 class="font-bold text-gray-800 dark:text-white text-lg mb-4">Ikuti Kami</h3>
                <div class="flex space-x-4">
                    <a href="#" class="bg-pink-500 hover:bg-pink-600 text-white w-12 h-12 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-instagram text-xl"></i>
                    </a>
                    <a href="#" class="bg-blue-600 hover:bg-blue-700 text-white w-12 h-12 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-facebook text-xl"></i>
                    </a>
                    <a href="#" class="bg-red-600 hover:bg-red-700 text-white w-12 h-12 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-youtube text-xl"></i>
                    </a>
                    <a href="#" class="bg-blue-400 hover:bg-blue-500 text-white w-12 h-12 rounded-lg flex items-center justify-center transition">
                        <i class="fab fa-twitter text-xl"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('contact-form').addEventListener('submit', function(e) {
        e.preventDefault();
        
        alert('Terima kasih! Pesan Anda telah terkirim. Tim kami akan segera menghubungi Anda.');
        this.reset();
    });
</script>
@endsection
