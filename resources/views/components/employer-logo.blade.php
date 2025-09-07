@props(['employer','width' => 90])
<img src="{{ asset($employer->logo) }}" width="{{ $width }}" alt="Placeholder" class="rounded-xl">
<!-- <img src="http://picsum.photos/seed/{{ rand(1, 1000) }}/{{ $width }}" alt="Placeholder" class="rounded-xl"> -->