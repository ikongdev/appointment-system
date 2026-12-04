@php
    $role = auth()->user()?->role;
@endphp

@if ($role === 'admin')
    @include('layouts.nav.admin')
@elseif ($role === 'stylist')
    @include('layouts.nav.stylist')
@else
    @include('layouts.nav.customer')
@endif
