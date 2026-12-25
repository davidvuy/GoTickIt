@props(['name', 'size' => 24])

<img src="{{ asset('icons/'.$name.'.svg') }}" alt="" width="{{ $size }}" height="{{ $size }}" {{ $attributes }}>
