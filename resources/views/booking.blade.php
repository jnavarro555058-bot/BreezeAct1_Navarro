<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Create Booking
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto bg-white p-6 shadow rounded">

            <h3 class="text-lg font-bold mb-4">Booking Form</h3>

            <form>

                <!-- Customer Name -->
                <div class="mb-4">
                    <label class="block font-medium">Customer Name</label>
                    <input 
                        type="text" 
                        class="w-full border-gray-300 rounded shadow-sm"
                        placeholder="Enter customer name"
                    >
                </div>

                <!-- Room Type -->
                <div class="mb-4">
                    <label class="block font-medium">Room Type</label>
                    <select 
                        class="w-full border-gray-300 rounded shadow-sm"
                    >
                        <option>Standard Room</option>
                        <option>Deluxe Room</option>
                        <option>Suite Room</option>
                    </select>
                </div>

                <!-- Check-in Date -->
                <div class="mb-4">
                    <label class="block font-medium">Check-in Date</label>
                    <input 
                        type="date" 
                        class="w-full border-gray-300 rounded shadow-sm"
                    >
                </div>

                <!-- Check-out Date -->
                <div class="mb-4">
                    <label class="block font-medium">Check-out Date</label>
                    <input 
                        type="date" 
                        class="w-full border-gray-300 rounded shadow-sm"
                    >
                </div>

                <!-- Submit Button -->
                <button 
                    class="bg-blue-600 text-white px-4 py-2 rounded hover:bg-blue-700"
                >
                    Submit Booking
                </button>

            </form>
        </div>
    </div>
</x-app-layout>