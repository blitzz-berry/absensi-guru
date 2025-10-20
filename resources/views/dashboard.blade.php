@if(auth()->user()->role == 'admin')
    @include('dashboard.admin')
@else
    @include('dashboard.guru')
@endif
