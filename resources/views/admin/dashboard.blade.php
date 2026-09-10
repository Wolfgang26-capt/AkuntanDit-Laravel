@extends('layouts.app')

@section('content')
    <div class="min-h-screen bg-[#f8fafc] py-12">
        <div class="mx-auto max-w-[1100px] px-6">

            <h1 class="text-3xl font-bold text-[#0b1c2d]">
                Admin Dashboard
            </h1>

            <p class="mt-2 text-gray-600">
                Selamat datang, {{ auth()->user()->name }}.
            </p>

        </div>
    </div>
@endsection
