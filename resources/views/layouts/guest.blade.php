@extends('layouts.storefront')

@section('content')
    <div class="row justify-content-center py-4">
        <div class="col-md-7 col-lg-5">
            <div class="bn-surface-card p-4 p-md-5 shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </div>
@endsection
