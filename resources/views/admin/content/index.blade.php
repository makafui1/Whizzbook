<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Website Content Management
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="bg-green-100 text-green-800
                            p-4 rounded mb-6">
                    {{ session('success') }}
                </div>
            @endif

            @if($errors->any())
                <div class="bg-red-100 text-red-800
                            p-4 rounded mb-6">
                    @foreach($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <div class="bg-white p-8 rounded-lg shadow-sm">

                <h1 class="text-2xl font-bold mb-2">
                    Homepage Settings
                </h1>

                <p class="text-gray-600 mb-8">
                    Manage the content displayed on your public website.
                </p>

                <form method="POST"
                      action="{{ route('admin.content.update') }}"
                      class="space-y-6">

                    @csrf
                    @method('PUT')

                    @foreach([
                        'site_name' => 'Website Name',
                        'hero_title' => 'Homepage Heading',
                        'hero_description' => 'Homepage Description',
                        'about_title' => 'About Section Heading',
                        'about_description' => 'About Section Description',
                        'contact_email' => 'Contact Email',
                        'footer_text' => 'Footer Text'
                    ] as $key => $label)

                        <div>
                            <label for="{{ $key }}"
                                   class="block font-medium mb-2">
                                {{ $label }}
                            </label>

                            @if(in_array($key, [
                                'hero_description',
                                'about_description'
                            ]))
                                <textarea
                                    id="{{ $key }}"
                                    name="{{ $key }}"
                                    rows="4"
                                    class="w-full rounded border-gray-300"
                                    required>{{ old($key, $content[$key] ?? '') }}</textarea>
                            @else
                                <input
                                    id="{{ $key }}"
                                    name="{{ $key }}"
                                    type="{{ $key === 'contact_email' ? 'email' : 'text' }}"
                                    value="{{ old($key, $content[$key] ?? '') }}"
                                    class="w-full rounded border-gray-300"
                                    required>
                            @endif
                        </div>

                    @endforeach

                    <div class="flex gap-4">
                        <button type="submit"
                                class="bg-green-800 text-white
                                       px-6 py-3 rounded-lg">
                            Save Changes
                        </button>

                        <a href="{{ route('home') }}"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="border px-6 py-3 rounded-lg">
                            View Website
                        </a>
                    </div>

                </form>
            </div>
        </div>
    </div>
</x-app-layout>