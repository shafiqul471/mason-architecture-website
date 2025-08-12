     <!-- MENU SIDEBAR-->
     <aside class="menu-sidebar d-none d-lg-block">
         <div class="logo">
             <a href="{{ route('admin.dashboard') }}">
                 <img src="{{ asset('backend') }}/images/icon/logo.png" alt="Cool Admin" />
             </a>
         </div>
         <div class="menu-sidebar__content js-scrollbar1">
             <nav class="navbar-sidebar">
                 <ul class="list-unstyled navbar__list">
                     <li>
                         <a href="{{ route('admin.dashboard') }}">
                             <i class="fas fa-tachometer-alt"></i>Dashboard</a>
                     </li>
                     <li class="has-sub">
                         <a class="js-arrow" href="#">
                             <i class="fas fa-bars"></i>Category</a>
                         <ul class="list-unstyled navbar__sub-list js-sub-list">
                             <li>
                                 <a href="{{ route('category_index') }}">Category</a>
                             </li>
                             {{-- <li>
                                 <a href="{{ route('subcategory_index') }}">Sub Category</a>
                             </li> --}}
                         </ul>
                     </li>
                     <li class="has-sub">
                         <a class="js-arrow" href="#">
                             <i class="fas fa-copy"></i>Project</a>
                         <ul class="list-unstyled navbar__sub-list js-sub-list">
                             <li>
                                 <a href="{{ route('project_create') }}">Project Add</a>
                             </li>
                             <li>
                                 <a href="{{ route('project_index') }}">Project Manage</a>
                             </li>
                         </ul>
                     </li>
                     <li class="has-sub">
                         <a class="js-arrow" href="#">
                             <i class="fas fa-group (alias)"></i>Team.M</a>
                         <ul class="list-unstyled navbar__sub-list js-sub-list">
                             <li>
                                 <a href="{{ route('team_create') }}">Add Team.M</a>
                             </li>
                             <li>
                                 <a href="{{ route('team_index') }}">Manage Team.M</a>
                             </li>
                         </ul>
                     </li>

                     <li class="has-sub">
                         <a href="{{route('contact.index')}}">
                             <i class="fas fa-comments"></i>Contact Messages
                         </a>
                     </li>

                     <li class="has-sub">
                         <a class="js-arrow" href="#">
                             <i class="fas fa-cog"></i>Website Setting</a>
                         <ul class="list-unstyled navbar__sub-list js-sub-list">
                             <li>
                                 <a href="{{ route('sociallink_index') }}">Social Link</a>
                             </li>
                             <li>
                                 <a href="{{ route('site.setting.edit') }}">Generel Setting</a>
                             </li>
                         </ul>
                     </li>
                 </ul>
             </nav>
         </div>
     </aside>
     <!-- END MENU SIDEBAR-->
