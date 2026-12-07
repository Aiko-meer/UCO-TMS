<div class="mdk-drawer js-mdk-drawer"
    id="default-drawer">
    <div class="mdk-drawer__content">
        <div class="sidebar sidebar-dark sidebar-left"
            data-perfect-scrollbar>

            <a href="{{ route('admin.home') }}"
                class="sidebar-brand">
                <span class="sidebar-brand-seal">
                    <img src="{{ asset('assets/images/uz-logo.png') }}"
                        alt="Universidad de Zamboanga seal">
                </span>
                <span class="sidebar-brand-text">
                    <span class="sidebar-brand-name">UCO<span>·</span>TMS</span>
                    <span class="sidebar-brand-caption">Universidad de Zamboanga</span>
                </span>
            </a>

            <div class="sidebar-heading">Overview</div>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item {{ request()->routeIs('admin.home') ? 'active' : '' }} ">
                    <a class="sidebar-menu-button "
                        href="{{route ('admin.home')}}">
                        <span class="material-icons sidebar-menu-icon sidebar-menu-icon--left">insert_chart_outlined</span>
                        <span class="sidebar-menu-text">Dashboard</span>
                    </a>
                </li>



            </ul>

            @php($reportForms = app(\App\Services\ReportService::class)->formsFor(optional(auth()->user())->user_type))
            @if (!empty($reportForms))
            <div class="sidebar-heading">Reports</div>
            <ul class="sidebar-menu">
                <li class="sidebar-menu-item {{ request()->routeIs('reports.*') ? 'active' : '' }}">
                    <a class="sidebar-menu-button"
                        href="{{ route('reports.index') }}">
                        <span class="material-icons sidebar-menu-icon sidebar-menu-icon--left">assessment</span>
                        <span class="sidebar-menu-text">Audit Reports</span>
                    </a>
                </li>
            </ul>
            @endif

            <div class="sidebar-heading">UCO-TEAM</div>
            <ul class="sidebar-menu">

                <li class="sidebar-menu-item {{ request()->routeIs('socmed.home', 'photo.home', 'video.home') ? 'open' : '' }}">
                    <a class="sidebar-menu-button js-sidebar-collapse"
                        data-toggle="collapse"
                        href="#enterprise_menu">
                        <span class="material-icons sidebar-menu-icon sidebar-menu-icon--left">camera</span>
                        Content Team
                        <span class="ml-auto sidebar-menu-toggle-icon"></span>
                    </a>
                    <ul class="sidebar-submenu collapse sm-indent"
                        id="enterprise_menu">
                        @if (in_array(auth()->user()->user_type, ['content_team', 'content_admin','admin' , 'superadmin'], true))
                        <li class="sidebar-menu-item {{ request()->routeIs('socmed.home') ? 'active' : '' }}">
                            <a class="sidebar-menu-button"
                                href="{{route ('socmed.home')}}">
                                <span class="sidebar-menu-text">Social Media Services</span>
                            </a>
                        </li>
                        @endif

                        <li class="sidebar-menu-item {{ request()->routeIs('photo.home') ? 'active' : '' }}">
                            <a class="sidebar-menu-button"
                                href="{{route ('photo.home')}}">
                                <span class="sidebar-menu-text">Photography Services</span>
                            </a>
                        </li>
                    </ul>
                </li>

                @if (in_array(auth()->user()->user_type, ['creative_team', 'creative_admin','admin' , 'superadmin'], true))
                <li class="sidebar-menu-item {{ request()->routeIs('production.home','layout.home', 'publishing.home','uzpost.home','uzpr.home') ? 'open' : '' }}">
                    <a class="sidebar-menu-button"
                        data-toggle="collapse"
                        href="#productivity_menu">
                        <span class="material-icons sidebar-menu-icon sidebar-menu-icon--left">brush</span>
                        Creative Team
                        <span class="ml-auto sidebar-menu-toggle-icon"></span>
                    </a>
                    <ul class="sidebar-submenu collapse show sm-indent"
                        id="productivity_menu">
                        <li class="sidebar-menu-item {{ request()->routeIs('layout.home') ? 'active' : '' }}">
                            <a class="sidebar-menu-button"
                                href="{{route ('layout.home')}}">
                                <span class="sidebar-menu-text">Layout Services </span>
                            </a>
                        </li>
                        <li class="sidebar-menu-item {{ request()->routeIs('production.home') ? 'active' : '' }}">
                            <a class="sidebar-menu-button"
                                href="{{route ('production.home')}}">
                                <span class="sidebar-menu-text">Production Services </span>
                            </a>
                        </li>
                        <li class="sidebar-menu-item {{ request()->routeIs('uzpost.home') ? 'active' : '' }}">
                            <a class="sidebar-menu-button "
                                href="{{route ('uzpost.home')}}">
                                <span class="sidebar-menu-text">UZ POST</span>
                            </a>
                        </li>
                        <li class="sidebar-menu-item {{ request()->routeIs('uzpr.home') ? 'active' : '' }}">
                            <a class="sidebar-menu-button "
                                href="{{route ('uzpr.home')}}">
                                <span class="sidebar-menu-text">UZ PR</span>
                            </a>
                        </li>

                    </ul>
                </li>
                @endif

                @if (in_array(auth()->user()->user_type, ['admin', 'superadmin'], true))
                <li class="sidebar-menu-item {{ request()->routeIs('user.table', 'departments.*') ? 'open' : '' }}">
                    <a class="sidebar-menu-button"
                        data-toggle="collapse"
                        href="#account_menu">
                        <span class="material-icons sidebar-menu-icon sidebar-menu-icon--left">account_box</span>
                        Account
                        <span class="ml-auto sidebar-menu-toggle-icon"></span>
                    </a>
                    <ul class="sidebar-submenu collapse sm-indent"
                        id="account_menu">
                        <li class="sidebar-menu-item {{ request()->routeIs('user.table') ? 'active' : '' }}">
                            <a class="sidebar-menu-button"
                                href="{{route ('user.table')}}">
                                <span class="sidebar-menu-text">User</span>
                            </a>
                        </li>
                        <li class="sidebar-menu-item {{ request()->routeIs('departments.*') ? 'active' : '' }}">
                            <a class="sidebar-menu-button"
                                href="{{ route('departments.index') }}">
                                <span class="sidebar-menu-text">Department</span>
                            </a>
                        </li>
                    </ul>
                </li>
                @endif

                @if (in_array(auth()->user()->user_type, ['yearbook_team','admin' , 'superadmin'], true))
                <li class="sidebar-menu-item {{ request()->routeIs('softcopy.home') ? 'active' : '' }} ">
                    <a class="sidebar-menu-button" href="{{ route('softcopy.home') }}">
                        <i class="material-icons sidebar-menu-icon sidebar-menu-icon--left">folder_shared</i>
                        <span class="sidebar-menu-text">Soft Copy Request</span>
                    </a>
                </li>
                @endif

                @if (in_array(auth()->user()->user_type, ['admin' , 'superadmin'], true))
                <li class="sidebar-menu-item {{ request()->routeIs('trademark.home') ? 'active' : '' }} ">
                    <a class="sidebar-menu-button" href="{{ route('trademark.home') }}">
                        <i class="material-icons sidebar-menu-icon sidebar-menu-icon--left">folder_shared</i>
                        <span class="sidebar-menu-text">Trademark </span>
                    </a>
                </li>
                @endif
            </ul>

            </ul>
            </li>
            </ul>

            <div class="sidebar-credit">
                <span class="sidebar-credit-seal">
                    <img src="{{ asset('assets/images/uco-logo.png') }}"
                        alt="University Communication Office seal">
                </span>
                <span>
                    <strong>University Communication Office</strong>
                    <small>Developed by <span>Zaeed Cervantes</span></small>
                </span>
            </div>

        </div>
    </div>
</div>