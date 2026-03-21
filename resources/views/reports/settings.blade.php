<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Pengaturan Laporan') }}
            </h2>
            <a href="{{ route('reports.index') }}" 
               class="bg-gray-600 hover:bg-gray-700 text-white font-medium py-2 px-4 rounded-lg transition duration-200">
                ← Kembali
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <!-- Success Message -->
            @if(session('success'))
                <div class="mb-6 bg-green-50 border border-green-200 text-green-800 px-4 py-3 rounded-lg">
                    {{ session('success') }}
                </div>
            @endif

            <!-- Settings Form -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <form action="{{ route('reports.settings.save') }}" method="POST">
                        @csrf

                        <div class="space-y-6">
                            <!-- Report Title -->
                            <div>
                                <label for="report_title" class="block text-sm font-medium text-gray-700">
                                    Judul Laporan
                                </label>
                                <input type="text" 
                                       name="report_title" 
                                       id="report_title" 
                                       value="{{ old('report_title', $settings->report_title) }}"
                                       required
                                       class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('report_title') border-red-500 @enderror"
                                       placeholder="Contoh: Laporan Penjualan Harian">
                                @error('report_title')
                                    <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                                <p class="mt-1 text-xs text-gray-500">Judul yang akan muncul di laporan PDF/Excel</p>
                            </div>

                            <!-- Business Information Section -->
                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Informasi Bisnis</h3>
                                
                                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                                    <!-- Business Name -->
                                    <div class="md:col-span-2">
                                        <label for="business_name" class="block text-sm font-medium text-gray-700">
                                            Nama Bisnis
                                        </label>
                                        <input type="text" 
                                               name="business_name" 
                                               id="business_name" 
                                               value="{{ old('business_name', $settings->business_name) }}"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('business_name')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Business Address -->
                                    <div class="md:col-span-2">
                                        <label for="business_address" class="block text-sm font-medium text-gray-700">
                                            Alamat Bisnis
                                        </label>
                                        <textarea name="business_address" 
                                                  id="business_address" 
                                                  rows="3"
                                                  class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('business_address', $settings->business_address) }}</textarea>
                                        @error('business_address')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>

                                    <!-- Business Phone -->
                                    <div>
                                        <label for="business_phone" class="block text-sm font-medium text-gray-700">
                                            Telepon
                                        </label>
                                        <input type="text" 
                                               name="business_phone" 
                                               id="business_phone" 
                                               value="{{ old('business_phone', $settings->business_phone) }}"
                                               class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                                        @error('business_phone')
                                            <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                        @enderror
                                    </div>
                                </div>
                            </div>

                            <!-- Display Options -->
                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Tampilan Laporan</h3>
                                
                                <div class="space-y-3">
                                    <!-- Show Logo -->
                                    <div class="flex items-center">
                                        <input type="checkbox" 
                                               name="show_logo" 
                                               id="show_logo" 
                                               value="1"
                                               {{ old('show_logo', $settings->show_logo) ? 'checked' : '' }}
                                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="show_logo" class="ml-2 block text-sm text-gray-700">
                                            Tampilkan Logo (jika ada)
                                        </label>
                                    </div>

                                    <!-- Show Address -->
                                    <div class="flex items-center">
                                        <input type="checkbox" 
                                               name="show_address" 
                                               id="show_address" 
                                               value="1"
                                               {{ old('show_address', $settings->show_address) ? 'checked' : '' }}
                                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="show_address" class="ml-2 block text-sm text-gray-700">
                                            Tampilkan Alamat Bisnis
                                        </label>
                                    </div>

                                    <!-- Show Payment Breakdown -->
                                    <div class="flex items-center">
                                        <input type="checkbox" 
                                               name="show_payment_breakdown" 
                                               id="show_payment_breakdown" 
                                               value="1"
                                               {{ old('show_payment_breakdown', $settings->show_payment_breakdown) ? 'checked' : '' }}
                                               class="h-4 w-4 text-indigo-600 focus:ring-indigo-500 border-gray-300 rounded">
                                        <label for="show_payment_breakdown" class="ml-2 block text-sm text-gray-700">
                                            Tampilkan Rincian Metode Pembayaran
                                        </label>
                                    </div>
                                </div>
                            </div>

                            <!-- Format Options -->
                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Format</h3>
                                
                                <div>
                                    <label for="currency_format" class="block text-sm font-medium text-gray-700">
                                        Format Mata Uang
                                    </label>
                                    <input type="text" 
                                           name="currency_format" 
                                           id="currency_format" 
                                           value="{{ old('currency_format', $settings->currency_format) }}"
                                           required
                                           class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500 @error('currency_format') border-red-500 @enderror"
                                           placeholder="Rp">
                                    @error('currency_format')
                                        <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
                                    @enderror
                                </div>
                            </div>

                            <!-- Footer Note -->
                            <div class="border-t border-gray-200 pt-6">
                                <h3 class="text-lg font-medium text-gray-900 mb-4">Catatan Kaki</h3>
                                
                                <div>
                                    <label for="footer_note" class="block text-sm font-medium text-gray-700">
                                        Catatan Tambahan (opsional)
                                    </label>
                                    <textarea name="footer_note" 
                                              id="footer_note" 
                                              rows="2"
                                              class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">{{ old('footer_note', $settings->footer_note) }}</textarea>
                                    <p class="mt-1 text-xs text-gray-500">Catatan yang akan muncul di bagian bawah laporan</p>
                                </div>
                            </div>
                        </div>

                        <!-- Buttons -->
                        <div class="mt-6 flex items-center gap-4">
                            <button type="submit" 
                                    class="bg-indigo-600 hover:bg-indigo-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200">
                                Simpan Pengaturan
                            </button>
                            <a href="{{ route('reports.index') }}" 
                               class="text-gray-600 hover:text-gray-800 font-medium">
                                Batal
                            </a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Export Buttons -->
            <div class="mt-6 bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-medium text-gray-900 mb-4">Export Laporan</h3>
                    
                    <form action="{{ route('reports.export.pdf') }}" method="GET" target="_blank" class="inline">
                        <input type="hidden" name="start_date" value="{{ request('start_date', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date', \Carbon\Carbon::today()->format('Y-m-d')) }}">
                        <button type="submit" 
                                class="bg-red-600 hover:bg-red-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export PDF
                        </button>
                    </form>

                    <form action="{{ route('reports.export.excel') }}" method="GET" class="inline ml-4">
                        <input type="hidden" name="start_date" value="{{ request('start_date', \Carbon\Carbon::now()->startOfMonth()->format('Y-m-d')) }}">
                        <input type="hidden" name="end_date" value="{{ request('end_date', \Carbon\Carbon::today()->format('Y-m-d')) }}">
                        <button type="submit" 
                                class="bg-green-600 hover:bg-green-700 text-white font-medium py-2 px-6 rounded-lg transition duration-200 flex items-center gap-2">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 17v-2m3 2v-4m3 4v-6m2 10H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            Export Excel
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
