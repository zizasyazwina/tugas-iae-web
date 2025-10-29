@extends('layouts.app')

@section('title', 'Checkout')

@section('content')
<div class="max-w-4xl mx-auto bg-white p-6 md:p-8 rounded-lg shadow-xl">
    <h1 class="text-2xl md:text-3xl font-bold mb-6 border-b pb-4 text-gray-800">Checkout</h1>

    {{-- Pastikan $checkoutItems ada dan tidak kosong --}}
    @if(isset($checkoutItems) && count($checkoutItems) > 0)

        <div class="border rounded-lg mb-8 bg-gray-50 shadow-sm">
            <p class="text-sm font-semibold text-gray-700 p-4 border-b bg-gray-100 rounded-t-lg">Produk Dipesan ({{ count($checkoutItems) }} item)</p>
            <div class="divide-y">
                @foreach($checkoutItems as $item)
                    <div class="flex items-start space-x-4 p-4">
                        @if($item['post']->image)
                            <img src="{{ $item['post']->image_url }}" alt="{{ $item['post']->title }}" class="w-16 h-16 object-cover rounded border flex-shrink-0">
                        @else
                            <div class="w-16 h-16 bg-gray-200 rounded flex items-center justify-center text-gray-400 flex-shrink-0"><i class="fas fa-image"></i></div>
                        @endif
                        <div class="flex-1 min-w-0">
                            <h3 class="text-md font-semibold text-gray-800 truncate">{{ $item['post']->title }}</h3>
                            <p class="text-xs text-gray-500">Qty: {{ $item['quantity'] }}</p>
                            <p class="text-sm font-medium text-green-700 mt-1">Rp {{ number_format($item['post']->price, 0, ',', '.') }}</p>
                        </div>
                        <p class="text-md font-semibold text-gray-800 whitespace-nowrap">Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</p>
                    </div>
                @endforeach
            </div>
        </div>

        <form action="{{ route('order.place') }}" method="POST" id="checkout-form">
            @csrf
            {{-- Tidak perlu post_id lagi, data diambil dari session di backend --}}
            <input type="hidden" name="origin_area_id_form" id="origin_area_id">
            <input type="hidden" name="destination_area_id_form" id="destination_area_id">
            <input type="hidden" name="shipping_address_combined" id="shipping_address_combined">
            <input type="hidden" name="shipping_option" id="shipping_option_hidden">

            <div class="grid grid-cols-1 md:grid-cols-5 gap-8">
                <div class="md:col-span-3 space-y-8">
                    {{-- Alamat Asal --}}
                    <section>
                        <h3 class="text-xl font-semibold mb-4 border-l-4 border-indigo-500 pl-3">1. Alamat Asal</h3>
                        <div class="relative p-5 rounded-lg border bg-indigo-50">
                            <label for="origin_search" class="block text-sm font-medium">Cari Kecamatan/Kelurahan Asal</label>
                            <input type="text" id="origin_search" placeholder="Ketik min. 3 huruf..." class="w-full mt-1 p-2 border rounded-md" required>
                            <div id="origin_results" class="absolute z-30 w-full bg-white border mt-1 max-h-48 overflow-y-auto hidden shadow-lg"></div>
                            <p id="selected_origin_area" class="text-sm text-indigo-700 mt-2 hidden"></p>
                        </div>
                    </section>
                     {{-- Alamat Tujuan --}}
                    <section>
                        <h3 class="text-xl font-semibold mb-4 border-l-4 border-blue-500 pl-3">2. Alamat Tujuan</h3>
                        <div class="space-y-4 p-5 rounded-lg border bg-blue-50">
                           <div class="relative">
                                <label for="destination_search" class="block text-sm font-medium">Cari Kecamatan/Kelurahan Tujuan</label>
                                <input type="text" id="destination_search" placeholder="Ketik min. 3 huruf..." class="w-full mt-1 p-2 border rounded-md" required>
                                <div id="destination_results" class="absolute z-20 w-full bg-white border mt-1 max-h-48 overflow-y-auto hidden shadow-lg"></div>
                                <p id="selected_destination_area" class="text-sm text-blue-700 mt-2 hidden"></p>
                            </div>
                             <div>
                                <label for="postal_code" class="block text-sm font-medium">Kode Pos</label>
                                <input type="number" name="postal_code_display" id="postal_code" placeholder="Otomatis" class="w-full mt-1 p-2 border bg-gray-100 rounded-md" required readonly>
                            </div>
                            <div>
                                <label for="shipping_address_detail" class="block text-sm font-medium">Detail Alamat</label>
                                <textarea name="shipping_address_detail" id="shipping_address_detail" rows="3" placeholder="Nama Jalan, No Rumah, RT/RW..." class="w-full mt-1 p-2 border rounded-md" required></textarea>
                            </div>
                        </div>
                    </section>
                    {{-- Opsi Pengiriman --}}
                    <section>
                         <h3 class="text-xl font-semibold mb-4 border-l-4 border-green-500 pl-3">3. Opsi Pengiriman</h3>
                         <div class="space-y-3 p-5 rounded-lg border bg-green-50">
                             <label class="block text-sm font-medium mb-3">Pilih Kurir:</label>
                             <div id="courier-selection" class="grid grid-cols-3 gap-3">
                                {{-- Tombol Kurir --}}
                                <button type="button" data-courier="jne" class="courier-btn p-2 border bg-white rounded-md text-sm">JNE</button>
                                <button type="button" data-courier="tiki" class="courier-btn p-2 border bg-white rounded-md text-sm">TIKI</button>
                                <button type="button" data-courier="pos" class="courier-btn p-2 border bg-white rounded-md text-sm">POS</button>
                                <button type="button" data-courier="sicepat" class="courier-btn p-2 border bg-white rounded-md text-sm">SiCepat</button>
                                <button type="button" data-courier="jnt" class="courier-btn p-2 border bg-white rounded-md text-sm">J&T</button>
                                <button type="button" data-courier="anteraja" class="courier-btn p-2 border bg-white rounded-md text-sm">AnterAja</button>
                             </div>
                             <div id="courier-alert" class="hidden mt-3 text-sm text-yellow-700 bg-yellow-100 p-3 rounded-md">Pilih area asal & tujuan.</div>
                            <div id="shipping-options" class="mt-5 border-t border-green-200 pt-4">
                                <p class="text-sm text-gray-500 text-center py-4">Pilih area & kurir.</p>
                            </div>
                        </div>
                    </section>
                </div>
                <div class="md:col-span-2">
                    <div class="sticky top-24">
                        <h3 class="text-xl font-semibold mb-4 border-l-4 border-gray-500 pl-3">4. Ringkasan</h3>
                        <div class="space-y-3 p-5 bg-gray-100 rounded-lg border shadow-inner">
                            <div class="flex justify-between text-gray-700 text-sm"><span>Subtotal Produk</span><span id="subtotal-summary">Rp {{ number_format($subtotal ?? 0, 0, ',', '.') }}</span></div>
                            <div class="flex justify-between text-gray-700 text-sm"><span>Ongkos Kirim</span><span id="shipping-cost-summary">Rp 0</span></div>
                            <div class="border-t my-3"></div>
                            <div class="flex justify-between font-bold text-lg"><span>Total</span><span id="total-cost-summary">Rp {{ number_format($subtotal ?? 0, 0, ',', '.') }}</span></div>
                        </div>
                        <button type="button" onclick="prepareAndSubmitForm()" class="w-full bg-blue-600 text-white font-bold py-3 mt-6 rounded-lg hover:bg-blue-700 disabled:bg-gray-400" id="payment-button" disabled>Proses Pesanan</button>
                    </div>
                </div>
            </div>
        </form>

    @else
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">Error! Gagal memuat item keranjang.</div>
    @endif
</div>

@push('scripts')
{{-- Pastikan data $checkoutItems ada --}}
@if(isset($checkoutItems) && count($checkoutItems) > 0)
<script>
    // --- State Variables ---
    let selectedShippingCost = 0;
    const itemsSubtotal = {{ $subtotal ?? 0 }}; // Ambil subtotal dari Controller
    const totalWeight = {{ $totalWeight ?? 1000 }}; // Ambil total berat dari Controller
    let selectedOriginAreaId = null;
    let selectedDestinationAreaId = null;
    let selectedAreaNameOrigin = '';
    let selectedAreaNameDestination = '';
    let searchTimeoutOrigin;
    let searchTimeoutDestination;

    // --- DOM Elements ---
    const paymentButton = document.getElementById('payment-button');
    const originSearchInput = document.getElementById('origin_search');
    const originResultsDiv = document.getElementById('origin_results');
    const originAreaIdInput = document.getElementById('origin_area_id');
    const selectedOriginAreaP = document.getElementById('selected_origin_area');
    const destinationSearchInput = document.getElementById('destination_search');
    const destinationResultsDiv = document.getElementById('destination_results');
    const destinationAreaIdInput = document.getElementById('destination_area_id');
    const postalCodeInput = document.getElementById('postal_code');
    const selectedDestinationAreaP = document.getElementById('selected_destination_area');
    const courierAlert = document.getElementById('courier-alert');
    const shippingOptionsDiv = document.getElementById('shipping-options');
    const shippingAddressDetailTextarea = document.getElementById('shipping_address_detail');
    const shippingAddressCombinedInput = document.getElementById('shipping_address_combined');
    const shippingOptionHiddenInput = document.getElementById('shipping_option_hidden');

    // --- Autocomplete Function ---
    function setupAutocomplete(searchInput, resultsDiv, areaIdInput, selectedAreaP, areaNameVarSetter, isOrigin = false) {
        searchInput.addEventListener('input', function() { /* ... kode autocomplete ... */ });
        searchInput.addEventListener('blur', function() { /* ... kode blur ... */ });
        searchInput.addEventListener('focus', function() { /* ... kode focus ... */ });
    }

    // --- Initialize Autocomplete ---
    setupAutocomplete(originSearchInput, originResultsDiv, originAreaIdInput, selectedOriginAreaP, (name) => selectedAreaNameOrigin = name, true);
    setupAutocomplete(destinationSearchInput, destinationResultsDiv, destinationAreaIdInput, selectedDestinationAreaP, (name) => selectedAreaNameDestination = name, false);

    // --- Select Area Function ---
    function selectArea(element, inputId) {
        const areaId = element.dataset.areaId;
        const areaName = element.dataset.areaName;
        const postalCode = element.dataset.postalCode;

        if (inputId === 'origin_search') {
            originSearchInput.value = areaName;
            originAreaIdInput.value = areaId;
            selectedOriginAreaP.textContent = `Asal: ${areaName}`;
            selectedOriginAreaP.classList.remove('hidden');
            selectedAreaNameOrigin = areaName;
            selectedOriginAreaId = areaId; // Update state JS
        } else {
            destinationSearchInput.value = areaName;
            destinationAreaIdInput.value = areaId;
            postalCodeInput.value = postalCode;
            selectedDestinationAreaP.textContent = `Tujuan: ${areaName}`;
            selectedDestinationAreaP.classList.remove('hidden');
            selectedAreaNameDestination = areaName;
            selectedDestinationAreaId = areaId; // Update state JS
        }
        resultsDiv = (inputId === 'origin_search') ? originResultsDiv : destinationResultsDiv;
        resultsDiv.classList.add('hidden');

        resetShippingSelection();
        courierAlert.classList.add('hidden');
    }

     // --- Reset Shipping Selection ---
     function resetShippingSelection() { /* ... kode reset ... */ }

    // --- Courier Button Listener ---
    document.querySelectorAll('.courier-btn').forEach(button => {
        button.addEventListener('click', function(event) {
            const courierType = this.dataset.courier;
            if (!selectedOriginAreaId || !selectedDestinationAreaId) {
                courierAlert.classList.remove('hidden'); return;
            }
            courierAlert.classList.add('hidden');
            // UI Feedback
             document.querySelectorAll('.courier-btn').forEach(btn => btn.classList.remove('bg-blue-500', 'text-white', 'ring-2', 'ring-blue-300'));
            event.target.classList.add('bg-blue-500', 'text-white', 'ring-2', 'ring-blue-300');
            event.target.classList.remove('hover:bg-gray-100');

            getShippingCost(courierType); // Panggil fungsi hitung ongkir
        });
    });

    // --- Get Shipping Cost Function ---
    function getShippingCost(courierType) {
        // Ambil ID Area dari variabel JS
        const originId = selectedOriginAreaId;
        const destinationId = selectedDestinationAreaId;
        // PERBAIKAN: Gunakan totalWeight dari Controller
        const weight = totalWeight;

        shippingOptionsDiv.innerHTML = '<p class="text-center py-4 text-gray-600 animate-pulse">Menghitung ongkir...</p>';
        paymentButton.disabled = true;
        resetSummary();

        axios.post('{{ route("shipping.calculate") }}', {
            origin_area_id: originId,
            destination_area_id: destinationId,
            weight: weight, // Kirim total berat
            courier_type: courierType
        })
        .then(response => {
            let html = '';
            // Validasi response.data
            if (response.data && Array.isArray(response.data) && response.data.length > 0) {
                 html += '<h4 class="font-semibold text-gray-700 mb-2 mt-4 text-sm">Pilih Layanan:</h4>';
                 response.data.forEach(option => {
                    if (option.service && option.cost && Array.isArray(option.cost) && option.cost[0] && option.courier) {
                        const costDetail = option.cost[0];
                        const serviceValue = `${option.courier.toUpperCase()} - ${option.service}|${costDetail.value}`;
                        const etd = costDetail.etd ? `Estimasi: ${costDetail.etd}` : '';
                        html += `
                            <label class="block border rounded-md mb-2 hover:bg-gray-50 cursor-pointer transition has-[:checked]:bg-blue-50 has-[:checked]:border-blue-300">
                                <div class="flex items-center justify-between p-3">
                                    <div><span class="font-semibold text-sm">${option.courier.toUpperCase()} - ${option.service}</span><p class="text-xs text-gray-500">${etd}</p></div>
                                    <div class="text-right flex items-center"><span class="font-semibold text-sm mr-3">Rp ${costDetail.value.toLocaleString('id-ID')}</span><input type="radio" name="shipping_option_radio" value="${serviceValue}" onchange="updateTotal(this.value)" class="form-radio h-4 w-4 text-blue-600 focus:ring-blue-500" required></div>
                                </div>
                            </label>`;
                    }
                });
                 if (html === '<h4 class="font-semibold text-gray-700 mb-2 mt-4 text-sm">Pilih Layanan:</h4>') { html = '<p class="text-yellow-600 text-center py-4 text-sm">Tidak ada layanan cocok.</p>'; }
            } else { html = '<p class="text-yellow-600 text-center py-4 text-sm">Tidak ada layanan ditemukan.</p>'; }
            shippingOptionsDiv.innerHTML = html;
        })
        .catch(error => { /* ... error handling ... */ });
    }

    // --- Reset Summary ---
    function resetSummary() {
         document.getElementById('shipping-cost-summary').innerText = 'Rp 0';
         // PERBAIKAN: Gunakan itemsSubtotal dari Controller
         document.getElementById('total-cost-summary').innerText = `Rp ${itemsSubtotal.toLocaleString('id-ID')}`;
    }

    // --- Update Total ---
    function updateTotal(shippingOptionValue) {
        const parts = shippingOptionValue.split('|');
        if (parts.length === 2 && !isNaN(parseInt(parts[1]))) {
            selectedShippingCost = parseInt(parts[1]);
            // PERBAIKAN: Gunakan itemsSubtotal dari Controller
            const total = itemsSubtotal + selectedShippingCost;
            document.getElementById('shipping-cost-summary').innerText = `Rp ${selectedShippingCost.toLocaleString('id-ID')}`;
            document.getElementById('total-cost-summary').innerText = `Rp ${total.toLocaleString('id-ID')}`;
            shippingOptionHiddenInput.value = shippingOptionValue;
            paymentButton.disabled = false;
        } else { /* ... error handling ... */ }
    }

     // --- Prepare & Submit Form ---
     function prepareAndSubmitForm() {
        const detailAddress = shippingAddressDetailTextarea.value.trim();
        const areaOriginName = selectedAreaNameOrigin;
        const areaDestinationName = selectedAreaNameDestination;
        const postal = postalCodeInput.value;
        const selectedOption = shippingOptionHiddenInput.value;

        // Validasi Akhir
        if (!selectedOriginAreaId) { alert('Pilih area asal.'); return; }
        if (!selectedDestinationAreaId) { alert('Pilih area tujuan.'); return; }
        if (!detailAddress) { alert('Isi detail alamat.'); shippingAddressDetailTextarea.focus(); return; }
        if (!selectedOption) { alert('Pilih layanan pengiriman.'); return; }

        // Gabungkan alamat lengkap
        shippingAddressCombinedInput.value = `${detailAddress}\n${areaDestinationName}\nKode Pos: ${postal}`;

        // Submit form
        document.getElementById('checkout-form').submit();
    }

    // --- Close Dropdown ---
    document.addEventListener('click', function(event) { /* ... kode tutup dropdown ... */ });

    // Panggil reset summary saat halaman load untuk memastikan total awal benar
    resetSummary();

</script>
@endif
@endpush
@endsection