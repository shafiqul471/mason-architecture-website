@extends('frontend.layouts.master')
@section('main-content')
    <div class="max-w-7xl mx-auto px-4 pb-12">
        <h2 class="text-4xl font-bold text-gray-800 mb-12 text-center">News</h2>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-10">
            <!-- News Card Start -->
            @foreach ($projects as $project)
                <div
                    class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 border border-gray-100 group">
                    <div class="overflow-hidden rounded-t-2xl">
                        <img src="{{ asset('images/projects/' . $project->featured_image) }}"
                            class="w-full h-56 object-cover transform group-hover:scale-105 transition duration-500 ease-in-out"
                            alt="News Image">
                    </div>

                    <div class="p-6">
                        <span class="text-sm text-indigo-600 tracking-wide">Architecture</span>
                        <h3 class="text-2xl font-semibold text-gray-800 mt-2 mb-3 group-hover:text-indigo-600 transition">
                            {{ $project->title }}
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3 mb-5">
                            {{ $project->short_description }}
                        </p>
                        <a href="{{ route('project.details', $project->slug) }}"
                            class="inline-flex items-center gap-2 text-indigo-600 font-semibold hover:text-indigo-800 transition text-sm">
                            Read More
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
            @foreach ($projects as $project)
                <div
                    class="bg-white rounded-2xl shadow-lg hover:shadow-2xl transition duration-500 border border-gray-100 group">
                    <div class="overflow-hidden rounded-t-2xl">
                        <img src="{{ asset('images/projects/' . $project->featured_image) }}"
                            class="w-full h-56 object-cover transform group-hover:scale-105 transition duration-500 ease-in-out"
                            alt="News Image">
                    </div>

                    <div class="p-6">
                        <span class="text-sm text-indigo-600 tracking-wide">Architecture</span>
                        <h3 class="text-2xl font-semibold text-gray-800 mt-2 mb-3 group-hover:text-indigo-600 transition">
                            {{ $project->title }}
                        </h3>
                        <p class="text-gray-600 text-sm leading-relaxed line-clamp-3 mb-5">
                            {{ $project->short_description }}
                        </p>
                        <a href="{{ route('project.details', $project->slug) }}"
                            class="inline-flex items-center gap-2 text-indigo-600 font-semibold hover:text-indigo-800 transition text-sm">
                            Read More
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17 8l4 4m0 0l-4 4m4-4H3">
                                </path>
                            </svg>
                        </a>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
