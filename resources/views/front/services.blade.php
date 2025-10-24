@extends('layouts.app')

@section('title', 'Layanan Kami - Deva Laundry')

@section('content')
<div class="container mx-auto px-4 py-10">

    {{-- ✅ TOAST NOTIFICATION --}}
    @if (session('success'))
        <div id="toast"
            class="fixed top-5 right-5 bg-green-600 text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in-down z-50">
            {{ session('success') }}
        </div>
    @endif

    @if (session('error'))
        <div id="toast"
            class="fixed top-5 right-5 bg-red-600 text-white px-6 py-3 rounded-lg shadow-lg animate-fade-in-down z-50">
            {{ session('error') }}
        </div>
    @endif

    <h1 class="text-3xl font-bold text-center text-blue-700 mb-10">🧺 Layanan Kami</h1>

    {{-- ✅ Jika admin login, tampilkan tombol tambah --}}
    @if(session('is_admin'))
        <div class="text-right mb-8">
            <button id="btnTambah" 
                class="bg-blue-600 hover:bg-blue-700 text-white font-medium px-5 py-2 rounded-lg shadow transition-all duration-200">
                + Tambah Layanan
            </button>
        </div>

        {{-- ✅ FORM TAMBAH / EDIT LAYANAN --}}
        <div id="formLayanan" class="hidden bg-white shadow-xl rounded-2xl p-8 mb-10 border border-gray-100">
            <h2 class="text-xl font-semibold text-gray-700 mb-4">🧾 Form Layanan</h2>
            <form id="layananForm" action="{{ route('admin.services.store') }}" method="POST">
                @csrf
                <input type="hidden" name="id" id="service_id">

                <div class="grid grid-cols-1 md:grid-cols-2 gap-5 mb-5">
                    <div>
                        <label class="block text-sm font-semibold mb-1">Nama Layanan</label>
                        <input type="text" name="title" id="title"
                               class="w-full border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500" required>
                    </div>

                    <div>
                        <label class="block text-sm font-semibold mb-1">Kategori</label>
                        <input type="text" name="category" id="category"
                               class="w-full border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500"
                               placeholder="Contoh: Laundry, Dry Cleaning">
                    </div>
                </div>

                <div class="mb-5">
                    <label class="block text-sm font-semibold mb-1">Deskripsi</label>
                    <textarea name="description" id="description" rows="3"
                              class="w-full border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500"></textarea>
                </div>

                <div class="mb-6">
                    <label class="block text-sm font-semibold mb-1">Harga</label>
                    <input type="number" name="price" id="price"
                           class="w-full border-gray-300 rounded-lg p-2 focus:ring-blue-500 focus:border-blue-500"
                           placeholder="Contoh: 10000">
                </div>

                <div class="flex justify-end space-x-3">
                    <button type="button" id="btnBatal"
                            class="bg-gray-400 hover:bg-gray-500 text-white px-4 py-2 rounded-lg shadow transition-all duration-200">
                        Batal
                    </button>
                    <button type="submit"
                            class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-lg shadow transition-all duration-200">
                        Simpan
                    </button>
                </div>
            </form>
        </div>
    @endif

    {{-- ✅ DAFTAR LAYANAN --}}
    @if($services->count() > 0)
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($services as $service)
                <div class="bg-white shadow-md hover:shadow-lg transition-all duration-200 rounded-xl p-6 border border-gray-100 flex flex-col justify-between">
                    <div>
                        <h2 class="text-xl font-bold text-gray-800 mb-2">{{ $service->title }}</h2>
                        @if(!empty($service->category))
                            <p class="text-blue-600 text-sm mb-1"><strong>Kategori:</strong> {{ $service->category }}</p>
                        @endif
                        <p class="text-gray-600 mb-3">{{ $service->description }}</p>
                        <p class="font-bold text-blue-700 mb-3">
                            Rp {{ number_format($service->price, 0, ',', '.') }}
                        </p>
                    </div>

                    @if(session('is_admin'))
                        <div class="flex justify-between mt-4">
                            <button 
                                class="btnEdit bg-yellow-500 hover:bg-yellow-600 text-white px-3 py-1 rounded-lg"
                                data-id="{{ $service->id }}"
                                data-title="{{ $service->title }}"
                                data-category="{{ $service->category }}"
                                data-description="{{ $service->description }}"
                                data-price="{{ $service->price }}">
                                Edit
                            </button>

                            <form action="{{ route('admin.services.destroy', $service->id) }}" method="POST"
                                  onsubmit="return confirm('Yakin ingin menghapus layanan ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit"
                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1 rounded-lg">
                                    Hapus
                                </button>
                            </form>
                        </div>
                    @endif
                </div>
            @endforeach
        </div>
    @else
        <p class="text-center text-gray-500 mt-8">Belum ada layanan yang tersedia saat ini.</p>
    @endif
</div>

{{-- ✅ SCRIPT UNTUK ADMIN --}}
@if(session('is_admin'))
<script>
    const form = document.getElementById('formLayanan');
    const btnTambah = document.getElementById('btnTambah');
    const btnBatal = document.getElementById('btnBatal');
    const layananForm = document.getElementById('layananForm');

    // Tombol Tambah
    btnTambah.addEventListener('click', () => {
        form.classList.remove('hidden');
        layananForm.reset();
        layananForm.action = "{{ route('admin.services.store') }}";
        document.getElementById('service_id').value = '';
        const methodInput = layananForm.querySelector('input[name="_method"]');
        if (methodInput) methodInput.remove();
    });

    // Tombol Batal
    btnBatal.addEventListener('click', () => form.classList.add('hidden'));

    // Tombol Edit
    document.querySelectorAll('.btnEdit').forEach(btn => {
        btn.addEventListener('click', () => {
            form.classList.remove('hidden');
            layananForm.action = "{{ url('admin/services') }}/" + btn.dataset.id;
            document.getElementById('service_id').value = btn.dataset.id;
            document.getElementById('title').value = btn.dataset.title;
            document.getElementById('category').value = btn.dataset.category;
            document.getElementById('description').value = btn.dataset.description;
            document.getElementById('price').value = btn.dataset.price;

            let methodInput = layananForm.querySelector('input[name="_method"]');
            if (!methodInput) {
                methodInput = document.createElement('input');
                methodInput.type = 'hidden';
                methodInput.name = '_method';
                layananForm.appendChild(methodInput);
            }
            methodInput.value = 'PUT';
        });
    });

    // Toast otomatis hilang
    const toast = document.getElementById('toast');
    if (toast) {
        setTimeout(() => {
            toast.classList.add('opacity-0', 'translate-y-[-10px]');
            setTimeout(() => toast.remove(), 500);
        }, 3000);
    }
</script>
@endif

{{-- ✅ ANIMASI TOAST --}}
<style>
@keyframes fadeInDown {
    from { opacity: 0; transform: translateY(-10px); }
    to { opacity: 1; transform: translateY(0); }
}
.animate-fade-in-down {
    animation: fadeInDown 0.4s ease-out;
}
</style>
@endsection
