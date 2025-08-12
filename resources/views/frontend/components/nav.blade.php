   <!-- Navbar -->
   <section class="bg-base-100 shadow-sm mb-10">
       <div class="navbar container mx-auto">
           <div class="navbar-start">
               <div class="dropdown">
                   <div tabindex="0" role="button" class="btn btn-ghost lg:hidden">
                       <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" fill="none" viewBox="0 0 24 24"
                           stroke="currentColor">
                           <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                               d="M4 6h16M4 12h8m-8 6h16" />
                       </svg>
                   </div>
                   <ul tabindex="0"
                       class="menu menu-sm dropdown-content bg-base-100 rounded-box z-1 text-lg mt-3 w-52 p-2 shadow">
                       <li><a href="{{ route('news') }}">News</a></li>
                       <li>
                           <a class="text-red-700">Project</a>
                           <ul class="p-2">
                               @foreach ($categories as $category)
                                   <li>
                                       <a href="{{ route('project', $category->slug) }}">
                                           {{ $category->name }}
                                       </a>
                                   </li>
                               @endforeach
                           </ul>
                       </li>
                       <li><a href="{{ route('studio') }}">Studio</a></li>
                       <li><a href="{{ route('team') }}">Team</a></li>
                       <li><a href="{{ route('contact') }}">Contact</a></li>
                   </ul>
               </div>
               <a class="text-xl" href="{{ route('home') }}"><img
                       src="https://i.ibb.co/hxY9HBFW/logo-6-removebg-preview.png" alt=""></a>
           </div>
           <div class="navbar-end hidden lg:flex">
               <ul class="menu menu-horizontal px-1 text-lg">
                   <li><a href="{{ route('news') }}">News</a></li>
                   <li>
                       <details>
                           <summary class="text-red-700">Project</summary>
                           <ul class="p-2">
                               @foreach ($categories as $category)
                                   <li>
                                       <a href="{{ route('project', $category->slug) }}">
                                           {{ $category->name }}
                                       </a>
                                   </li>
                               @endforeach
                           </ul>
                       </details>
                   </li>
                   <li><a href="{{ route('studio') }}">Studio</a></li>
                   <li><a href="{{ route('team') }}">Team</a></li>
                   <li><a href="{{ route('contact') }}">Contact</a></li>
               </ul>
           </div>
       </div>
   </section>

