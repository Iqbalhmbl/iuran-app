<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sistem Manajemen Iuran Gereja</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap');
        body { font-family: 'Inter', sans-serif; }
        .gradient-bg { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
        .hero-pattern { background-image: url("data:image/svg+xml,%3Csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3E%3Cg fill='none' fill-rule='evenodd'%3E%3Cg fill='%23ffffff' fill-opacity='0.05'%3E%3Cpath d='M36 34v-4h-2v4h-4v2h4v4h2v-4h4v-2h-4zm0-30V0h-2v4h-4v2h4v4h2V6h4V4h-4zM6 34v-4H4v4H0v2h4v4h2v-4h4v-2H6zM6 4V0H4v4H0v2h4v4h2V6h4V4H6z'/%3E%3C/g%3E%3C/g%3E%3C/svg%3E"); }
    </style>
</head>
<body class="bg-gray-50">
    <!-- Navigation -->
    <nav class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-16">
                <div class="flex items-center">
                    <i class="fas fa-church text-2xl text-purple-600 mr-3"></i>
                    <span class="text-xl font-bold text-gray-900">Iuran Gereja</span>
                </div>
                <div class="flex items-center space-x-4">
                    @auth
                        @if(auth()->user()->role === 'admin')
                            <a href="{{ route('admin.dashboard') }}" class="text-gray-700 hover:text-purple-600 font-medium">Dashboard Admin</a>
                        @elseif(auth()->user()->role === 'bendahara')
                            <a href="{{ route('bendahara.dashboard') }}" class="text-gray-700 hover:text-purple-600 font-medium">Dashboard Bendahara</a>
                        @else
                            <a href="{{ route('umat.dashboard') }}" class="text-gray-700 hover:text-purple-600 font-medium">Dashboard Umat</a>
                        @endif
                    @else
                        <a href="#features" class="text-gray-700 hover:text-purple-600 font-medium">Fitur</a>
                        <a href="#about" class="text-gray-700 hover:text-purple-600 font-medium">Tentang</a>
                        <a href="{{ route('login') }}" class="px-6 py-2 bg-purple-600 hover:bg-purple-700 text-white rounded-lg font-medium transition shadow-sm">
                            <i class="fas fa-sign-in-alt mr-2"></i>Login
                        </a>
                    @endauth
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section class="gradient-bg hero-pattern text-white py-20">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center">
                <h1 class="text-4xl md:text-6xl font-bold mb-6">
                    Sistem Manajemen Iuran Gereja
                </h1>
                <p class="text-xl md:text-2xl mb-8 text-purple-100">
                    Kelola pembayaran iuran jemaat dengan mudah, cepat, dan transparan
                </p>
                <div class="flex flex-col sm:flex-row justify-center gap-4">
                    <a href="{{ route('login') }}" class="px-8 py-4 bg-white text-purple-600 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                        <i class="fas fa-sign-in-alt mr-2"></i>Login Sekarang
                    </a>
                    <a href="#features" class="px-8 py-4 bg-purple-500 bg-opacity-30 backdrop-blur-sm text-white border-2 border-white rounded-lg font-semibold hover:bg-opacity-50 transition">
                        <i class="fas fa-info-circle mr-2"></i>Pelajari Lebih Lanjut
                    </a>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="features" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-4">Fitur Unggulan</h2>
                <p class="text-xl text-gray-600">Solusi lengkap untuk manajemen iuran gereja</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8">
                <!-- Feature 1 -->
                <div class="bg-gradient-to-br from-blue-50 to-blue-100 rounded-xl p-8 hover:shadow-xl transition">
                    <div class="bg-blue-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-users text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Manajemen Umat</h3>
                    <p class="text-gray-700">Admin dapat mengelola data umat, bendahara, dan hak akses dengan mudah</p>
                </div>

                <!-- Feature 2 -->
                <div class="bg-gradient-to-br from-green-50 to-green-100 rounded-xl p-8 hover:shadow-xl transition">
                    <div class="bg-green-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-money-bill-wave text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Pembayaran Online</h3>
                    <p class="text-gray-700">Umat dapat melakukan pembayaran iuran dengan upload bukti transfer</p>
                </div>

                <!-- Feature 3 -->
                <div class="bg-gradient-to-br from-purple-50 to-purple-100 rounded-xl p-8 hover:shadow-xl transition">
                    <div class="bg-purple-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-check-circle text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Verifikasi Cepat</h3>
                    <p class="text-gray-700">Bendahara dapat memverifikasi pembayaran dengan sistem yang efisien</p>
                </div>

                <!-- Feature 4 -->
                <div class="bg-gradient-to-br from-yellow-50 to-yellow-100 rounded-xl p-8 hover:shadow-xl transition">
                    <div class="bg-yellow-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-bell text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Notifikasi Real-time</h3>
                    <p class="text-gray-700">Pengingat pembayaran dan notifikasi status verifikasi otomatis</p>
                </div>

                <!-- Feature 5 -->
                <div class="bg-gradient-to-br from-red-50 to-red-100 rounded-xl p-8 hover:shadow-xl transition">
                    <div class="bg-red-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-history text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Riwayat Lengkap</h3>
                    <p class="text-gray-700">Lihat riwayat pembayaran 1 tahun terakhir dengan detail lengkap</p>
                </div>

                <!-- Feature 6 -->
                <div class="bg-gradient-to-br from-indigo-50 to-indigo-100 rounded-xl p-8 hover:shadow-xl transition">
                    <div class="bg-indigo-600 w-16 h-16 rounded-full flex items-center justify-center mb-6">
                        <i class="fas fa-file-excel text-2xl text-white"></i>
                    </div>
                    <h3 class="text-xl font-bold text-gray-900 mb-3">Laporan Excel</h3>
                    <p class="text-gray-700">Export data pembayaran ke Excel untuk keperluan administrasi</p>
                </div>
            </div>
        </div>
    </section>

    <!-- About Section -->
    <section id="about" class="py-20 bg-gray-50">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-2 gap-12 items-center">
                <div>
                    <h2 class="text-3xl md:text-4xl font-bold text-gray-900 mb-6">Tentang Sistem Kami</h2>
                    <p class="text-lg text-gray-700 mb-4">
                        Sistem Manajemen Iuran Gereja dirancang untuk mempermudah pengelolaan iuran jemaat dengan sistem yang transparan dan akuntabel.
                    </p>
                    <p class="text-lg text-gray-700 mb-6">
                        Dengan 3 level akses (Admin, Bendahara, Umat), setiap pengguna memiliki peran dan tanggung jawab yang jelas dalam mengelola iuran gereja.
                    </p>
                    <div class="space-y-4">
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 text-xl mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Admin</h4>
                                <p class="text-gray-600">Mengelola data umat dan bendahara</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 text-xl mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Bendahara</h4>
                                <p class="text-gray-600">Memverifikasi pembayaran per lingkungan</p>
                            </div>
                        </div>
                        <div class="flex items-start">
                            <i class="fas fa-check-circle text-green-500 text-xl mr-3 mt-1"></i>
                            <div>
                                <h4 class="font-semibold text-gray-900">Umat</h4>
                                <p class="text-gray-600">Melakukan pembayaran dan melihat riwayat</p>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="bg-gradient-to-br from-purple-100 to-blue-100 rounded-2xl p-8 shadow-xl">
                    <div class="space-y-6">
                        <div class="bg-white rounded-lg p-6 shadow-md">
                            <div class="flex items-center mb-3">
                                <div class="bg-purple-100 rounded-full p-3 mr-4">
                                    <i class="fas fa-shield-alt text-purple-600 text-xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-900">Aman & Terpercaya</h4>
                            </div>
                            <p class="text-gray-600">Data terenkripsi dan sistem keamanan berlapis</p>
                        </div>
                        <div class="bg-white rounded-lg p-6 shadow-md">
                            <div class="flex items-center mb-3">
                                <div class="bg-blue-100 rounded-full p-3 mr-4">
                                    <i class="fas fa-mobile-alt text-blue-600 text-xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-900">Responsive</h4>
                            </div>
                            <p class="text-gray-600">Dapat diakses dari smartphone, tablet, dan desktop</p>
                        </div>
                        <div class="bg-white rounded-lg p-6 shadow-md">
                            <div class="flex items-center mb-3">
                                <div class="bg-green-100 rounded-full p-3 mr-4">
                                    <i class="fas fa-clock text-green-600 text-xl"></i>
                                </div>
                                <h4 class="font-semibold text-gray-900">Real-time</h4>
                            </div>
                            <p class="text-gray-600">Update status pembayaran secara langsung</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="gradient-bg text-white py-16">
        <div class="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
            <h2 class="text-3xl md:text-4xl font-bold mb-4">Siap Memulai?</h2>
            <p class="text-xl mb-8 text-purple-100">Login sekarang dan kelola iuran gereja dengan lebih mudah</p>
            <a href="{{ route('login') }}" class="inline-block px-8 py-4 bg-white text-purple-600 rounded-lg font-semibold hover:bg-gray-100 transition shadow-lg">
                <i class="fas fa-sign-in-alt mr-2"></i>Login ke Sistem
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer class="bg-gray-900 text-white py-12">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid md:grid-cols-3 gap-8">
                <div>
                    <div class="flex items-center mb-4">
                        <i class="fas fa-church text-2xl text-purple-400 mr-3"></i>
                        <span class="text-xl font-bold">Iuran Gereja</span>
                    </div>
                    <p class="text-gray-400">Sistem manajemen iuran gereja yang modern dan efisien</p>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Kontak</h4>
                    <div class="space-y-2 text-gray-400">
                        <p><i class="fas fa-phone mr-2"></i> (021) 1234-5678</p>
                        <p><i class="fas fa-envelope mr-2"></i> info@iurangereja.com</p>
                        <p><i class="fas fa-map-marker-alt mr-2"></i> Jakarta, Indonesia</p>
                    </div>
                </div>
                <div>
                    <h4 class="font-semibold mb-4">Link</h4>
                    <div class="space-y-2">
                        <a href="#features" class="block text-gray-400 hover:text-white transition">Fitur</a>
                        <a href="#about" class="block text-gray-400 hover:text-white transition">Tentang</a>
                        <a href="{{ route('login') }}" class="block text-gray-400 hover:text-white transition">Login</a>
                    </div>
                </div>
            </div>
            <div class="border-t border-gray-800 mt-8 pt-8 text-center text-gray-400">
                <p>&copy; {{ date('Y') }} Iuran Gereja. All rights reserved.</p>
            </div>
        </div>
    </footer>
</body>
</html>
