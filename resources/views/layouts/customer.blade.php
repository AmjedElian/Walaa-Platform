@extends('layouts.base')

@section('body')
    <div class="cafe-glow min-h-screen">
        <main class="mx-auto min-h-screen w-full max-w-sm px-5 py-6">
            @yield('content')
        </main>
    </div>
@endsection
