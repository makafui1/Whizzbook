<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            WhizzBook Administrator Dashboard
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            <div class="mb-6">
                <h1 class="text-2xl font-bold text-gray-900">
                    Overview
                </h1>
                <p class="text-gray-600">
                    Manage your WhizzBook platform.
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-3 gap-6">

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-gray-500">Total Users</p>
                    <p class="text-3xl font-bold mt-2">
                        {{ $totalUsers }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-gray-500">Customers</p>
                    <p class="text-3xl font-bold mt-2">
                        {{ $totalCustomers }}
                    </p>
                </div>

                <div class="bg-white p-6 rounded-lg shadow-sm">
                    <p class="text-gray-500">Administrators</p>
                    <p class="text-3xl font-bold mt-2">
                        {{ $totalAdmins }}
                    </p>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>