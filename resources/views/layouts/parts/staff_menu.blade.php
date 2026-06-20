@if (auth()->user()->is_active == 1)
    <aside class="main-sidebar sidebar-dark-primary elevation-4">

        <h1 class="brand-link">
            <img src="{{ asset('assets/imgs/logo.png') }}" class="brand-image w-10" style="opacity: .8">
            <span class="brand-text font-weight">Beautello</span>
        </h1>

        <div class="sidebar">
            <nav class="mt-2">
                <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu"
                    data-accordion="false">

                    <li class="nav-item">
                        <a href="{{ route('staff_appointment.index') }}"
                            class="nav-link {{ Request::routeIs('staff_appointment.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Appointment
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('avilable_stock.index') }}"
                            class="nav-link {{ Request::routeIs('avilable_stock.index') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-artstation"></i>
                            <p>
                                Avilable Stock
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('feedback_staff.index') }}"
                            class="nav-link {{ Request::routeIs('feedback_staff.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-star"></i>
                            <p>
                                Feedback
                            </p>
                        </a>
                    </li>


                    <li class="nav-item">
                        <a href="{{ route('update_staff.edit', ['update_staff' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('update_staff.edit') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-outdent"></i>
                            <p>
                                Update Profile
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('change_staff_password.edit', ['change_staff_password' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('change_staff_password.edit') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-lock"></i>
                            <p>
                                Change Password
                            </p>
                        </a>
                    </li>
                </ul>
            </nav>
        </div>
    </aside>

    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>
@endif
