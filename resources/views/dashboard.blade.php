<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-gray-900">
                    <x-primary-button onclick="window.location='{{ route('booking') }}'">
                        Go to Booking 
                    </x-primary-button>

                    <x-primary-button onclick="window.location='{{ route('bookinglist') }}'">
                        Go to Booking List
                    </x-primary-button>

                    <x-primary-button onclick="window.location='{{ route('guest') }}'">
                        Go to Guest
                    </x-primary-button>

                    <x-primary-button onclick="window.location='{{ route('roomview') }}'">
                        Go to Room View
                    </x-primary-button>

                    <x-primary-button onclick="window.location='{{ route('payment') }}'">
                        Go to Payment
                    </x-primary-button>
                </div>
        
        </div>
    </div>
</x-app-layout>
