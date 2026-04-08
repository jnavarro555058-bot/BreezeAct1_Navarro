<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Guest / Customer List
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto bg-white p-6 shadow rounded">

            <h3 class="text-lg font-bold mb-4">Customer Information</h3>

            <table class="w-full border border-gray-300 rounded">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="p-3 border">Name</th>
                        <th class="p-3 border">Email</th>
                        <th class="p-3 border">Contact No.</th>
                    </tr>
                </thead>

                <tbody>
                    <tr>
                        <td class="p-3 border">Juan Dela Cruz</td>
                        <td class="p-3 border">juan@gmail.com</td>
                        <td class="p-3 border">09123456789</td>
                    </tr>

                    <tr class="bg-gray-50">
                        <td class="p-3 border">Maria Santos</td>
                        <td class="p-3 border">maria@gmail.com</td>
                        <td class="p-3 border">09876543210</td>
                    </tr>

                    <tr>
                        <td class="p-3 border">Pedro Ramirez</td>
                        <td class="p-3 border">pedro@gmail.com</td>
                        <td class="p-3 border">09111111111</td>
                    </tr>
                </tbody>
            </table>

        </div>
    </div>
</x-app-layout>