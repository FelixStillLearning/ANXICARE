<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="flex">
        <x-sidebar />

        <div class="flex-1 p-6">
            <div class="main-container">
                <div class="pd-ltr-20">
                    <!-- Content is currently empty -->
                </div>
            </div>
        </div>
    </div> 
</x-app-layout>