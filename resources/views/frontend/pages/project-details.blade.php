@extends('frontend.layouts.master')
@section('main-content')
    {{-- <section class="container mx-auto mb-16">
        <div class="m-8 md:m-0">
            <img class="w-full " src="{{ asset('images/projects/' . $project->featured_image) }}" alt="">
        </div>
        <div class="m-8 md:m-0">
            <h1 class="text-2xl font-medium mt-4 mb-4">{{ $project->title }}</h1>
            <p>{{ $project->short_description }}</p><br>
            <p>{{ $project->description }}</p>

            <!-- 1st image -->
            <div class="mb-6">
                <img class="w-full h-[300px] object-cover"
                    src="{{ asset('images/projects/' . ($galleryImages[0] ?? 'default.jpg')) }}" alt="Gallery Image 1">
            </div>

            <!-- 2nd image somewhere else -->
            <div class="mb-6">
                <img class="w-full h-[250px] object-cover"
                    src="{{ asset('images/projects/' . ($galleryImages[1] ?? 'default.jpg')) }}" alt="Gallery Image 2">
            </div>

            <!-- 3rd image in another section -->
            <div class="my-10 border rounded">
                <img class="w-full h-[350px] object-cover"
                    src="{{ asset('images/projects/' . ($galleryImages[2] ?? 'default_image.png')) }}"
                    alt="Gallery Image 3">
            </div>
    </section> --}}
    <section class="container mx-auto mb-16">
        <div class="m-8 md:m-0">

            <!-- 🔹 Title -->
            <h1 class="text-3xl font-semibold mt-4 mb-8 text-center">{{ $project->title }}</h1>

            <!-- 🔹 Gallery Images -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-10">
                @for ($i = 0; $i < count($galleryImages); $i++)
                    <div class="rounded overflow-hidden shadow-md hover:shadow-xl transition duration-300 bg-white">
                        <img class="w-full h-[300px] object-cover" src="{{ asset('images/projects/' . $galleryImages[$i]) }}"
                            alt="Gallery Image {{ $i + 1 }}">
                    </div>
                @endfor
            </div>

            <!-- 🔹 Project Info (inline horizontal view) -->
            <div class="bg-gray-100 p-6 rounded shadow-sm mb-10">
                <div class="flex flex-wrap justify-center gap-x-6 gap-y-2 text-gray-800 text-base font-medium text-center">
                    @if (!empty($project->location))
                        <span><strong>Location:</strong> {{ $project->location }}</span>
                    @endif
                    @if (!empty($project->client_name))
                        <span><strong>Client:</strong> {{ $project->client_name }}</span>
                    @endif
                    @if (!empty($project->architect_name))
                        <span><strong>Architect:</strong> {{ $project->architect_name }}</span>
                    @endif
                    @if (!empty($project->completion_year))
                        <span><strong>Completion Year:</strong> {{ $project->completion_year }}</span>
                    @endif
                </div>
            </div>

            <!-- 🔹 Short Description -->
            @if (!empty($project->short_description))
                <p class="text-xl font-semibold text-gray-800 leading-relaxed mb-6">
                    {{ $project->short_description }}
                </p>
            @endif


            <!-- 🔹 Full Description -->
            @if (!empty($project->description))
                <p class="text-gray-800 leading-7">{{ $project->description }}</p>
            @endif

        </div>
    </section>
@endsection
