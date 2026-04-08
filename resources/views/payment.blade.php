<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Payment
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-xl mx-auto bg-white p-6 shadow rounded">

            <h3 class="text-lg font-bold mb-4">Payment Details</h3>

            <form>

                <!-- Card Number -->
                <div class="mb-4">
                    <label class="block font-medium">Card Number</label>
                    <input
                        type="text"
                        placeholder="XXXX-XXXX-XXXX-XXXX"
                        class="w-full border-gray-300 rounded shadow-sm"
                    >
                </div>

                <!-- Expiration Date -->
                <div class="mb-4">
                    <label class="block font-medium">Expiration Date</label>
                    <input 
                        type="month"
                        class="w-full border-gray-300 rounded shadow-sm"
                    >
                </div>

                <!-- CVV -->
                <div class="mb-4">
                    <label class="block font-medium">CVV</label>
                    <input
                        type="text"
                        placeholder="123"
                        class="w-full border-gray-300 rounded shadow-sm w-32"
                    >
                </div>

                <!-- Amount -->
                <div class="mb-4">
                    <label class="block font-medium">Amount</label>
                    <input
                        type="number"
                        placeholder="Enter amount"
                        class="w-full border-gray-300 rounded shadow-sm"
                    >
                </div>

                <!-- Pay Button -->
                <button 
                    class="bg-green-600 text-white px-4 py-2 rounded hover:bg-green-700"
                >
                    Process Payment
                </button>

            </form>

        </div>
    </div>
</x-app-layout>