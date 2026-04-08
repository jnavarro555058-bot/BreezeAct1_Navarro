<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Available Rooms
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto">

            <h3 class="text-lg font-bold mb-4">Room List</h3>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <!-- Standard Room -->
                <div class="bg-white p-5 shadow rounded">
                    <h3 class="font-semibold text-lg">Standard Room</h3>
                    <p class="text-gray-600 mb-2">₱1,500 / night</p>
                    <p class="text-sm text-gray-500">
                        • 1 Bed <br>
                        • Free WiFi <br>
                        • Air Conditioned
                    </p>
                </div>

                <!-- Deluxe Room -->
                <div class="bg-white p-5 shadow rounded">
                    <h3 class="font-semibold text-lg">Deluxe Room</h3>
                    <p class="text-gray-600 mb-2">₱2,500 / night</p>
                    <p class="text-sm text-gray-500">
                        • 2 Beds <br>
                        • TV + Wifi <br>
                        • Free Breakfast
                    </p>
                </div>

                <!-- Suite Room -->
                <div class="bg-white p-5 shadow rounded">
                    <h3 class="font-semibold text-lg">Suite Room</h3>
                    <p class="text-gray-600 mb-2">₱4,000 / night</p>
                    <p class="text-sm text-gray-500">
                        • King Bed <br>
                        • Luxury Bathroom <br>
                        • Mini Bar + Balcony
                    </p>
                </div>

            </div>

        </div>
    </div>
</x-app-layout>