@extends('frontend.layouts.master')
@section('main-content')
    <!-- Hero Section -->
    <section class="container mx-auto mb-16">
        <div class="hero h-[330px] rounded-xl" style="background-image: url(https://i.ibb.co/5hmn8KLq/Rectangle-4.png);">
            <div class="hero-overlay"></div>
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                    <h1 class="mb-5 text-5xl font-bold">Team</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- This is team section -->
    <section class="container mx-auto">
        <!-- 1st row -->
        <!-- President card wrapper -->
        <div class="flex justify-center mb-16 m-8">
            <div class="w-full md:w-1/4 card bg-base-100 shadow-sm">
                <figure>
                    <img class="w-full" src="{{ asset('images/teams/' . $president->photo) }}" alt="President" />
                </figure>
                <div class="card-body text-center">
                    <h2 class="card-title mx-auto">{{ $president->name }}</h2>
                    <p>{{ $president->designation }}</p>
                    <div class="card-actions justify-center">
                        <a href=""><i class="fa-brands fa-square-facebook text-2xl"></i></a>
                        <a href=""><i class="fa-brands fa-square-instagram text-2xl"></i></a>
                        <a href=""><i class="fa-brands fa-linkedin text-2xl"></i></a>
                        <a href=""><i class="fa-brands fa-square-youtube text-2xl"></i></a>
                    </div>
                </div>
            </div>
        </div>


        <div class="grid grid-cols-1 md:grid-cols-4 gap-25 mb-16 m-8 md:m-0">
            @foreach ($teams as $team)
                <div class="card bg-base-100 shadow-sm">
                    {{-- <figure>
                        <img class="w-full" src="{{ asset('images/teams/' . $team->photo) }}" alt="Shoes" />
                    </figure> --}}
                    <figure class="w-full h-[400px] overflow-hidden">
                        <img class="w-full h-full object-cover" src="{{ asset('images/teams/' . $team->photo) }}"
                            alt="Team Member" />
                    </figure>
                    <div class="card-body text-center">
                        <h2 class="card-title mx-auto">{{ $team->name }}</h2>
                        <p>{{ $team->designation }}</p>
                        <div class="card-actions justify-center">
                            <a href=""><i class="fa-brands fa-square-facebook text-2xl"></i></a>
                            <a href=""><i class="fa-brands fa-square-instagram text-2xl"></i></a>
                            <a href=""><i class="fa-brands fa-linkedin text-2xl"></i></a>
                            <a href=""><i class="fa-brands fa-square-youtube text-2xl"></i></i></a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

    </section>
@endsection
