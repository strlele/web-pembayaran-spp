{{-- resources/views/components/payment-form.blade.php --}}
@props([
  'action' => '#',
  'sppOptions' => collect([]),
  'siswaOptions' => collect([]),
  'idPrefix' => 'pf',
  'paidMonthsRoute' => '#',
  'siswaSearchRoute' => '#',
  'previewDiskonRoute' => '#',
  'redirectAfterSubmit' => null,
])

<form id="{{$idPrefix}}_form" method="POST" action="{{ $action }}" class="space-y-4">
  @csrf
  <input type="hidden" name="id_spp" id="{{$idPrefix}}_id_spp_hidden" value="{{ old('id_spp') }}" />
  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div class="relative">
      <label class="block text-sm font-medium text-gray-700">Pilih Siswa</label>
      <input type="text" id="{{$idPrefix}}_siswa_search" autocomplete="off" placeholder="Ketik Nama/ NISN" value="{{ old('nisn') }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" />
      <input type="hidden" name="nisn" id="{{$idPrefix}}_nisn" value="{{ old('nisn') }}" />
      <div id="{{$idPrefix}}_siswa_suggest" class="absolute z-20 mt-1 w-full rounded-md border border-gray-200 bg-white shadow hidden"></div>
      @error('nisn')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Tanggal Bayar</label>
      <input type="date" name="tgl_bayar" value="{{ old('tgl_bayar', now()->toDateString()) }}" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" />
      @error('tgl_bayar')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium text-gray-700">Kategori</label>
      <input type="text" id="{{$idPrefix}}_status_sosial" value="-" class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" />
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Peringkat</label>
      <input type="text" id="{{$idPrefix}}_peringkat" value="-" class="mt-1 block w-full rounded-md border-gray-300 bg-gray-50 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" />
    </div>
  </div>

  <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
    <div>
      <label class="block text-sm font-medium text-gray-700">SPP</label>
      <select id="{{$idPrefix}}_id_spp" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600">
        <option value="" disabled {{ old('id_spp') ? '' : 'selected' }}>Pilih SPP</option>
        @foreach($sppOptions as $spp)
          <option value="{{ $spp->id_spp }}" data-nominal="{{ $spp->nominal }}" {{ old('id_spp')==$spp->id_spp?'selected':'' }}>Tahun {{ $spp->tahun }} - Rp {{ number_format($spp->nominal,0,',','.') }}</option>
        @endforeach
      </select>
      @error('id_spp')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
      <label class="block text-sm font-medium text-gray-700">Tahun Dibayar</label>
      <input type="text" name="tahun_dibayar" value="{{ old('tahun_dibayar', now()->year) }}" placeholder="cth: 2026" class="mt-1 block w-full rounded-md border-gray-300 shadow-sm focus:border-emerald-600 focus:ring-emerald-600" />
      @error('tahun_dibayar')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="rounded-md border border-emerald-100 bg-emerald-50/70 px-4 py-3 text-sm text-emerald-900">
    Diskon ditentukan otomatis berdasarkan data siswa dan bulan pembayaran.
  </div>

  <div class="grid grid-cols-1 gap-4">
    <div>
      <label class="block text-sm font-medium text-gray-700">Pilih Bulan Dibayar</label>
      <div class="mt-2 grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-2">
        @php($bulanList = ['Januari','Februari','Maret','April','Mei','Juni','Juli','Agustus','September','Oktober','November','Desember'])
        @foreach($bulanList as $b)
          <label class="flex items-center gap-2 rounded-md border border-emerald-100 bg-white/80 px-3 py-2 text-sm shadow-sm transition hover:bg-emerald-50 focus-within:ring-2 focus-within:ring-emerald-500/20">
            <input type="checkbox" name="bulan_dibayar[]" value="{{ $b }}" class="rounded border-emerald-200 text-emerald-700 focus:ring-emerald-500/50" {{ in_array($b, (array)old('bulan_dibayar', [])) ? 'checked' : '' }}>
            <span class="text-gray-800">{{ $b }}</span>
            <span class="ml-auto hidden rounded-full bg-green-100 px-2 py-0.5 text-xs font-medium text-green-700" data-paid-badge>Lunas</span>
          </label>
        @endforeach
      </div>
      @error('bulan_dibayar')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror
    </div>
  </div>

  <div class="mt-2 rounded-md border border-emerald-100 bg-emerald-50 px-3 py-2">
    <div class="flex items-center justify-between">
      <div class="text-sm text-emerald-700"><span id="{{$idPrefix}}_month_count">0</span> bulan terpilih</div>
      <div class="text-base font-semibold text-emerald-900">Rp <span id="{{$idPrefix}}_total_display">0</span></div>
    </div>
    <div class="mt-2 grid grid-cols-1 gap-2 sm:grid-cols-2 text-xs">
      <div class="flex items-center justify-between rounded-md border border-emerald-100 bg-white px-3 py-2">
        <div class="text-emerald-700">Potongan Prestasi</div>
        <div class="font-semibold text-emerald-900">Rp <span id="{{$idPrefix}}_diskon_prestasi_display">0</span></div>
      </div>
      <div class="flex items-center justify-between rounded-md border border-emerald-100 bg-white px-3 py-2">
        <div class="text-emerald-700">Potongan Kategori</div>
        <div class="font-semibold text-emerald-900">Rp <span id="{{$idPrefix}}_diskon_sosial_display">0</span></div>
      </div>
      <div class="flex items-center justify-between rounded-md border border-emerald-100 bg-white px-3 py-2 sm:col-span-2">
        <div class="text-emerald-700">Total Diskon</div>
        <div class="font-semibold text-emerald-900">Rp <span id="{{$idPrefix}}_diskon_total_display">0</span></div>
      </div>
    </div>
  </div>
  <input type="hidden" name="jumlah_bayar" id="{{$idPrefix}}_jumlah_bayar" value="{{ old('jumlah_bayar') }}" />
  @error('jumlah_bayar')<p class="text-sm text-red-600 mt-1">{{ $message }}</p>@enderror

  <div class="flex items-center justify-end gap-2 pt-2">
    <button type="button" id="{{$idPrefix}}_btnOpenConfirm" class="inline-flex items-center justify-center rounded-md bg-gradient-to-r from-emerald-500 via-emerald-600 to-emerald-700 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:from-emerald-600 hover:via-emerald-700 hover:to-emerald-800">
      Simpan Transaksi
    </button>
  </div>
</form>

<!-- Modal Konfirmasi -->
<div id="{{$idPrefix}}_confirmModal" class="pointer-events-none fixed inset-0 z-50 hidden">
  <div class="absolute inset-0 bg-black/40 backdrop-blur-sm opacity-0 transition-opacity duration-200 ease-out" data-overlay></div>
  <div class="relative z-10 mx-auto flex min-h-full items-center justify-center p-4">
    <div class="w-full max-w-lg origin-top scale-95 opacity-0 transform-gpu transition-all duration-200 ease-out">
      <div class="overflow-hidden rounded-xl bg-white shadow-2xl ring-1 ring-black/5">
        <div class="flex items-center gap-3 border-b border-gray-100 px-5 py-4">
          <div class="flex h-9 w-9 items-center justify-center rounded-full bg-emerald-50 text-emerald-700">
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor" class="h-5 w-5"><path fill-rule="evenodd" d="M12 2.25c-5.385 0-9.75 4.365-9.75 9.75s4.365 9.75 9.75 9.75 9.75-4.365 9.75-9.75S17.385 2.25 12 2.25ZM10.5 9a1.5 1.5 0 1 0 3 0 1.5 1.5 0 0 0-3 0Zm.75 2.25a.75.75 0 0 0 0 1.5h.75v3.75a.75.75 0 0 0 1.5 0V12a.75.75 0 0 0-.75-.75h-1.5Z" clip-rule="evenodd"/></svg>
          </div>
          <div class="flex-1">
            <h3 class="text-base font-semibold text-gray-900">Konfirmasi Transaksi</h3>
            <p class="text-xs text-gray-500">Periksa kembali detail sebelum menyimpan.</p>
          </div>
          <button type="button" class="text-gray-400 hover:text-gray-600" data-close aria-label="Tutup">✕</button>
        </div>
        <div class="px-5 py-4">
          <dl class="grid grid-cols-1 gap-3 sm:grid-cols-2 text-sm">
            <div class="flex flex-col rounded-lg border border-gray-100 bg-gray-50 p-3">
              <dt class="text-gray-500">NISN</dt>
              <dd id="{{$idPrefix}}_cf_nisn" class="font-medium text-gray-900">-</dd>
            </div>
            <div class="flex flex-col rounded-lg border border-gray-100 bg-gray-50 p-3">
              <dt class="text-gray-500">Tanggal</dt>
              <dd id="{{$idPrefix}}_cf_tanggal" class="font-medium text-gray-900">-</dd>
            </div>
            <div class="flex flex-col rounded-lg border border-gray-100 bg-gray-50 p-3">
              <dt class="text-gray-500">Bulan/Tahun</dt>
              <dd id="{{$idPrefix}}_cf_bulan_tahun" class="font-medium text-gray-900">-</dd>
            </div>
            <div class="flex flex-col rounded-lg border border-gray-100 bg-gray-50 p-3">
              <dt class="text-gray-500">SPP</dt>
              <dd id="{{$idPrefix}}_cf_spp" class="font-medium text-gray-900">-</dd>
            </div>
            <div class="sm:col-span-2 flex items-center justify-between rounded-lg border border-emerald-100 bg-emerald-50 p-3">
              <dt class="text-emerald-700">Jumlah</dt>
              <dd id="{{$idPrefix}}_cf_jumlah" class="text-base font-semibold text-emerald-900">-</dd>
            </div>
            <div class="sm:col-span-2 flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-3">
              <dt class="text-gray-600">Diskon Prestasi</dt>
              <dd id="{{$idPrefix}}_cf_diskon_prestasi" class="text-sm font-semibold text-gray-900">-</dd>
            </div>
            <div class="sm:col-span-2 flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-3">
              <dt class="text-gray-600">Diskon Kategori</dt>
              <dd id="{{$idPrefix}}_cf_diskon_sosial" class="text-sm font-semibold text-gray-900">-</dd>
            </div>
            <div class="sm:col-span-2 flex items-center justify-between rounded-lg border border-gray-100 bg-gray-50 p-3">
              <dt class="text-gray-600">Total Diskon</dt>
              <dd id="{{$idPrefix}}_cf_diskon_total" class="text-sm font-semibold text-gray-900">-</dd>
            </div>
          </dl>
        </div>
        <div class="flex items-center justify-end gap-2 border-t border-gray-100 px-5 py-4">
          <button type="button" class="rounded-lg px-4 py-2 text-gray-700 ring-1 ring-inset ring-gray-300 hover:bg-gray-50" data-close>Batal</button>
          <button type="button" id="{{$idPrefix}}_btnConfirmSubmit" class="rounded-lg bg-emerald-600 px-4 py-2 font-medium text-white hover:bg-emerald-700">Simpan</button>
        </div>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
(function(){
  const prefix = @json($idPrefix);
  const redirectAfterSubmit = @json($redirectAfterSubmit);
  const form = document.getElementById(prefix + '_form');
  const hidden = document.getElementById(prefix + '_jumlah_bayar');
  const idSppHidden = document.getElementById(prefix + '_id_spp_hidden');
  function fmt(n){ return new Intl.NumberFormat('id-ID').format(Number(n||0)); }

  const openBtn = document.getElementById(prefix + '_btnOpenConfirm');
  const modal = document.getElementById(prefix + '_confirmModal');
  const overlay = modal?.querySelector('[data-overlay]');
  const panel = modal?.querySelector('.origin-top');
  const confirmBtn = document.getElementById(prefix + '_btnConfirmSubmit');
  const sppSelect = document.getElementById(prefix + '_id_spp');
  const yearInput = form?.querySelector('input[name="tahun_dibayar"]');
  const nisnHidden = document.getElementById(prefix + '_nisn');
  const siswaInput = document.getElementById(prefix + '_siswa_search');
  const suggestBox = document.getElementById(prefix + '_siswa_suggest');

  const previewDiskonRoute = @json($previewDiskonRoute);
  const diskonPrestasiEl = document.getElementById(prefix + '_diskon_prestasi_display');
  const diskonSosialEl = document.getElementById(prefix + '_diskon_sosial_display');
  const diskonTotalEl = document.getElementById(prefix + '_diskon_total_display');
  const statusSosialInput = document.getElementById(prefix + '_status_sosial');
  const peringkatInput = document.getElementById(prefix + '_peringkat');

  function lockSiswaMeta(){
    statusSosialInput?.setAttribute('disabled', 'disabled');
    peringkatInput?.setAttribute('disabled', 'disabled');
  }

  function unlockSiswaMeta(){
    statusSosialInput?.removeAttribute('disabled');
    peringkatInput?.removeAttribute('disabled');
  }

  function resetSiswaMeta(){
    if (statusSosialInput) statusSosialInput.value = '-';
    if (peringkatInput) peringkatInput.value = '-';
  }

  function syncSppHidden(){
    if (!idSppHidden) return;
    idSppHidden.value = String(sppSelect?.value || '');
  }

  function lockSpp(){
    if (!sppSelect) return;
    sppSelect.setAttribute('disabled', 'disabled');
  }

  function unlockSpp(){
    if (!sppSelect) return;
    sppSelect.removeAttribute('disabled');
  }

  let recalcToken = 0;
  async function recalc(){
    const token = ++recalcToken;
    const checked = Array.from(form?.querySelectorAll('input[name="bulan_dibayar[]"]:checked:not(:disabled)') || []);
    const count = checked.length;
    document.getElementById(prefix + '_month_count').textContent = String(count);
    syncSppHidden();

    if (!count) {
      document.getElementById(prefix + '_total_display').textContent = fmt(0);
      if (diskonPrestasiEl) diskonPrestasiEl.textContent = fmt(0);
      if (diskonSosialEl) diskonSosialEl.textContent = fmt(0);
      if (diskonTotalEl) diskonTotalEl.textContent = fmt(0);
      hidden.value = '0';
      return;
    }

    const nisn = nisnHidden?.value || '';
    const tahun = yearInput?.value || '';
    const id_spp = sppSelect?.value || '';
    if (!nisn || !tahun || !id_spp || !previewDiskonRoute || previewDiskonRoute === '#') {
      return;
    }

    try {
      const results = await Promise.all(checked.map(async (cb) => {
        const qs = new URLSearchParams({ nisn, bulan: cb.value, tahun, id_spp }).toString();
        const res = await fetch(previewDiskonRoute + '?' + qs);
        if (!res.ok) return null;
        return await res.json();
      }));

      if (token !== recalcToken) return;

      let totalBayar = 0;
      let totalPrestasi = 0;
      let totalSosial = 0;
      let totalDiskon = 0;
      for (const r of results) {
        if (!r) continue;
        totalBayar += Number(r.jumlah_bayar || 0);
        totalPrestasi += Number(r.diskon_prestasi_nominal || 0);
        totalSosial += Number(r.diskon_sosial_nominal || 0);
        totalDiskon += Number(r.diskon_total_nominal || 0);
      }
      document.getElementById(prefix + '_total_display').textContent = fmt(totalBayar);
      if (diskonPrestasiEl) diskonPrestasiEl.textContent = fmt(totalPrestasi);
      if (diskonSosialEl) diskonSosialEl.textContent = fmt(totalSosial);
      if (diskonTotalEl) diskonTotalEl.textContent = fmt(totalDiskon);
      hidden.value = String(totalBayar);
    } catch (e) {
      console.error(e);
    }
  }

  document.addEventListener('change', (e)=>{
    if (e.target && (e.target.matches('input[name="bulan_dibayar[]"]') || e.target === sppSelect)){
      recalc();
    }
  });

  async function fetchPaidMonths(){
    const nisn = nisnHidden?.value || '';
    const tahun = yearInput?.value || '';
    const id_spp = sppSelect?.value || '';
    if (!nisn || !tahun || !id_spp) return;
    try {
      const qs = new URLSearchParams({ nisn, tahun, id_spp }).toString();
      const res = await fetch(@json($paidMonthsRoute) + '?' + qs);
      if (!res.ok) return;
      const data = await res.json();
      const months = new Set(data.months || []);
      form.querySelectorAll('input[name="bulan_dibayar[]"]').forEach(cb => {
        const label = cb.parentElement;
        const badge = label?.querySelector('[data-paid-badge]');
        if (months.has(cb.value)) {
          cb.checked = true;
          cb.disabled = true;
          label.classList.add('opacity-60');
          if (badge) badge.classList.remove('hidden');
        } else {
          cb.checked = false;
          cb.disabled = false;
          label.classList.remove('opacity-60');
          if (badge) badge.classList.add('hidden');
        }
      });
      recalc();
    } catch (e) { console.error(e); }
  }

  function setVisible(v){
    if (!modal || !overlay || !panel) return;
    if (v) {
      modal.classList.remove('hidden');
      requestAnimationFrame(()=>{
        modal.classList.remove('pointer-events-none');
        overlay.classList.remove('opacity-0');
        panel.classList.remove('opacity-0','scale-95');
      });
    } else {
      overlay.classList.add('opacity-0');
      panel.classList.add('opacity-0','scale-95');
      modal.classList.add('pointer-events-none');
      setTimeout(()=> modal.classList.add('hidden'), 200);
    }
  }

  function openWithSummary(){
    const fd = new FormData(form);
    const nisn = fd.get('nisn') || '-';
    const tgl = fd.get('tgl_bayar') || '-';
    const thn = fd.get('tahun_dibayar') || '-';
    const sppText = sppSelect?.options[sppSelect.selectedIndex]?.text || '-';
    const jml = fd.get('jumlah_bayar') || '0';
    const months = Array.from(form.querySelectorAll('input[name="bulan_dibayar[]"]:checked:not(:disabled)')).map(i=>i.value).join(', ') || '-';
    document.getElementById(prefix + '_cf_nisn').textContent = String(nisn);
    document.getElementById(prefix + '_cf_tanggal').textContent = String(tgl);
    document.getElementById(prefix + '_cf_bulan_tahun').textContent = `${months} ${thn}`.trim();
    document.getElementById(prefix + '_cf_spp').textContent = sppText;
    document.getElementById(prefix + '_cf_jumlah').textContent = 'Rp ' + fmt(jml);
    document.getElementById(prefix + '_cf_diskon_prestasi').textContent = 'Rp ' + String(diskonPrestasiEl?.textContent || '0');
    document.getElementById(prefix + '_cf_diskon_sosial').textContent = 'Rp ' + String(diskonSosialEl?.textContent || '0');
    document.getElementById(prefix + '_cf_diskon_total').textContent = 'Rp ' + String(diskonTotalEl?.textContent || '0');
    setVisible(true);
  }

  recalc();
  fetchPaidMonths();
  if ((nisnHidden?.value || '') !== '' && (sppSelect?.value || '') !== '') {
    syncSppHidden();
    lockSpp();
    lockSiswaMeta();
  }
  sppSelect?.addEventListener('change', fetchPaidMonths);
  yearInput?.addEventListener('change', fetchPaidMonths);
  openBtn?.addEventListener('click', openWithSummary);
  async function downloadThenRedirect(){
    if (!form) return;
    confirmBtn?.setAttribute('disabled', 'disabled');
    try{
      const fd = new FormData(form);
      const res = await fetch(form.action, {
        method: 'POST',
        body: fd,
      });

      const ct = (res.headers.get('content-type') || '').toLowerCase();
      const cd = res.headers.get('content-disposition') || '';
      const isPdf = ct.includes('application/pdf') || cd.toLowerCase().includes('application/pdf') || cd.toLowerCase().includes('attachment');

      if (!res.ok || !isPdf) {
        if (res.redirected && res.url) {
          window.location.href = res.url;
          return;
        }
        const text = await res.text();
        if (text && text.trim().toLowerCase().startsWith('<!doctype')) {
          document.open();
          document.write(text);
          document.close();
          return;
        }
        throw new Error('Gagal mengunduh kwitansi');
      }

      const blob = await res.blob();
      let filename = 'kwitansi.pdf';
      const m = /filename\*=UTF-8''([^;]+)|filename="?([^";]+)"?/i.exec(cd);
      if (m) {
        filename = decodeURIComponent(m[1] || m[2] || filename);
      }

      const url = window.URL.createObjectURL(blob);
      const a = document.createElement('a');
      a.href = url;
      a.download = filename;
      document.body.appendChild(a);
      a.click();
      a.remove();
      window.URL.revokeObjectURL(url);

      setVisible(false);
      if (redirectAfterSubmit) {
        setTimeout(()=> { window.location.href = redirectAfterSubmit; }, 350);
      }
    }catch(e){
      console.error(e);
      confirmBtn?.removeAttribute('disabled');
    }
  }

  confirmBtn?.addEventListener('click', downloadThenRedirect);
  modal?.querySelectorAll('[data-close]')?.forEach(el=> el.addEventListener('click', ()=> setVisible(false)));
  overlay?.addEventListener('click', ()=> setVisible(false));
  window.addEventListener('keydown', (e)=>{ if (e.key === 'Escape') setVisible(false); });

  // Autocomplete siswa
  function showSuggest(items){
    if (!suggestBox) return;
    suggestBox.innerHTML = '';
    if (!items || items.length === 0){
      const el = document.createElement('div');
      el.className = 'px-3 py-2 text-sm text-gray-500';
      el.textContent = 'Tidak ada data siswa';
      suggestBox.appendChild(el);
    } else {
      items.forEach(item => {
        const btn = document.createElement('button');
        btn.type = 'button';
        btn.className = 'group block w-full text-left px-3 py-2.5 rounded-md hover:bg-gray-50 focus:bg-gray-50 focus:outline-none transition';

        const label = item.label || (item.nama + ' (' + item.nisn + ')');
        btn.innerHTML =
          '<div class="flex items-center justify-between gap-3">' +
            '<div class="min-w-0">' +
              '<div class="text-sm font-semibold text-gray-900 truncate">' + label + '</div>' +
            '</div>' +
            '<div class="text-[11px] text-gray-400 group-hover:text-gray-500 whitespace-nowrap">Pilih</div>' +
          '</div>';

        btn.addEventListener('click', () => {
          siswaInput.value = label || item.nisn;
          nisnHidden.value = item.nisn;
          if (statusSosialInput) statusSosialInput.value = item.status_sosial || 'normal';
          if (peringkatInput) peringkatInput.value = item.peringkat ? String(item.peringkat) : '-';
          if (item.id_spp) {
            sppSelect.value = String(item.id_spp);
            syncSppHidden();
            lockSpp();
            recalc();
          }
          lockSiswaMeta();
          suggestBox.classList.add('hidden');
          fetchPaidMonths();
        });
        suggestBox.appendChild(btn);
      });
    }
    suggestBox.classList.remove('hidden');
  }

  let acTimer;
  siswaInput?.addEventListener('input', () => {
    clearTimeout(acTimer);
    const q = siswaInput.value.trim();
    nisnHidden.value = '';
    unlockSpp();
    unlockSiswaMeta();
    resetSiswaMeta();
    if (sppSelect) {
      sppSelect.value = '';
    }
    syncSppHidden();
    if (!q){ suggestBox.classList.add('hidden'); return; }
    acTimer = setTimeout(async ()=>{
      try{
        const res = await fetch(@json($siswaSearchRoute) + '?' + new URLSearchParams({q}));
        const data = res.ok ? await res.json() : [];
        showSuggest(Array.isArray(data) ? data : []);
      }catch(e){ console.error(e); }
    }, 250);
  });
  siswaInput?.addEventListener('blur', ()=> setTimeout(()=> suggestBox.classList.add('hidden'), 150));
})();
</script>
@endpush
