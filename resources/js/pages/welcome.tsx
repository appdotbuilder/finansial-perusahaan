import React from 'react';
import { type SharedData } from '@/types';
import { Head, Link, usePage } from '@inertiajs/react';

export default function Welcome() {
    const { auth } = usePage<SharedData>().props;

    const features = [
        {
            icon: '💰',
            title: 'Manajemen Transaksi',
            description: 'Catat dan pantau semua pemasukan dan pengeluaran dengan sistem akuntansi double-entry yang akurat.',
            points: ['Pencatatan otomatis', 'Klasifikasi transaksi', 'Laporan real-time']
        },
        {
            icon: '🧾',
            title: 'Sistem Invoice',
            description: 'Buat, kirim, dan lacak invoice dengan mudah. Pantau pembayaran yang tertunda.',
            points: ['Template invoice', 'Reminder otomatis', 'Status tracking']
        },
        {
            icon: '🏢',
            title: 'Manajemen Aset',
            description: 'Kelola aset perusahaan dengan sistem depresiasi otomatis dan pelacakan nilai buku.',
            points: ['Depresiasi otomatis', 'Kategori aset', 'Laporan nilai']
        },
        {
            icon: '📈',
            title: 'Portofolio Investasi',
            description: 'Pantau dan analisis performa investasi dengan tracking gain/loss real-time.',
            points: ['Multi-asset class', 'ROI tracking', 'Performance analytics']
        }
    ];

    const stats = [
        { label: 'Transaksi', value: '10,000+', icon: '💸' },
        { label: 'Invoice', value: '2,500+', icon: '📄' },
        { label: 'Aset Tracking', value: '500+', icon: '🏗️' },
        { label: 'Investment ROI', value: '+15.2%', icon: '📊' }
    ];

    const roles = [
        { role: 'Admin', access: 'Full Control', badge: 'bg-red-100 text-red-800' },
        { role: 'Manager', access: 'Financial Management', badge: 'bg-blue-100 text-blue-800' },
        { role: 'Accountant', access: 'Transaction & Reports', badge: 'bg-green-100 text-green-800' },
        { role: 'Viewer', access: 'Read-Only Access', badge: 'bg-gray-100 text-gray-800' }
    ];

    return (
        <>
            <Head title="Financial Management System" />
            <div className="min-h-screen bg-gradient-to-br from-blue-50 via-white to-indigo-50">
                {/* Navigation */}
                <nav className="bg-white shadow-sm border-b">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="flex justify-between items-center py-4">
                            <div className="flex items-center space-x-2">
                                <span className="text-2xl">💼</span>
                                <h1 className="text-xl font-bold text-gray-900">FinanceManager</h1>
                            </div>
                            <div className="flex items-center space-x-4">
                                {auth.user ? (
                                    <Link
                                        href="/dashboard"
                                        className="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                                    >
                                        🚀 Dashboard
                                    </Link>
                                ) : (
                                    <div className="flex space-x-3">
                                        <Link
                                            href={route('login')}
                                            className="inline-flex items-center px-4 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors"
                                        >
                                            🔑 Masuk
                                        </Link>
                                        <Link
                                            href={route('register')}
                                            className="inline-flex items-center px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors"
                                        >
                                            ✨ Daftar
                                        </Link>
                                    </div>
                                )}
                            </div>
                        </div>
                    </div>
                </nav>

                {/* Hero Section */}
                <div className="py-16 px-4 sm:px-6 lg:px-8">
                    <div className="max-w-7xl mx-auto text-center">
                        <div className="mb-8">
                            <h1 className="text-5xl font-bold text-gray-900 mb-4">
                                💼 Sistem Manajemen Keuangan Perusahaan
                            </h1>
                            <p className="text-xl text-gray-600 max-w-3xl mx-auto leading-relaxed">
                                Platform komprehensif untuk mengelola finansial perusahaan dengan fitur real-time monitoring, 
                                laporan otomatis, dan analisis mendalam untuk pengambilan keputusan yang tepat.
                            </p>
                        </div>

                        {/* Quick Stats */}
                        <div className="grid grid-cols-2 md:grid-cols-4 gap-6 mb-12">
                            {stats.map((stat, index) => (
                                <div key={index} className="bg-white rounded-xl p-6 shadow-lg border">
                                    <div className="text-3xl mb-2">{stat.icon}</div>
                                    <div className="text-2xl font-bold text-gray-900">{stat.value}</div>
                                    <div className="text-sm text-gray-600">{stat.label}</div>
                                </div>
                            ))}
                        </div>

                        {auth.user ? (
                            <div className="bg-white rounded-2xl p-8 shadow-xl border mb-12">
                                <div className="flex items-center justify-center space-x-4 mb-6">
                                    <div className="w-12 h-12 bg-blue-100 rounded-full flex items-center justify-center">
                                        <span className="text-2xl">👋</span>
                                    </div>
                                    <div>
                                        <h2 className="text-2xl font-bold text-gray-900">
                                            Selamat Datang, {auth.user.name}!
                                        </h2>
                                        <p className="text-gray-600">Siap mengelola keuangan perusahaan hari ini?</p>
                                    </div>
                                </div>
                                <div className="flex justify-center space-x-4">
                                    <Link 
                                        href="/dashboard"
                                        className="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium"
                                    >
                                        🚀 Buka Dashboard
                                    </Link>
                                    <button className="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium">
                                        📊 Lihat Transaksi
                                    </button>
                                </div>
                            </div>
                        ) : (
                            <div className="bg-white rounded-2xl p-8 shadow-xl border mb-12">
                                <h2 className="text-2xl font-bold text-gray-900 mb-4">
                                    🔐 Mulai Kelola Keuangan Perusahaan
                                </h2>
                                <p className="text-gray-600 mb-6">
                                    Daftar sekarang untuk mengakses semua fitur manajemen keuangan yang canggih
                                </p>
                                <div className="flex justify-center space-x-4">
                                    <Link 
                                        href={route('register')}
                                        className="inline-flex items-center px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors font-medium"
                                    >
                                        ✨ Daftar Gratis
                                    </Link>
                                    <Link 
                                        href={route('login')}
                                        className="inline-flex items-center px-6 py-3 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50 transition-colors font-medium"
                                    >
                                        🔑 Masuk
                                    </Link>
                                </div>
                            </div>
                        )}
                    </div>
                </div>

                {/* Features Section */}
                <div className="py-16 bg-white">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-12">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">
                                🚀 Fitur Unggulan Sistem Keuangan
                            </h2>
                            <p className="text-lg text-gray-600">
                                Solusi lengkap untuk mengelola seluruh aspek keuangan perusahaan Anda
                            </p>
                        </div>

                        <div className="grid gap-8 md:grid-cols-2 lg:grid-cols-4">
                            {features.map((feature, index) => (
                                <div key={index} className="bg-white border rounded-xl p-6 shadow-lg hover:shadow-xl transition-shadow">
                                    <div className="text-center mb-4">
                                        <div className="text-4xl mb-2">{feature.icon}</div>
                                        <h3 className="text-lg font-semibold text-gray-900">{feature.title}</h3>
                                        <p className="text-sm text-gray-600 mt-2">
                                            {feature.description}
                                        </p>
                                    </div>
                                    <ul className="space-y-2">
                                        {feature.points.map((point, idx) => (
                                            <li key={idx} className="flex items-center text-sm text-gray-600">
                                                <span className="w-1.5 h-1.5 bg-blue-500 rounded-full mr-2"></span>
                                                {point}
                                            </li>
                                        ))}
                                    </ul>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Multi-User Support */}
                <div className="py-16 bg-gray-50">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
                        <div className="text-center mb-12">
                            <h2 className="text-3xl font-bold text-gray-900 mb-4">
                                👥 Sistem Multi-User dengan Role Management
                            </h2>
                            <p className="text-lg text-gray-600">
                                Kontrol akses yang granular untuk berbagai peran dalam organisasi
                            </p>
                        </div>

                        <div className="grid gap-6 md:grid-cols-2 lg:grid-cols-4">
                            {roles.map((roleInfo, index) => (
                                <div key={index} className="bg-white border rounded-xl p-6 text-center shadow-lg">
                                    <h3 className="text-lg font-semibold text-gray-900 mb-2">{roleInfo.role}</h3>
                                    <span className={`inline-block px-3 py-1 rounded-full text-xs font-medium ${roleInfo.badge} mb-3`}>
                                        {roleInfo.access}
                                    </span>
                                    <p className="text-sm text-gray-600">
                                        {roleInfo.role === 'Admin' && 'Akses penuh ke semua fitur dan pengaturan sistem'}
                                        {roleInfo.role === 'Manager' && 'Mengelola transaksi, laporan, dan analisis keuangan'}
                                        {roleInfo.role === 'Accountant' && 'Input transaksi dan membuat laporan keuangan'}
                                        {roleInfo.role === 'Viewer' && 'Melihat dashboard dan laporan tanpa edit'}
                                    </p>
                                </div>
                            ))}
                        </div>
                    </div>
                </div>

                {/* Technology Stack */}
                <div className="py-16 bg-white">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <h2 className="text-3xl font-bold text-gray-900 mb-4">
                            ⚡ Teknologi Modern & Reliable
                        </h2>
                        <p className="text-lg text-gray-600 mb-8">
                            Dibangun dengan teknologi terdepan untuk performa dan keamanan maksimal
                        </p>
                        
                        <div className="grid grid-cols-2 md:grid-cols-6 gap-8 items-center justify-items-center">
                            <div className="flex flex-col items-center space-y-2">
                                <div className="w-16 h-16 bg-red-100 rounded-lg flex items-center justify-center">
                                    <span className="text-2xl">🐘</span>
                                </div>
                                <span className="text-sm font-medium">Laravel</span>
                            </div>
                            <div className="flex flex-col items-center space-y-2">
                                <div className="w-16 h-16 bg-blue-100 rounded-lg flex items-center justify-center">
                                    <span className="text-2xl">⚛️</span>
                                </div>
                                <span className="text-sm font-medium">React</span>
                            </div>
                            <div className="flex flex-col items-center space-y-2">
                                <div className="w-16 h-16 bg-purple-100 rounded-lg flex items-center justify-center">
                                    <span className="text-2xl">🔗</span>
                                </div>
                                <span className="text-sm font-medium">Inertia.js</span>
                            </div>
                            <div className="flex flex-col items-center space-y-2">
                                <div className="w-16 h-16 bg-green-100 rounded-lg flex items-center justify-center">
                                    <span className="text-2xl">🗃️</span>
                                </div>
                                <span className="text-sm font-medium">MySQL</span>
                            </div>
                            <div className="flex flex-col items-center space-y-2">
                                <div className="w-16 h-16 bg-yellow-100 rounded-lg flex items-center justify-center">
                                    <span className="text-2xl">📱</span>
                                </div>
                                <span className="text-sm font-medium">Responsive</span>
                            </div>
                            <div className="flex flex-col items-center space-y-2">
                                <div className="w-16 h-16 bg-indigo-100 rounded-lg flex items-center justify-center">
                                    <span className="text-2xl">🔒</span>
                                </div>
                                <span className="text-sm font-medium">Secure</span>
                            </div>
                        </div>
                    </div>
                </div>

                {/* CTA Section */}
                <div className="py-16 bg-gradient-to-r from-blue-600 to-indigo-700">
                    <div className="max-w-4xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <h2 className="text-3xl font-bold text-white mb-4">
                            🎯 Siap Mengoptimalkan Keuangan Perusahaan?
                        </h2>
                        <p className="text-lg text-blue-100 mb-8">
                            Bergabunglah dengan perusahaan-perusahaan yang telah mempercayai sistem kami 
                            untuk mengelola keuangan mereka dengan lebih efisien dan akurat.
                        </p>
                        
                        {!auth.user && (
                            <div className="flex flex-col sm:flex-row gap-4 justify-center">
                                <Link 
                                    href={route('register')}
                                    className="inline-flex items-center px-6 py-3 bg-white text-blue-600 rounded-lg hover:bg-gray-100 transition-colors font-medium"
                                >
                                    🚀 Mulai Sekarang
                                </Link>
                                <Link 
                                    href={route('login')}
                                    className="inline-flex items-center px-6 py-3 border border-white text-white rounded-lg hover:bg-white hover:text-blue-600 transition-colors font-medium"
                                >
                                    📊 Lihat Demo
                                </Link>
                            </div>
                        )}
                    </div>
                </div>

                {/* Footer */}
                <footer className="bg-gray-900 text-white py-8">
                    <div className="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-center">
                        <div className="flex items-center justify-center space-x-2 mb-4">
                            <span className="text-2xl">💼</span>
                            <span className="text-xl font-bold">FinanceManager</span>
                        </div>
                        <p className="text-gray-400">
                            Sistem Manajemen Keuangan Perusahaan Terdepan
                        </p>
                    </div>
                </footer>
            </div>
        </>
    );
}