@extends('layouts.app')

@section('content')
<div class="fixed inset-0 flex items-center justify-center bg-black bg-opacity-40 z-50 overflow-y-auto py-10 px-4">
  <div class="bg-white w-full max-w-5xl rounded-3xl shadow-2xl border border-gray-200 p-10 space-y-10">

    <h2 class="text-4xl font-extrabold text-blue-900 text-center mb-6 tracking-tight">📋 Tambah Laporan Petugas</h2>

    {{-- Notifikasi --}}
    @if(session('success'))
      <div class="bg-green-50 border border-green-300 text-green-800 px-6 py-4 rounded-xl shadow-sm">
        ✅ {{ session('success') }}
      </div>
    @endif
    @if(session('error'))
      <div class="bg-red-50 border border-red-300 text-red-800 px-6 py-4 rounded-xl shadow-sm">
        ❌ {{ session('error') }}
      </div>
    @endif

    <form action="{{ route('laporan.store') }}" method="POST" enctype="multipart/form-data" class="space-y-8">
      @csrf

      {{-- Data Petugas --}}
      <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">👨‍🔧 Data Petugas</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal*</label>
            <input type="text" id="tanggal" name="tanggal" required placeholder="Pilih tanggal" class="input-style bg-white cursor-pointer">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Petugas*</label>
            <input type="text" name="nama_lengkap" required class="input-style" placeholder="Nama lengkap">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Pekerjaan*</label>
            <select name="pekerjaan" required class="input-style">
              <option value="" disabled selected>Pilih Pekerjaan</option>
              @foreach ([ 'Pasang Baru', 'Tambah Daya', 'Ganti Meter', 'Migrasi', 'P2TL', 'Sampling LPB', 'Sampling Pascabayar', 'Sosialisasi' ] as $item)
                <option value="{{ $item }}">{{ $item }}</option>
              @endforeach
            </select>
          </div>
        </div>
      </div>

      {{-- Data Pelanggan --}}
      <div>
        <h3 class="text-xl font-semibold text-gray-800 mb-4 border-b pb-2">👥 Data Pelanggan</h3>
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Unit UP*</label>
            <select id="unitup" name="unitup" required class="input-style">
              <option value="">Pilih Unit</option>
              @foreach ($unitups as $unitup)
                <option value="{{ $unitup }}">{{ $unitup }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">IDPEL</label>
            <input list="idpelList" id="idpel_input" name="idpel" class="input-style" placeholder="Contoh: 1234567890 - Nama">
            <datalist id="idpelList"></datalist>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">IDPEL Baru</label>
            <input type="text" name="idpelbaru" id="idpelbaru_input" class="input-style" placeholder="Isi jika IDPEL tidak ditemukan">
          </div>

          <div class="md:col-span-2 bg-blue-50 border border-blue-200 rounded-xl p-5 text-sm space-y-1 shadow-inner">
            <p><strong>IDPEL:</strong> <span id="idpel_text" class="font-semibold text-blue-700">-</span></p>
            <p><strong>Nama:</strong> <span id="nama_text" class="font-semibold text-blue-700">-</span></p>
            <p><strong>Alamat:</strong> <span id="alamat_text" class="font-semibold text-blue-700">-</span></p>
            <p><strong>Tarif / Daya:</strong> <span id="tarif_daya_text" class="font-semibold text-blue-700">-</span></p>
          </div>

          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Nama Pelanggan</label>
            <input type="text" name="nama" class="input-style" placeholder="Nama pelanggan">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">No. HP</label>
            <input type="text" name="no_hp" class="input-style" placeholder="Nomor handphone pelanggan">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Alamat</label>
            <input type="text" name="alamat" class="input-style" placeholder="Alamat lengkap pelanggan">
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Tarif Baru</label>
            <select name="tarif" class="input-style">
              <option value="" disabled selected>Pilih Tarif</option>
              @foreach ([ 'B1','B1T','B2','B2T','B3','I1','I1T','I2','LT','P1','P1T','P3','P3T','R1','R1M','R1MT','R1T','R2','R2T','R3','R3T','S2','S2T','S3','S3K' ] as $tarif)
                <option value="{{ $tarif }}">{{ $tarif }}</option>
              @endforeach
            </select>
          </div>
          <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Daya Baru</label>
            <select name="daya" class="input-style">
              <option value="" disabled selected>Pilih Daya</option>
              @foreach ([450,900,1300,2200,3200,3500,3900,4400,5500,6600,7700,10600,11000,13200,16500,23000,28000,33000,41500,53000,66000,82500,105000,131000,147000,164000,197000,240000,345000,555000,865000,1385000,1508440,1730000,2180000,2770000,3465000] as $daya)
                <option value="{{ $daya }}">{{ number_format($daya, 0, ',', '.') }} VA</option>
              @endforeach
            </select>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Stan / Sisa Pulsa</label>
            <input type="text" name="stan" class="input-style" placeholder="Isi jika tersedia">
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Titik Koordinat*</label>
            <div class="flex gap-3">
              <input type="text" id="lokasi" name="lokasi" readonly required class="input-style bg-gray-100 flex-1" placeholder="Latitude, Longitude">
              <button type="button" onclick="getLocation()" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded-xl shadow">📍 Ambil Lokasi</button>
            </div>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Foto*</label>
            <input type="file" name="foto[]" multiple accept="image/*" capture="environment" class="input-style" required>
            <p class="text-xs text-gray-500 mt-1">Gunakan kamera atau galeri. Bisa pilih lebih dari satu.</p>
          </div>
          <div class="md:col-span-2">
            <label class="block text-sm font-medium text-gray-700 mb-1">Keterangan</label>
            <textarea name="keterangan" rows="3" class="input-style" placeholder="Keterangan tambahan (opsional)"></textarea>
          </div>
        </div>
      </div>

      <div class="flex justify-center gap-4 pt-6">
        <button type="reset" class="bg-yellow-500 hover:bg-yellow-600 text-white px-6 py-2 rounded-xl shadow">🔄 Reset</button>
        <button type="submit" class="bg-green-600 hover:bg-green-700 text-white px-6 py-2 rounded-xl shadow">💾 Simpan</button>
      </div>
    </form>
  </div>
</div>

<style>
  .input-style {
    width: 100%;
    padding: 12px 16px;
    border: 1px solid #d1d5db;
    border-radius: 0.75rem;
    background-color: #f9fafb;
    font-size: 14px;
    transition: border-color 0.2s, box-shadow 0.2s;
  }
  .input-style:focus {
    outline: none;
    border-color: #3b82f6;
    box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.25);
    background-color: #fff;
  }
</style>

<script src="https://cdn.jsdelivr.net/npm/flatpickr"></script>
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/flatpickr/dist/flatpickr.min.css">
<script>
  flatpickr("#tanggal", {
    dateFormat: "Y-m-d",
    allowInput: false,
    defaultDate: new Date()
  });

  document.getElementById('unitup').addEventListener('change', function () {
    const unitup = this.value;
    if (!unitup) return;

    fetch(/pelanggan/by-unitup/${unitup})
      .then(res => res.json())
      .then(data => {
        const datalist = document.getElementById('idpelList');
        datalist.innerHTML = '';
        data.forEach(item => {
          const option = document.createElement('option');
          option.value = ${item.idpel} - ${item.nama};
          datalist.appendChild(option);
        });
      });
  });

  document.getElementById('idpel_input').addEventListener('change', function () {
    const idpel = this.value.split(' - ')[0];
    if (!idpel) return;

    fetch(/pelanggan/detail/${idpel})
      .then(res => res.json())
      .then(data => {
        document.getElementById('idpel_text').textContent = data.idpel || '-';
        document.getElementById('nama_text').textContent = data.nama || '-';
        document.getElementById('alamat_text').textContent = data.alamat || '-';
        document.getElementById('tarif_daya_text').textContent = (data.tarif || '-') + ' / ' + (data.daya || '-');
        document.getElementById('idpelbaru_input').disabled = true;
      });
  });

  document.getElementById('idpelbaru_input').addEventListener('input', function () {
    document.getElementById('idpel_input').disabled = this.value.trim() !== '';
  });

  function getLocation() {
    if (navigator.geolocation) {
      navigator.geolocation.getCurrentPosition(function(position) {
        document.getElementById('lokasi').value = position.coords.latitude + "," + position.coords.longitude;
      }, function() {
        alert('Gagal mengambil lokasi');
      });
    } else {
      alert("Geolocation tidak didukung oleh browser Anda");
    }
  }
</script>
@endsection