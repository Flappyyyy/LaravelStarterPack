@extends('backend.layouts.app')

@section('title', 'Contact Messages')
@section('page_title', 'Contact Messages')

@section('content')
    <div class="bg-white border rounded-2xl">
        <div class="p-4 border-b flex items-center justify-between">
            <div>
                <div class="font-semibold">Inbox</div>
                <div class="text-sm text-gray-600">All messages submitted from Contact Us form</div>
            </div>

            <div class="text-sm text-gray-600">
                Total: <span class="font-medium">{{ $messages->count() }}</span>
            </div>
        </div>

        <div class="p-4">
            {{-- Datatable component --}}
            @include('backend.includes.contactus-datatable', ['messages' => $messages])
        </div>
    </div>
@endsection
