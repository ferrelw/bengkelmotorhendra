<div class="ticker" aria-hidden="true">
    <div class="ticker-track">
        @foreach(array_merge($tickerItems->toArray(), $tickerItems->toArray()) as $item)
            <span class="ticker-item">{{ $item['teks'] }} <span class="sep">✦</span></span>
        @endforeach
    </div>
</div>
