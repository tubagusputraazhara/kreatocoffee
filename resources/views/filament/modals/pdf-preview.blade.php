{{-- Preview PDF di dalam modal Filament. Variabel: $base64 (isi PDF ter-encode base64) --}}
<div class="w-full" style="height: 75vh;">
    <iframe
        src="data:application/pdf;base64,{{ $base64 }}"
        class="w-full h-full rounded-lg border border-gray-200 dark:border-white/10"
        style="width: 100%; height: 100%;"
        title="Preview PDF"
    ></iframe>
</div>
