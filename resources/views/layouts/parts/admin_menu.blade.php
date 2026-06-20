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
                        <a href="{{ route('admindashboard.index') }}"
                            class="nav-link {{ Request::routeIs('admindashboard.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-home"></i>
                            <p>
                                Dashboard
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ Request::routeIs('systemadmin.*') || Request::routeIs('inactive_systemadmin.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-female"></i>
                            <p>
                                System Admin Details
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('systemadmin.create') }}"
                                    class="nav-link {{ Request::routeIs('systemadmin.create') ? 'active' : '' }}">
                                    <p>Add New System Admin</p>
                                </a>
                            </li>
                            <li class="nav-item">
                                <a href="{{ route('systemadmin.index') }}"
                                    class="nav-link {{ Request::routeIs('systemadmin.index') ? 'active' : '' }}">
                                    <p>System Admin details</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('inactive_systemadmin.index') }}"
                                    class="nav-link {{ Request::routeIs('inactive_systemadmin.index') ? 'active' : '' }}">
                                    <p>Inactive System Admin details</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ Request::routeIs('customer.*') || Request::routeIs('inactive_customer.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-user"></i>
                            <p>
                                Customer Details
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('customer.index') }}"
                                    class="nav-link {{ Request::routeIs('customer.index') ? 'active' : '' }}">
                                    <p>Customer Details</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('inactive_customer.index') }}"
                                    class="nav-link {{ Request::routeIs('inactive_customer.index') ? 'active' : '' }}">

                                    <p>Inactive Customer Details</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ Request::routeIs('advertisement.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-ad"></i>
                            <p>
                                Advertisements
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('advertisement.create') }}"
                                    class="nav-link {{ Request::routeIs('advertisement.create') ? 'active' : '' }}">

                                    <p>Add new advertisement</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('advertisement.index') }}"
                                    class="nav-link {{ Request::routeIs('advertisement.index') ? 'active' : '' }}">

                                    <p>Advertisement details</p>
                                </a>
                            </li>

                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ Request::routeIs('treatment.*') || Request::routeIs('inactive_treatment.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-atlas"></i>
                            <p>
                                Services
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('treatment.create') }}"
                                    class="nav-link {{ Request::routeIs('treatment.create') ? 'active' : '' }}">

                                    <p>Add new services</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('treatment.index') }}"
                                    class="nav-link {{ Request::routeIs('treatment.index') ? 'active' : '' }}">

                                    <p>Active services details</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('inactive_treatment.index') }}"
                                    class="nav-link {{ Request::routeIs('inactive_treatment.index') ? 'active' : '' }}">

                                    <p>Inactive services details</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin_appointment.index') }}"
                            class="nav-link {{ Request::routeIs('admin_appointment.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Appointment
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('feedback_admin.index') }}"
                            class="nav-link {{ Request::routeIs('feedback_admin.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-star"></i>
                            <p>
                                Feedback
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('admin_chat.index') }}"
                            class="nav-link {{ Request::routeIs('admin_chat.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-comments"></i>
                            <p>
                                Chat
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('payment.index') }}"
                            class="nav-link {{ Request::routeIs('payment.index') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-amazon-pay"></i>
                            <p>
                                Payment Invoice
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ Request::routeIs('brand.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-air-freshener"></i>
                            <p>
                                Brand
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('brand.create') }}"
                                    class="nav-link {{ Request::routeIs('brand.create') ? 'active' : '' }}">
                                    <p>Add New Brand</p>
                                </a>
                            </li>
                        </ul>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('brand.index') }}"
                                    class="nav-link {{ Request::routeIs('brand.index') ? 'active' : '' }}">
                                    <p>Brand Details</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ Request::routeIs('stock.*') || Request::routeIs('avilable_stock.*') || Request::routeIs('out_stock.*') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-artstation"></i>
                            <p>
                                Stock
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('avilable_stock.index') }}"
                                    class="nav-link {{ Request::routeIs('avilable_stock.index') ? 'active' : '' }}">
                                    <p>Avilable Stock</p>
                                </a>
                            </li>
                        </ul>


                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('stock.create') }}"
                                    class="nav-link {{ Request::routeIs('stock.create') ? 'active' : '' }}">

                                    <p>Add new Stock</p>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('out_stock.create') }}"
                                    class="nav-link {{ Request::routeIs('out_stock.create') ? 'active' : '' }}">

                                    <p>Out Stock</p>
                                </a>
                            </li>
                        </ul>
                    </li>


                    <li class="nav-item">
                        <a href="#"
                            class="nav-link {{ Request::routeIs('annual_income.*') || Request::routeIs('treatment_popularity.*') || Request::routeIs('annual_customer.*') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-envira"></i>
                            <p>
                                Report
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('annual_income.index') }}"
                                    class="nav-link {{ Request::routeIs('annual_income.index') ? 'active' : '' }}">
                                    <p>Annual Income</p>
                                </a>
                            </li>
                        </ul>


                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('treatment_popularity.index') }}"
                                    class="nav-link {{ Request::routeIs('treatment_popularity.index') ? 'active' : '' }}">

                                    <p>Treatment Popularity</p>
                                </a>
                            </li>
                        </ul>
                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('annual_customer.index') }}"
                                    class="nav-link {{ Request::routeIs('annual_customer.index') ? 'active' : '' }}">

                                    <p>Annual Customer</p>
                                </a>
                            </li>
                        </ul>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('update_systemadmin.edit', ['update_systemadmin' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('update_systemadmin.edit') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-outdent"></i>
                            <p>
                                Update Profile
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('change_admin_password.edit', ['change_admin_password' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('change_admin_password.edit') ? 'active' : '' }}">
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
