@extends('frontend.layouts.master')
@section('main-content')
    <!-- Hero Section -->
    <section class="container mx-auto mb-16">
        <div class="hero h-[330px] rounded-xl" style="background-image: url(https://i.ibb.co/4gXHhww1/Group-11.png);">
            <!-- <div class="hero-overlay"></div> -->
            <div class="hero-content text-neutral-content text-center">
                <div class="max-w-md">
                    <h1 class="mb-5 text-5xl font-bold">{{ $category->name }}</h1>
                </div>
            </div>
        </div>
    </section>
    <!-- This is Project Section -->
    <section class="container mx-auto">
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 m-8 md:m-0">
            @forelse ($projects as $project)
                <div class="flex flex-col md:flex-row gap-6 mb-16">
                    <!--Project image -->
                    <div class="md:w-6/12 border border-gray-300">
                        <img class="w-full h-[300px]" src="{{ asset('images/projects/' . $project->featured_image) }}"
                            alt="featured_image">
                    </div>
                    <!-- Project Details -->
                    <div class="md:w-6/12">
                        <h1 class="text-2xl font-medium mb-4">{{ $project->title }}</h1>
                        <p class="leading-7">{{ \Illuminate\Support\Str::words($project->description, 45, '...') ?? 'N/A' }}</p>
                        <button class="btn bg-black mt-4 text-white"><a href="{{ route('project.details', $project->slug) }}">View
                                Details</a></button>
                    </div>
                </div>
            @empty
                <div class="col-span-2 flex items-center justify-center py-10">
                    <p class="text-gray-500 text-4xl italic text-center max-w-xl">
                        Currently, there are no projects listed in this category.
                    </p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-8 mb-16">
            <button class="btn btn-outline border-black ">Load more</button>
        </div>
    </section>
    <!-- Footer Section -->
@endsection
