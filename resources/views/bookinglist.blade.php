<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Booking List
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto bg-white p-6 shadow rounded">

            <h3 class="text-lg font-bold mb-4">All Bookings</h3>

            <table class="w-full border border-gray-300 rounded">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 border">Customer</th>
                        <th class="p-3 border">Room Type</th>
                        <th class="p-3 border">Check-in</th>
                        <th class="p-3 border">Check-out</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="p-3 border">Juan Dela Cruz</td>
                        <td class="p-3 border">Deluxe Room</td>
                        <td class="p-3 border">2026-04-10</td>
                        <td class="p-3 border">2026-04-13</td>
                    </tr>

                    <tr class="bg-gray-50">
                        <td class="p-3 border">Maria Santos</td>
                        <td class="p-3 border">Suite Room</td>
                        <td class="p-3 border">2026-04-15</td>
                        <td class="p-3 border">2026-04-18</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>