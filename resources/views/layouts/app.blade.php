@extends('layouts.storefront')

@section('content')
    @if (isset($header))
        <div class="mb-4">
            {{ $header }}
        </div>
    @endif

    {{ $slot }}
@endsection
