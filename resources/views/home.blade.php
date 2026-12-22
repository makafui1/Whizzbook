<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $content['site_name'] ?? 'WhizzBook' }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="bg-white text-gray-900 antialiased">

    <header class="border-b border-gray-200">
        <nav class="max-w-7xl mx-auto px-6 py-5 flex flex-wrap
                    items-center justify-between gap-4">

            <a href="{{ route('home') }}"
               class="text-2xl font-bold text-green-800">
                {{ $content['site_name'] ?? 'WhizzBook' }}
            </a>

            <div class="flex items-center gap-5 text-sm font-medium">
                <a href="#services">Services</a>
                <a href="#about">About</a>

                @auth
                    <a href="{{ auth()->user()->isAdmin()
                        ? route('admin.dashboard')
                        : route('dashboard') }}"
                       class="bg-green-800 text-white px-5 py-3 rounded-lg">
                        Dashboard
                    </a>
                @else
                    <a href="{{ route('login') }}">Log in</a>

                    <a href="{{ route('register') }}"
                       class="bg-green-800 text-white px-5 py-3 rounded-lg">
                        Get Started
                    </a>
                @endauth
            </div>

        </nav>
    </header>

    @foreach($announcements as $announcement)
        <div class="bg-green-50 border-b border-green-100 px-6 py-4">
            <div class="max-w-7xl mx-auto">
                <strong>{{ $announcement->title }}</strong>
                <p class="text-sm">{{ $announcement->body }}</p>
            </div>
        </div>
    @endforeach

    <main>

        <section class="bg-green-50">
            <div class="max-w-7xl mx-auto px-6 py-24 md:py-32">

                <p class="text-green-800 font-semibold tracking-wider
                          text-sm uppercase mb-5">
                    Your everyday services
                </p>

                <h1 class="text-4xl md:text-6xl font-bold
                           max-w-3xl leading-tight text-green-950">
                    {{ $content['hero_title'] ?? 'Book with confidence' }}
                </h1>

                <p class="mt-6 text-lg text-gray-600 max-w-2xl">
                    {{ $content['hero_description'] ?? '' }}
                </p>

                <div class="flex flex-wrap gap-4 mt-8">
                    <a href="{{ route('bookings.create') }}"
                       class="bg-green-800 text-white px-6 py-4
                              rounded-lg font-semibold">
                        Book a Service
                    </a>

                    <a href="#services"
                       class="border border-green-800 text-green-800
                              px-6 py-4 rounded-lg font-semibold">
                        Explore Services
                    </a>
                </div>

            </div>
        </section>

        <section id="services"
                 class="max-w-7xl mx-auto px-6 py-20">

            <h2 class="text-3xl font-bold">
                Explore Our Services
            </h2>

            <p class="text-gray-600 mt-3 mb-10">
                Find the right professional service for your needs.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2
                        lg:grid-cols-3 gap-6">

                @forelse($services as $service)
                    <article class="border border-gray-200
                                    rounded-xl p-7">

                        @if($service->image)

    <img src="{{ route('services.image', $service) }}"
         alt="{{ $service->name }}"
         loading="lazy"
         class="w-full h-48 object-cover rounded-lg mb-5">

@else

    <div class="w-12 h-12 rounded-lg bg-green-100
                text-green-800 flex items-center
                justify-center font-bold mb-5">

        {{ strtoupper(substr($service->name, 0, 1)) }}

    </div>

@endif

                        <h3 class="text-xl font-bold">
                            {{ $service->name }}
                        </h3>

                        <p class="text-gray-600 mt-3">
                            {{ $service->description }}
                        </p>

                        <p class="text-sm text-gray-500 mt-4">
                            {{ $service->duration }} minutes
                        </p>

                        <div class="border-t mt-6 pt-5 flex
                                    justify-between items-center">

                            <span class="font-bold text-green-800">
                                GHS {{ number_format($service->price, 2) }}
                            </span>

                            <a href="{{ route('bookings.create') }}"
                               class="text-green-800 font-semibold">
                                Book Now
                            </a>
                        </div>

                    </article>
                @empty
                    <p>No services are currently available.</p>
                @endforelse

            </div>
        </section>

        <section id="about" class="bg-gray-50">
            <div class="max-w-7xl mx-auto px-6 py-20">

                <h2 class="text-3xl font-bold max-w-2xl">
                    {{ $content['about_title'] ?? 'About WhizzBook' }}
                </h2>

                <p class="text-gray-600 text-lg max-w-3xl mt-5">
                    {{ $content['about_description'] ?? '' }}
                </p>

            </div>
        </section>

    </main>

    <footer class="bg-green-950 text-white">
        <div class="max-w-7xl mx-auto px-6 py-10">

            <h2 class="text-xl font-bold">
                {{ $content['site_name'] ?? 'WhizzBook' }}
            </h2>

            <p class="text-green-200 mt-3">
                {{ $content['contact_email'] ?? '' }}
            </p>

            <div class="border-t border-green-800 mt-8 pt-6
                        text-sm text-green-200">
                &copy; {{ date('Y') }}
                {{ $content['footer_text'] ?? 'WhizzBook' }}
            </div>

        </div>
    </footer>

</body>
</html>