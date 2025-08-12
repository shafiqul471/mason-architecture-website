<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Architect Website</title>
    <!-- Tailwind CDN -->
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Daisy UI CDN -->
    <link href="https://cdn.jsdelivr.net/npm/daisyui@5" rel="stylesheet" type="text/css" />
    <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    <!-- Font awesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css"
        integrity="sha512-Evv84Mr4kqVGRNSgIGL/F/aIDqQb7xQ2vcrdIwxfjThSH8CSR7PBEakCr51Ck+w+/U6swU2Im1vVX0SVk9ABhg=="
        crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>

<body>
    <header class="">

        <!-- Hero Section -->
        <div class="hero min-h-screen relative" style="background-image: url(https://i.ibb.co/4g8Qg4Fy/new-map.png);">
            <!-- Navbar -->
            <div class="navbar container mx-auto absolute inset-x-0 top-0">
                <div class="navbar-start">
                    <a href="{{ route('home') }}" class="text-xl"><img
                            src="https://i.ibb.co.com/hxY9HBFW/logo-6-removebg-preview.png" alt=""></a>
                </div>
            </div>
            <div class="absolute md:inset-y md:right-80 flex flex-col gap-6">
                <button class="btn text-2xl bg-white hover:bg-red-700 hover:text-white border-none"><a
                        href="{{ route('news') }}">News</a></button>
                <div
                    class="btn text-2xl bg-white hover:bg-red-700 hover:text-white border-none dropdown dropdown-right">
                    <div tabindex="0" role="button" class=" m-1">Project <i class="fa-solid fa-angle-down"></i>
                    </div>
                    <ul tabindex="0"
                        class="dropdown-content menu bg-base-100 text-black rounded-box z-1 w-52 p-2 shadow-sm">
                        {{-- <li><a href="{{route('project')}}">Master Plan</a></li> --}}
                        @foreach ($categories as $category)
                            <li> <a href="{{ route('project', $category->slug) }}">
                                    {{ $category->name }}
                                </a></li>
                        @endforeach
                    </ul>
                </div>
                <button class="btn text-2xl bg-white hover:bg-red-700 hover:text-white border-none"><a
                        href="{{ route('studio') }}">Studio</a></button>
                <button class="btn text-2xl bg-white hover:bg-red-700 hover:text-white border-none"><a
                        href="{{ route('team') }}">Team</a></button>
                <button class="btn text-2xl bg-white hover:bg-red-700 hover:text-white border-none"><a
                        href="{{ route('contact') }}">Contact</a></button>
            </div>
            <div class="hero-overlay"></div>
            <div class="hero-content text-neutral-content text-center">
            </div>
        </div>
    </header>
</body>

</html>
