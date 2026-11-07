@props([
    'institution' => null,
    'program' => null,
    'documentCategory' => 'MBKM 20 SKS',
])

@php
    $inst = $institution;
    $code = strtoupper($inst?->code ?? 'ITB');
    $isItb = $code === 'ITB' || str_contains(strtoupper($inst?->name ?? ''), 'TEKNOLOGI BANDUNG');
    $isUin = $code === 'UIN-SUSKA' || str_contains(strtoupper($inst?->name ?? ''), 'SULTAN SYARIF KASIM');

    $ministry = $isUin ? 'KEMENTERIAN AGAMA REPUBLIK INDONESIA' : 'KEMENTERIAN PENDIDIKAN TINGGI, SAINS, DAN TEKNOLOGI';
    $name = $inst?->name ?? ($isItb ? 'Institut Teknologi Bandung' : 'Universitas Mitra Nasional');
    $seal = $inst?->official_seal_text ?? ($isItb ? 'SEKOLAH TEKNIK ELEKTRO DAN INFORMATIKA (STEI)' : ($isUin ? 'FAKULTAS SAINS DAN TEKNOLOGI' : 'DEKANAT FAKULTAS RESMI'));
    $address = $inst?->address ?? ($isItb ? 'Jl. Ganesha No. 10, Lebak Siliwangi, Coblong, Kota Bandung, Jawa Barat 40132' : 'Kampus Terdaftar MBKM Nasional');
    $website = $inst?->website ?? ($isItb ? 'https://itb.ac.id' : 'https://kampus.ac.id');
    $brandColor = $inst?->brand_color ?? ($isItb ? '#022B5E' : ($isUin ? '#065F46' : '#0F172A'));
    $logoPath = $inst?->logo_path ? asset($inst->logo_path) : ($isItb ? asset('images/academic/itb.svg') : ($isUin ? asset('images/academic/uin-suska.svg') : null));
@endphp

<header class="border-b-4 border-double border-slate-900 pb-5 mb-8">
    <div class="flex items-center justify-between gap-6">
        <!-- Logo Lambang Kampus -->
        <div class="w-20 h-20 shrink-0 flex items-center justify-center p-1 bg-white border border-slate-200 rounded-2xl shadow-2xs">
            @if ($logoPath)
                <img src="{{ $logoPath }}" alt="{{ $name }}" class="w-16 h-16 object-contain">
            @else
                <div class="w-16 h-16 rounded-xl flex items-center justify-center text-white font-black text-xl shadow-xs" style="background-color: {{ $brandColor }};">
                    {{ substr($code, 0, 4) }}
                </div>
            @endif
        </div>

        <!-- Teks Kop Institusi -->
        <div class="text-center flex-1">
            <p class="text-[10px] sm:text-xs font-extrabold tracking-widest uppercase text-slate-500">
                {{ $ministry }}
            </p>
            <h1 class="text-base sm:text-xl font-black uppercase text-slate-900 tracking-tight leading-snug mt-0.5" style="color: {{ $brandColor }};">
                {{ strtoupper($name) }}
            </h1>
            <p class="text-xs sm:text-sm font-extrabold uppercase tracking-wide text-slate-800">
                {{ strtoupper($seal) }}
            </p>
            <p class="text-[11px] text-slate-500 leading-tight mt-1">
                {{ $address }} &bull; Laman Resmi: <a href="{{ $website }}" target="_blank" class="hover:underline text-slate-600 font-mono">{{ $website }}</a>
            </p>
        </div>

        <!-- Akreditasi Stamp -->
        <div class="w-20 h-20 shrink-0 hidden sm:flex items-center justify-center p-1 bg-slate-50 border border-slate-200 rounded-2xl text-center shadow-2xs">
            <div>
                <span class="block text-[8px] font-bold text-slate-500 uppercase tracking-wider">AKREDITASI</span>
                <span class="block text-lg font-black text-slate-900 leading-none my-0.5">UNGGUL</span>
                <span class="block text-[8px] font-bold text-[#0066CC]">BAN-PT</span>
            </div>
        </div>
    </div>
</header>
