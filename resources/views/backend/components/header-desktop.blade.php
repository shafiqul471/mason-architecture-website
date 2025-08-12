            <!-- HEADER DESKTOP-->
            <header class="header-desktop">
                <div class="section__content section__content--p30">
                    <div class="container-fluid">
                        <div class="header-wrap">
                            <div class="noti__item">
                                <a href="{{ route('home') }}" target="_blank">
                                    <i class="fa fa-globe"></i>
                                </a>
                            </div>
                            <form class="form-header" action="" method="">
                                <input class="au-input au-input--xl" type="hidden" name="search"
                                    placeholder="Search for datas &amp; reports..." />
                            </form>
                            <div class="header-button">
                                <div class="account-wrap">
                                    <div class="account-item clearfix js-item-menu">
                                        @php
                                            use App\Models\Admin;

                                            $admin = Admin::first();
                                            $photoPath =
                                                $admin && $admin->photo
                                                    ? asset('images/logo/' . $admin->photo)
                                                    : asset('backend/images/icon/adminpic.png');
                                        @endphp
                                        <div class="image">
                                            <a href="{{ route('profile_edit') }}">
                                                <img src="{{ $photoPath }}" alt="Admin Photo"
                                                    style="width: 100px; height: auto;">
                                            </a>
                                        </div>
                                        <div class="content">
                                            <a class="js-acc-btn"
                                                href="#">{{ Auth::guard('admin')->user()->name }}</a>
                                        </div>
                                        <div class="account-dropdown js-dropdown">
                                            <div class="info clearfix">
                                                <div class="image">
                                                    <a href="{{ route('profile_edit') }}">
                                                        <img src="{{ $photoPath }}" alt="Admin Photo"
                                                            style="width: 100px; height: auto;">
                                                    </a>
                                                </div>

                                                <div class="content">
                                                    <h5 class="name">
                                                        <a href="#">{{ Auth::guard('admin')->user()->name }}</a>
                                                    </h5>
                                                    <span
                                                        class="email">{{ Auth::guard('admin')->user()->email }}</span>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__body">
                                                <div class="account-dropdown__item">
                                                    <a href="{{ route('profile_edit') }}">
                                                        <i class="zmdi zmdi-account"></i>Profile</a>
                                                </div>
                                                <div class="account-dropdown__item">
                                                    <a href="{{ route('site.setting.edit') }}">
                                                        <i class="zmdi zmdi-settings"></i>Setting</a>
                                                </div>
                                            </div>
                                            <div class="account-dropdown__footer">
                                                <a href="#"
                                                    onclick="event.preventDefault(); document.getElementById('admin-logout-form').submit();">
                                                    <i class="zmdi zmdi-power"></i> Logout
                                                </a>

                                                <form id="admin-logout-form" action="{{ route('admin.logout') }}"
                                                    method="POST" style="display: none;">
                                                    @csrf
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </header>
            <!-- HEADER DESKTOP-->
