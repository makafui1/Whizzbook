<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">Service Management</h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            @if(session('success'))
                <div class="bg-green-100 text-green-800 p-4 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-800 p-4 rounded">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-white p-6 rounded-lg shadow-sm">
                <h2 class="text-xl font-bold mb-4">Add Service</h2>

                <form method="POST"
                      action="{{ route('admin.services.store') }}"
                      class="space-y-4">

                    @csrf

                    <input name="name" placeholder="Service name"
                           maxlength="150"
                           class="w-full rounded border-gray-300" required>

                    <textarea name="description"
                              placeholder="Service description"
                              maxlength="2000"
                              class="w-full rounded border-gray-300"
                              required></textarea>

                    <div class="grid grid-cols-2 gap-4">
                        <input type="number" name="price"
                               placeholder="Price (GHS)"
                               min="0" step="0.01"
                               class="rounded border-gray-300" required>

                        <input type="number" name="duration"
                               placeholder="Duration (minutes)"
                               min="15" max="1440"
                               class="rounded border-gray-300" required>
                    </div>

                    <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                        Create Service
                    </button>
                </form>
            </div>

            @foreach($services as $service)
                <div class="bg-white p-6 rounded-lg shadow-sm">

                    <div class="flex justify-between mb-4">
                        <h3 class="text-lg font-bold">
                            {{ $service->name }}
                        </h3>

                        <span>
                            {{ $service->is_active ? 'Active' : 'Inactive' }}
                        </span>
                    </div>

                    <form method="POST"
                          action="{{ route('admin.services.update', $service) }}"
                          class="space-y-4">

                        @csrf
                        @method('PUT')

                        <input name="name"
                               value="{{ $service->name }}"
                               class="w-full rounded border-gray-300" required>

                        <textarea name="description"
                                  class="w-full rounded border-gray-300"
                                  required>{{ $service->description }}</textarea>

                        <div class="grid grid-cols-2 gap-4">
                            <input type="number" name="price"
                                   value="{{ $service->price }}"
                                   min="0" step="0.01"
                                   class="rounded border-gray-300" required>

                            <input type="number" name="duration"
                                   value="{{ $service->duration }}"
                                   min="15" max="1440"
                                   class="rounded border-gray-300" required>
                        </div>

<div class="border-t mt-6 pt-5">

    <h4 class="font-semibold mb-3">
        Service Image
    </h4>

    @if($service->image && $service->is_active)
        <img src="{{ route('services.image', $service) }}"
             alt="{{ $service->name }}"
             class="w-40 h-28 object-cover rounded mb-4">
    @endif

    <form method="POST"
          enctype="multipart/form-data"
          action="{{ route('admin.services.image.upload', $service) }}"
          class="space-y-3">

        @csrf

        <input type="file"
               name="image"
               accept="image/jpeg,image/png,image/webp"
               required>

        <p class="text-sm text-gray-500">
            JPEG, PNG or WebP. Maximum 2 MB.
        </p>

        <button class="bg-green-800 text-white px-4 py-2 rounded">
            Upload Image
        </button>

    </form>
</div>

                        <button class="bg-indigo-600 text-white px-4 py-2 rounded">
                            Save Changes
                        </button>
                    </form>

                    <form method="POST"
                          action="{{ route('admin.services.toggle', $service) }}"
                          class="mt-4">

                        @csrf
                        @method('PATCH')

                        <button class="border px-4 py-2 rounded">
                            {{ $service->is_active ? 'Deactivate' : 'Activate' }}
                        </button>
                    </form>
                </div>
            @endforeach

            {{ $services->links() }}

        </div>
    </div>
</x-app-layout>