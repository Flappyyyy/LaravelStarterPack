@extends('backend.layouts.app')

@section('title', 'Dashboard')
@section('page_title', 'Dashboard')

@section('content')
    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
        <div class="bg-white border rounded-xl p-4">
            <div class="text-sm text-gray-500">Users</div>
            <div class="text-2xl font-semibold">123</div>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <div class="text-sm text-gray-500">Orders</div>
            <div class="text-2xl font-semibold">45</div>
        </div>

        <div class="bg-white border rounded-xl p-4">
            <div class="text-sm text-gray-500">Revenue</div>
            <div class="text-2xl font-semibold">$6,789</div>
        </div>
    </div>
@endsection
