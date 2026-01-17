@extends('layouts.app')

@section('title', 'Pengajuan Donasi - Kasih Kita')

@section('content')
<nav style="background-color: #f8f9fa; padding: 15px 30px; display: flex; justify-content: space-between; align-items: center;">
    <h3 style="margin: 0; color: #0b1f47;">Halo, {{ Auth::user()->name }}</h3>
    <div style="display: flex; align-items: center; gap: 15px; flex-wrap: wrap;">
        @auth
            <a href="{{ route('dashboard') }}" class="btn btn-sm btn-outline-info">Dashboard</a>
            <a href="{{ route('pengajuan') }}" class="btn btn-sm btn-outline-info">Pengajuan</a>
            <a href="{{ route('riwayat') }}" class="btn btn-sm btn-outline-info">Riwayat</a>
            <a href="{{ route('user.pemasukan') }}" class="btn btn-sm btn-outline-info">Pemasukan</a>
        @endauth
    </div>
</nav>

@if (session('success'))
    <div class="mb-6 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
        {{ session('success') }}
    </div>
@endif

<div class="max-w-2xl mx-auto bg-white p-8 rounded-lg shadow-md">
    <form id="multiStepForm" action="{{ route('donasi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Langkah 1: Data Pengaju --}}
        <div class="step" id="step1">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Langkah 1: Data Pengaju</h2>
            <div class="mb-1 text-sm text-red-600 hidden" id="error1">Harap isi semua kolom sebelum lanjut.</div>
            <div class="mb-4">
                <label for="penerima" class="block text-sm font-semibold text-gray-700 mb-1">Nama Pengaju</label>
                <input type="text" name="penerima" id="penerima" class="required-field w-full border border-gray-300 px-4 py-2 rounded">
            </div>
            <div class="mb-4">
                <label for="kontak" class="block text-sm font-semibold text-gray-700 mb-1">Kontak (Nomor HP)</label>
                <input type="text" name="kontak" id="kontak" class="required-field w-full border border-gray-300 px-4 py-2 rounded" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
            </div>
            <div class="mb-4">
                <label for="bank" class="block text-sm font-semibold text-gray-700 mb-1">Bank</label>
                <input type="text" name="bank" id="bank" class="required-field w-full border border-gray-300 px-4 py-2 rounded">
            </div>
            <div class="mb-4">
                <label for="rekening" class="block text-sm font-semibold text-gray-700 mb-1">Nomor Rekening</label>
                <input type="text" name="rekening" id="rekening" class="required-field w-full border border-gray-300 px-4 py-2 rounded" oninput="this.value=this.value.replace(/[^0-9]/g,'')">
            </div>
            <div class="flex justify-between mt-6">
                <span></span>
                <button type="button" onclick="nextStep(2)" class="btn-next bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Selanjutnya</button>
            </div>
        </div>

        {{-- Langkah 2: Info Donasi --}}
        <div class="step hidden" id="step2">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Langkah 2: Info Donasi</h2>
            <div class="mb-1 text-sm text-red-600 hidden" id="error2">Harap isi semua kolom sebelum lanjut.</div>
            <div class="mb-4">
                <label for="judul" class="block text-sm font-semibold text-gray-700 mb-1">Judul Donasi</label>
                <input type="text" name="judul" id="judul" class="required-field w-full border border-gray-300 px-4 py-2 rounded">
            </div>
            <div class="mb-4">
                <label for="target" class="block text-sm font-semibold text-gray-700 mb-1">Target Donasi</label>
                <input type="number" name="target" id="target" class="required-field w-full border border-gray-300 px-4 py-2 rounded" min="100000">
            </div>
            <div class="mb-4">
                <label for="kategori" class="block text-sm font-semibold text-gray-700 mb-1">Kategori</label>
                <select name="kategori" id="kategori" class="required-field w-full border border-gray-300 px-4 py-2 rounded">
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Bencana Alam">Bencana Alam</option>
                    <option value="Pendidikan">Pendidikan</option>
                    <option value="Kesehatan">Kesehatan</option>
                    <option value="Sosial">Sosial</option>
                    <option value="Keagamaan">Keagamaan</option>
                </select>
            </div>
            <div class="mb-4">
                <label for="keterangan" class="block text-sm font-semibold text-gray-700 mb-1">Keterangan Tambahan</label>
                <textarea name="keterangan" id="keterangan" rows="3" class="w-full border border-gray-300 px-4 py-2 rounded"></textarea>
            </div>
            <div class="mb-4">
                <label for="foto" class="block text-sm font-semibold text-gray-700 mb-1">Unggah Foto Donasi</label>
                <input type="file" name="foto" id="foto" accept="image/*" class="required-field w-full border border-gray-300 px-4 py-2 rounded bg-white">
                <p class="text-xs text-gray-500 mt-1">Format JPG, JPEG, atau PNG. Max 2MB.</p>
                <img id="previewFoto" class="w-40 mt-2 rounded hidden" />
            </div>
            <div class="flex justify-between mt-6">
                <button type="button" onclick="nextStep(1)" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</button>
                <button type="button" onclick="nextStep(3)" class="btn-next bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Selanjutnya</button>
            </div>
        </div>

        {{-- Langkah 3: Alasan Pengajuan --}}
        <div class="step hidden" id="step3">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Langkah 3: Alasan Pengajuan</h2>
            <div class="mb-1 text-sm text-red-600 hidden" id="error3">Harap isi semua kolom dan centang persetujuan sebelum lanjut.</div>
            <div class="mb-4">
                <label for="alasan" class="block text-sm font-semibold text-gray-700 mb-1">Alasan Pengajuan</label>
                <textarea name="alasan" id="alasan" class="required-field w-full border border-gray-300 px-4 py-2 rounded"></textarea>
            </div>
            <div class="mb-4">
                <label class="inline-flex items-start">
                    <input type="checkbox" id="setuju" class="mr-2 mt-1">
                    <span class="text-sm text-gray-700">Saya menyetujui bahwa data yang saya isikan adalah benar dan dapat dipertanggungjawabkan.</span>
                </label>
            </div>
            <div class="flex justify-between mt-6">
                <button type="button" onclick="nextStep(2)" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</button>
                <button type="button" onclick="nextStep(4)" class="btn-next bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700">Selanjutnya</button>
            </div>
        </div>

        {{-- Langkah 4: Ringkasan --}}
        <div class="step hidden" id="step4">
            <h2 class="text-xl font-bold text-gray-800 mb-4">Langkah 4: Ringkasan</h2>
            <ul class="text-sm text-gray-700 space-y-1">
                <li><strong>Pengaju:</strong> <span id="review_penerima"></span></li>
                <li><strong>Kontak:</strong> <span id="review_kontak"></span></li>
                <li><strong>Rekening:</strong> <span id="review_rekening"></span></li>
                <li><strong>Judul Donasi:</strong> <span id="review_judul"></span></li>
                <li><strong>Target:</strong> Rp<span id="review_target"></span></li>
                <li><strong>Kategori:</strong> <span id="review_kategori"></span></li>
                <li><strong>Foto:</strong><br><img id="previewFotoRingkasan" class="w-40 mt-2 rounded" /></li>
            </ul>
            <div class="flex justify-between mt-6">
                <button type="button" onclick="nextStep(3)" class="bg-gray-400 text-white px-4 py-2 rounded hover:bg-gray-500">Kembali</button>
                <button type="submit" onclick="return konfirmasiSubmit()" class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700">Selesai</button>
            </div>
        </div>
    </form>
</div>

<script>
function nextStep(step) {
    const currentStep = document.getElementById('step' + (step - 1));
    const inputs = currentStep.querySelectorAll('.required-field');
    const errorDiv = document.getElementById('error' + (step - 1));
    let valid = true;

    if (errorDiv) errorDiv.classList.add('hidden');

    for (let input of inputs) {
        if (!input.value) {
            valid = false;
            break;
        }
    }

    if (!valid || (step === 4 && !document.getElementById('setuju').checked)) {
        if (errorDiv) errorDiv.classList.remove('hidden');
        return;
    }

    document.querySelectorAll('.step').forEach((el) => el.classList.add('hidden'));
    document.getElementById('step' + step).classList.remove('hidden');

    if (step === 4) fillReview();
}

function fillReview() {
    document.getElementById('review_penerima').innerText = document.getElementById('penerima').value;
    document.getElementById('review_kontak').innerText = document.getElementById('kontak').value;
    document.getElementById('review_rekening').innerText = document.getElementById('rekening').value;
    document.getElementById('review_judul').innerText = document.getElementById('judul').value;
    document.getElementById('review_target').innerText = document.getElementById('target').value;
    document.getElementById('review_kategori').innerText = document.getElementById('kategori').value;
    const file = document.getElementById('foto').files[0];
    if (file) {
        document.getElementById('previewFotoRingkasan').src = URL.createObjectURL(file);
    }
}

function konfirmasiSubmit() {
    return confirm("Apakah data Anda sudah benar? Klik OK untuk mengajukan.");
}

document.getElementById('foto').addEventListener('change', function (e) {
    const preview = document.getElementById('previewFoto');
    const file = e.target.files[0];
    if (file) {
        preview.src = URL.createObjectURL(file);
        preview.classList.remove('hidden');
    }
});
</script>

<style>
.hidden { display: none; }
</style>
@endsection