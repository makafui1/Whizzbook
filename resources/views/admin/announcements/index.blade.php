<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl">
            Announcements
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-5xl mx-auto sm:px-6 lg:px-8 space-y-6">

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

                <h2 class="text-xl font-bold mb-5">
                    Create Announcement
                </h2>

                <form method="POST"
                      action="{{ route('admin.announcements.store') }}"
                      class="space-y-4">

                    @csrf

                    <input name="title"
                           placeholder="Announcement title"
                           value="{{ old('title') }}"
                           maxlength="150"
                           class="w-full rounded border-gray-300"
                           required>

                    <textarea name="body"
                              placeholder="Announcement message"
                              maxlength="2000"
                              rows="4"
                              class="w-full rounded border-gray-300"
                              required>{{ old('body') }}</textarea>

                    <button class="bg-green-800 text-white px-5 py-3 rounded">
                        Save Draft
                    </button>
                </form>
            </div>

            @forelse($announcements as $announcement)

                <div class="bg-white p-6 rounded-lg shadow-sm">

                    <div class="flex justify-between items-center">

                        <h3 class="text-lg font-bold">
                            {{ $announcement->title }}
                        </h3>

                        <span class="text-sm">
                            {{ $announcement->is_published
                                ? 'Published'
                                : 'Draft' }}
                        </span>

                    </div>

                    <p class="text-gray-600 mt-4">
                        {{ $announcement->body }}
                    </p>

                    <div class="flex gap-3 mt-5">

                        <form method="POST"
                              action="{{ route('admin.announcements.toggle', $announcement) }}">

                            @csrf
                            @method('PATCH')

                            <button class="bg-green-800 text-white px-4 py-2 rounded">
                                {{ $announcement->is_published
                                    ? 'Unpublish'
                                    : 'Publish' }}
                            </button>

                        </form>

                        <form method="POST"
                              action="{{ route('admin.announcements.destroy', $announcement) }}"
                              onsubmit="return confirm('Delete this announcement?')">

                            @csrf
                            @method('DELETE')

                            <button class="bg-red-600 text-white px-4 py-2 rounded">
                                Delete
                            </button>

                        </form>

                    </div>
                </div>

            @empty

                <div class="bg-white p-8 rounded text-center text-gray-500">
                    No announcements yet.
                </div>

            @endforelse

            {{ $announcements->links() }}

        </div>
    </div>
</x-app-layout>