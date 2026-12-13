<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Ticket - {{ $transaksi->kode_transaksi }} - Wanderlust</title>
    <!-- Tailwind CSS -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        brand: {
                            DEFAULT: '#076F82',
                            light: '#0a8ca3',
                            dark: '#05515e',
                        }
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <!-- Google Fonts & FontAwesome -->
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <style>
        body {
            font-family: 'Inter', sans-serif;
            background-color: #f9fafb;
        }

        body, body *, .history-flow, .ticket-flow * { font-family: 'Inter', sans-serif !important; }
        body *:not(.fa):not(.fas):not(.far):not(.fab):not(.fa-solid):not(.fa-regular):not([class*="fa-"]) { font-family: 'Inter', sans-serif !important; }

        .fa, .fas, .far, .fab, .fa-solid, .fa-regular, [class*="fa-"], [class*="fa-"]::before {
            font-family: "Font Awesome 6 Free", "Font Awesome 5 Free", "FontAwesome" !important;
            font-weight: 900 !important;
        }

        /* Print Media Styles */
        @media print {
            body {
                background-color: #ffffff !important;
                color: #000000 !important;
                margin: 0 !important;
                padding: 1cm !important;
            }
            .no-print {
                display: none !important;
            }
            .print-card {
                box-shadow: none !important;
                border: 1px dashed #e5e7eb !important;
                border-radius: 0px !important;
                background-color: #ffffff !important;
                page-break-inside: avoid;
            }
            * {
                -webkit-print-color-adjust: exact !important;
                print-color-adjust: exact !important;
            }
        }
    </style>
</head>
<body class="min-h-screen flex flex-col items-center justify-center p-4 md:p-8 ticket-flow">

    <!-- Action Buttons (Hidden on Print) -->
    <div class="no-print w-full max-w-4xl flex justify-between items-center mb-6">
        <a href="{{ route('transaksi.riwayat') }}" class="px-4 py-2 bg-white text-gray-700 hover:text-brand font-bold text-xs rounded-none border border-gray-200 transition-colors flex items-center gap-2">
            <i class="fas fa-arrow-left"></i> Kembali ke Riwayat
        </a>
        <button onclick="window.print()" class="px-5 py-2.5 bg-[#076F82] hover:bg-[#05515e] text-white font-bold text-xs rounded-none transition-colors flex items-center gap-2 border border-transparent">
            <i class="fas fa-print"></i> Cetak Tiket
        </button>
    </div>

    <!-- Ticket Wrapper Container -->
    <div class="w-full max-w-4xl bg-white rounded-none print-card border border-dashed border-gray-300 flex flex-col md:flex-row relative">
        
        <!-- Left Side: Main Info (Boarding Pass Main Body) -->
        <div class="flex-grow p-6 md:p-8 flex flex-col justify-between">
            <!-- Header: Logo and Title -->
            <div class="flex items-center justify-between border-b border-gray-100 pb-4 mb-5">
                <div class="flex items-center gap-2">
                    <img src="{{ asset('/images/Logos/Wanderlust Logo Circle.png') }}" class="h-8 w-8 border border-gray-200 rounded-none bg-white p-0.5" alt="Wanderlust Logo">
                    <span class="text-lg font-extrabold tracking-tight text-brand">Wanderlust</span>
                </div>
                <div class="text-right">
                    <span class="bg-[#dcfce7] text-[#15803d] border border-[#bbf7d0] px-3 py-1 rounded-none text-[10px] font-bold uppercase tracking-wider inline-flex items-center gap-1.5">
                        <i class="fas fa-check-circle text-[8px]"></i> Lunas
                    </span>
                </div>
            </div>

            <!-- E-Ticket Title -->
            <div class="mb-5">
                <p class="text-[10px] font-bold text-brand uppercase tracking-wider mb-1">E-Ticket Resmi</p>
                <h1 class="text-xl md:text-2xl font-extrabold text-gray-900 leading-tight">
                    {{ $transaksi->tiket->tempatWisata->nama_tempat }}
                </h1>
                <p class="text-xs font-semibold text-gray-500 mt-0.5">{{ $transaksi->tiket->nama_tiket }}</p>
            </div>

            <!-- Grid Details -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-x-6 gap-y-4 py-5 border-t border-b border-gray-100 mb-5">
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Kode Booking</p>
                    <p class="text-sm font-semibold text-gray-900 font-mono">{{ $transaksi->kode_transaksi }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Nama Pengunjung</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $transaksi->wisatawan->user->name }}</p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Tanggal Kunjungan</p>
                    <p class="text-sm font-semibold text-brand">
                        {{ \Carbon\Carbon::parse($transaksi->tanggal_transaksi)->translatedFormat('d F Y') }}
                    </p>
                </div>
                <div>
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Jumlah Tiket</p>
                    <p class="text-sm font-semibold text-gray-900">{{ $transaksi->jumlah_tiket }} Orang</p>
                </div>
                <div class="sm:col-span-2">
                    <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-0.5">Metode Pembayaran</p>
                    <p class="text-sm font-semibold text-gray-700">
                        {{ $transaksi->pembayaran->metode_pembayaran ?? 'QRIS' }}
                    </p>
                </div>
            </div>

            <!-- Footer: Important notice -->
            <div class="flex items-start gap-3 bg-gray-50 p-4 rounded-none border border-gray-200">
                <i class="fas fa-info-circle text-brand mt-0.5"></i>
                <div class="text-xs text-gray-600 leading-relaxed font-medium">
                    <strong class="text-gray-900 font-bold block mb-0.5">Penting:</strong>
                    Tunjukkan QR Code ini di gerbang masuk destinasi wisata. Tiket hanya berlaku untuk 1x kunjungan sesuai tanggal pemesanan.
                </div>
            </div>
        </div>

        <!-- Right Side: Tear-off Stub (QR Code & Booking Details) -->
        <div class="w-full md:w-72 bg-gray-50/40 p-6 md:p-8 flex flex-col items-center justify-center border-t border-gray-200 md:border-t-0 md:border-l border-dashed border-gray-300 relative">
            
            <div class="text-center w-full">
                <p class="text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Kode Booking</p>
                <div class="text-base font-bold text-gray-900 tracking-wider bg-white border border-gray-200 px-3 py-1.5 rounded-none mb-5 inline-block font-mono">
                    {{ $transaksi->kode_transaksi }}
                </div>
            </div>

            <!-- QR Code Section -->
            <div class="bg-white p-3 border border-gray-200 rounded-none mb-5 flex items-center justify-center">
                <img src="https://api.qrserver.com/v1/create-qr-code/?size=150x150&data={{ urlencode($transaksi->kode_transaksi) }}" 
                     alt="QR Code Booking" 
                     class="w-32 h-32 md:w-36 md:h-36">
            </div>

            <div class="text-center">
                <span class="text-[10px] font-bold text-gray-500 uppercase tracking-wider">Pindai di Gerbang Masuk</span>
                <p class="text-[9px] text-gray-400 mt-1 font-medium leading-relaxed">Tunjukkan QR Code dari layar HP atau hasil cetak kertas</p>
            </div>
        </div>

    </div>

    <!-- Small Footer credits for printed version -->
    <div class="mt-8 text-center text-xs text-gray-400 font-bold tracking-widest uppercase no-print">
        &copy; 2026 Wanderlust. All rights reserved.
    </div>

</body>
</html>
