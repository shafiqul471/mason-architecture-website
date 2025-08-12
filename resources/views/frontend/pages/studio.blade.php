@extends('frontend.layouts.master')
@section('main-content')
    <div class="max-w-7xl mx-auto px-4 pt-0 pb-12">
        <h2 class="text-3xl font-bold text-center text-gray-800 mb-10">Project Studio Gallery</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-6">
            @foreach ($galleryImages as $item)
                <div class="group relative overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('images/projects/' . $item['image']) }}"
                        class="w-full h-60 object-cover transform duration-300 group-hover:scale-110" alt="Project Image" />
                    <div class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-sm p-2 text-center">
                        {{ $item['caption'] }}
                    </div>
                </div>
            @endforeach
            @foreach ($galleryImages as $item)
                <div class="group relative overflow-hidden rounded-2xl shadow-lg">
                    <img src="{{ asset('images/projects/' . $item['image']) }}"
                        class="w-full h-60 object-cover transform duration-300 group-hover:scale-110" alt="Project Image" />
                    <div class="absolute bottom-0 left-0 right-0 bg-black/50 text-white text-sm p-2 text-center">
                        {{ $item['caption'] }}
                    </div>
                </div>
            @endforeach
        </div>
    </div>
@endsection
