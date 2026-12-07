
@extends('layouts.app')
@section('title','Dashboard')
@section('content')
<div class="min-h-screen md:flex">
 <aside class="flex w-full flex-col border-r border-slate-100 bg-white md:fixed md:inset-y-0 md:w-72">
  <div class="flex items-center gap-3 border-b border-slate-100 px-7 py-7">
   <span class="grid h-12 w-12 place-items-center rounded-2xl bg-gradient-to-br from-blue-500 to-cyan-400 text-2xl text-white shadow-lg shadow-blue-100">≋</span>
   <span class="text-2xl font-extrabold">StayCool</span>
  </div>

  <div class="px-7 py-5">
   <p class="text-sm font-bold tracking-widest text-slate-400">ADMIN</p>
   <p class="mt-1 break-all text-sm text-slate-600">{{ auth()->user()->email }}</p>
  </div>

  <nav class="flex-1 border-t border-slate-100 px-4 py-5">
   <p class="px-3 pb-3 text-sm font-bold tracking-widest text-slate-400">MENU</p>
   <a class="nav-active mb-2 flex rounded-xl px-4 py-3 font-semibold" href="{{ route('dashboard.index') }}">▦ &nbsp; Dashboard</a>
   <a class="mb-2 flex rounded-xl px-4 py-3 font-semibold text-slate-600 hover:bg-slate-50" href="{{ route('dashboard.history') }}">◷ &nbsp; Riwayat data kipas</a>
  </nav>

  <form method="POST" action="{{ route('logout') }}" class="border-t border-slate-100 p-5">
   @csrf
   <button class="w-full rounded-xl px-4 py-3 text-left font-semibold text-slate-600 hover:bg-red-50 hover:text-red-600">⇥ &nbsp; Keluar</button>
  </form>
 </aside>

 <main class="min-w-0 flex-1 px-5 py-8 md:ml-72 md:px-9 lg:px-10">
  <div class="mb-8 flex flex-wrap items-center justify-between gap-4">
   <div>
    <p class="text-sm font-semibold text-blue-600">OVERVIEW</p>
    <h1 class="mt-1 text-3xl font-extrabold md:text-4xl">Daftar Kipas</h1>
    <p class="mt-2 text-slate-500">Kelola dan monitoring kipas IoT Anda</p>
   </div>
   <button onclick="document.getElementById('addModal').classList.remove('hidden')" class="rounded-xl bg-blue-600 px-5 py-3 font-bold text-white shadow-lg shadow-blue-100 hover:bg-blue-700">＋ Tambah Kipas</button>
  </div>

  @if(session('success'))
   <div class="mb-5 rounded-xl bg-emerald-50 px-4 py-3 text-sm font-semibold text-emerald-700">{{ session('success') }}</div>
  @endif

  <div class="grid gap-4 sm:grid-cols-3">
   <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-soft">
    <p class="text-sm text-slate-500">Total kipas</p>
    <p class="mt-2 text-3xl font-extrabold">{{ $fans->count() }}</p>
   </div>

   <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-soft">
    <p class="text-sm text-slate-500">Kipas aktif</p>
    <p class="mt-2 text-3xl font-extrabold text-blue-600">{{ $fans->where('is_on',true)->count() }}</p>
   </div>

   <div class="rounded-2xl border border-slate-100 bg-white p-5 shadow-soft">
    <p class="text-sm text-slate-500">Rata-rata suhu</p>
    <p id="averageTemperature" class="mt-2 text-3xl font-extrabold">
     {{ $fans->count() ? number_format($fans->avg('temperature'),1) : '0.0' }}°C
    </p>
   </div>
  </div>

  <div class="mt-7 overflow-hidden rounded-3xl border border-slate-100 bg-white shadow-soft">
   <div class="overflow-x-auto">
    <table class="w-full min-w-[800px] text-left">
     <thead class="bg-slate-50 text-xs font-bold uppercase tracking-wider text-slate-500">
      <tr>
       <th class="px-6 py-5">Nama kipas</th>
       <th class="px-6 py-5">Suhu</th>
       <th class="px-6 py-5">Status</th>
       <th class="px-6 py-5">Aksi</th>
      </tr>
     </thead>

     <tbody class="divide-y divide-slate-100">
      @forelse($fans as $fan)
       <tr class="hover:bg-slate-50/70">
        <td class="px-6 py-5">
         <div class="flex items-center gap-4">
          <span class="grid h-12 w-12 place-items-center rounded-2xl bg-slate-100 text-xl">≋</span>
          <div>
           <p class="font-bold">{{ $fan->name }}</p>
           <p class="mt-1 text-sm text-slate-400">{{ $fan->device_code }}</p>
          </div>
         </div>
        </td>

        <td class="px-6 py-5">
         <div class="flex items-center gap-3">
          <span
           class="font-extrabold mqtt-temperature"
           data-device-code="{{ $fan->device_code }}"
          >{{ number_format($fan->temperature,1) }}°C</span>

          <button
           title="Lihat grafik suhu"
           onclick="openChart(@js($fan->name), @js($fan->id), @js($fan->device_code))"
           class="grid h-10 w-10 place-items-center rounded-xl border border-slate-200 text-lg text-slate-500 hover:border-blue-300 hover:bg-blue-50 hover:text-blue-600"
          >◎</button>
         </div>
        </td>

        <td class="px-6 py-5">
         <span class="rounded-full px-3 py-2 text-sm font-bold {{ $fan->is_on ? 'bg-blue-50 text-blue-700':'bg-slate-100 text-slate-500' }}">
          {{ $fan->is_on ? '● ON: '.$fan->speed.'%' : '● OFF: 0%' }}
         </span>
         <p class="mt-2 text-xs text-slate-400">Ambang {{ number_format($fan->threshold,1) }}°C</p>
        </td>

        <td class="px-6 py-5">
         <div class="flex gap-2">
          <a href="{{ route('dashboard.fans.edit',$fan) }}" class="rounded-lg border border-slate-200 px-3 py-2 text-sm font-semibold hover:bg-slate-50">✎ Edit</a>

          <form method="POST" action="{{ route('dashboard.fans.destroy',$fan) }}" onsubmit="return confirm('Yakin ingin menghapus kipas ini?')">
           @csrf
           @method('DELETE')
           <button class="rounded-lg border border-red-200 px-3 py-2 text-sm font-semibold text-red-600 hover:bg-red-50">♧ Hapus</button>
          </form>
         </div>
        </td>
       </tr>
      @empty
       <tr>
        <td colspan="4" class="px-6 py-16 text-center">
         <div class="text-4xl">≋</div>
         <p class="mt-3 font-bold">Belum ada kipas</p>
         <p class="mt-1 text-sm text-slate-500">Klik “Tambah Kipas” untuk menambahkan perangkat pertama.</p>
        </td>
       </tr>
      @endforelse
     </tbody>
    </table>
   </div>
  </div>
 </main>
</div>

<!-- Modal tambah kipas -->
<div id="addModal" class="fixed inset-0 z-40 hidden items-center justify-center bg-slate-950/40 p-4">
 <div class="w-full max-w-lg rounded-3xl bg-white p-7 shadow-2xl">
  <div class="flex items-center justify-between">
   <h2 class="text-2xl font-extrabold">Tambah kipas</h2>
   <button onclick="document.getElementById('addModal').classList.add('hidden')" class="text-2xl text-slate-400">×</button>
  </div>

  <form method="POST" action="{{ route('dashboard.fans.store') }}" class="mt-5 space-y-4">
   @csrf
   <div>
    <label class="mb-1 block text-sm font-semibold">Nama kipas</label>
    <input name="name" class="field" placeholder="Kipas 1" required>
   </div>
   <div>
    <label class="mb-1 block text-sm font-semibold">Kode perangkat</label>
    <input name="device_code" class="field" placeholder="FAN-001" required>
   </div>
   <div>
    <label class="mb-1 block text-sm font-semibold">Ambang suhu (°C)</label>
    <input type="number" step="0.1" min="10" max="80" name="threshold" value="28" class="field" required>
   </div>
   <button class="w-full rounded-xl bg-blue-600 py-3 font-bold text-white">Simpan kipas</button>
  </form>
 </div>
</div>

<!-- Modal grafik suhu -->
<div id="chartModal" class="fixed inset-0 z-50 hidden items-center justify-center bg-slate-950/50 p-4">
 <div class="w-full max-w-3xl rounded-3xl bg-white p-6 shadow-2xl md:p-8">
  <div class="flex items-start justify-between">
   <div>
    <p class="text-sm font-bold text-blue-600">MONITORING SUHU</p>
    <h2 id="chartTitle" class="mt-1 text-2xl font-extrabold">Grafik suhu</h2>
    <p class="mt-1 text-sm text-slate-500">Grafik riwayat dan pembaruan suhu langsung dari MQTT.</p>
   </div>
   <button onclick="closeChart()" class="rounded-xl px-3 py-1 text-2xl text-slate-400 hover:bg-slate-100">×</button>
  </div>

  <div class="mt-6">
   <canvas id="temperatureChart" height="115"></canvas>
  </div>
  <p id="chartEmpty" class="mt-3 hidden text-sm text-amber-700">Belum ada riwayat untuk kipas ini. Grafik akan menampilkan data baru saat diterima.</p>
 </div>
</div>
@endsection

@push('scripts')
<script>
let fanChart = null;
let activeFanDeviceCode = null;

// Membuka grafik riwayat suhu
async function openChart(name, id, deviceCode) {
 activeFanDeviceCode = deviceCode;

 document.getElementById('chartTitle').textContent = 'Grafik suhu · ' + name;

 const modal = document.getElementById('chartModal');
 modal.classList.remove('hidden');
 modal.classList.add('flex');

 try {
  const response = await fetch(`{{ url('/api/fans') }}/${id}/history`, {
   headers: {'Accept': 'application/json'}
  });

  let rows = response.ok ? await response.json() : [];

  const labels = rows.map(r => r.recorded_at);
  const values = rows.map(r => Number(r.temperature));

  document.getElementById('chartEmpty').classList.toggle('hidden', values.length > 0);

  if (fanChart) fanChart.destroy();

  fanChart = new Chart(document.getElementById('temperatureChart'), {
   type: 'line',
   data: {
    labels: labels,
    datasets: [{
     label: 'Suhu (°C)',
     data: values,
     borderColor: '#2563eb',
     backgroundColor: 'rgba(37,99,235,.12)',
     fill: true,
     tension: .35,
     pointRadius: 3
    }]
   },
   options: {
    responsive: true,
    animation: false,
    plugins: {
     legend: {display: true}
    },
    scales: {
     y: {title: {display: true, text: 'Suhu °C'}},
     x: {title: {display: true, text: 'Waktu'}}
    }
   }
  });

 } catch (e) {
  console.error('Gagal memuat grafik:', e);
  document.getElementById('chartEmpty').classList.remove('hidden');

  if (fanChart) fanChart.destroy();

  fanChart = new Chart(document.getElementById('temperatureChart'), {
   type: 'line',
   data: {
    labels: [],
    datasets: [{label: 'Suhu (°C)', data: []}]
   }
  });
 }
}

// Menutup grafik
function closeChart() {
 document.getElementById('chartModal').classList.add('hidden');
 document.getElementById('chartModal').classList.remove('flex');
 activeFanDeviceCode = null;
}

// Klik area luar grafik untuk menutup modal
document.getElementById('chartModal').addEventListener('click', function(e) {
 if (e.target.id === 'chartModal') closeChart();
});

// Menghitung rata-rata suhu seluruh kipas
function updateAverageTemperature() {
 const elements = document.querySelectorAll('.mqtt-temperature');

 if (elements.length === 0) return;

 let total = 0;
 let count = 0;

 elements.forEach(function(element) {
  const value = parseFloat(element.textContent.replace('°C', '').trim());

  if (Number.isFinite(value)) {
   total += value;
   count++;
  }
 });

 if (count > 0) {
  const average = total / count;
  document.getElementById('averageTemperature').textContent = average.toFixed(1) + '°C';
 }
}

// Menerima data suhu terbaru dari MQTT
window.addEventListener('mqtt-temperature', function(event) {
 const data = event.detail;

 if (!data || !data.device_code || data.temperature === undefined) {
  console.warn('Format data MQTT tidak sesuai:', data);
  return;
 }

 const deviceCode = data.device_code;
 const temperature = Number(data.temperature);

 if (!Number.isFinite(temperature)) {
  console.warn('Nilai suhu MQTT tidak valid:', data.temperature);
  return;
 }

 // Memperbarui suhu pada tabel kipas
 const elements = document.querySelectorAll('.mqtt-temperature');

 elements.forEach(function(element) {
  if (element.dataset.deviceCode === deviceCode) {
   element.textContent = temperature.toFixed(1) + '°C';
  }
 });

 // Memperbarui kartu rata-rata suhu
 updateAverageTemperature();

 // Memperbarui grafik jika grafik kipas yang sama sedang dibuka
 if (fanChart && activeFanDeviceCode === deviceCode) {
  const currentTime = new Date().toLocaleTimeString('id-ID');

  fanChart.data.labels.push(currentTime);
  fanChart.data.datasets[0].data.push(temperature);

  // Batasi jumlah titik grafik agar tidak terlalu panjang
  if (fanChart.data.labels.length > 30) {
   fanChart.data.labels.shift();
   fanChart.data.datasets[0].data.shift();
  }

  fanChart.update();
 }

 console.log('Dashboard diperbarui:', deviceCode, temperature);
});
</script>
@endpush
