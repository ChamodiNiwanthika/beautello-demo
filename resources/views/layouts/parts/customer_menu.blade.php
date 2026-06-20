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
                        <a href="{{ route('advertisement_view.index') }}"
                            class="nav-link {{ Request::routeIs('advertisement_view.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-ad"></i>
                            <p>
                                Advertisement
                            </p>
                        </a>
                    </li>
                    <li class="nav-item">
                        <a href="{{ route('treatment_view.index') }}"
                            class="nav-link {{ Request::routeIs('treatment_view.index') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-air-freshener"></i>
                            <p>
                                Our Services
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('used_brand.index') }}"
                            class="nav-link {{ Request::routeIs('used_brand.index') ? 'active' : '' }}">
                            <i class="nav-icon fab fa-app-store"></i>
                            <p>
                                Used Brand
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="#" class="nav-link {{ Request::routeIs('appointment.*') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-book"></i>
                            <p>
                                Appointment
                                <i class="right fas fa-angle-left"></i>
                            </p>
                        </a>

                        <ul class="nav nav-treeview">
                            <li class="nav-item">
                                <a href="{{ route('appointment.create') }}"
                                    class="nav-link {{ Request::routeIs('appointment.create') ? 'active' : '' }}">

                                    <p>Add new appointment</p>
                                </a>
                            </li>

                            <li class="nav-item">
                                <a href="{{ route('appointment.index') }}"
                                    class="nav-link {{ Request::routeIs('appointment.index') ? 'active' : '' }}">

                                    <p>Appointment Details</p>
                                </a>
                            </li>
                        </ul>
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
                        <a href="{{ route('update_customer.edit', ['update_customer' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('update_customer.edit') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-outdent"></i>
                            <p>
                                Update Profile
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('change_customer_password.edit', ['change_customer_password' => auth()->user()->id]) }}"
                            class="nav-link {{ Request::routeIs('change_customer_password.edit') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-lock"></i>
                            <p>
                                Change Password
                            </p>
                        </a>
                    </li>

                    <li class="nav-item">
                        @php
                            $unreadCount = \App\Models\Question::where('user_read', 1)
                                ->where('user_id', auth()->id())
                                ->count();
                        @endphp
                        <a href="{{ route('customer_chat.create') }}" id="chat-button"
                            class="nav-link {{ Request::routeIs('customer_chat.create') ? 'active' : '' }}">
                            <i class="nav-icon fas fa-comments"></i>
                            <p>
                                Chat @if ($unreadCount > 0)
                                    <span class="badge badge-danger">{{ $unreadCount }}</span>
                                @endif
                            </p>
                        </a>
                    </li>

                    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
                    <script>
                        $(document).ready(function() {
                            $('#chat-button').click(function(e) {
                                e.preventDefault();

                                $.ajax({
                                    url: "{{ route('update_user_read_status') }}",
                                    method: 'POST',
                                    data: {
                                        _token: '{{ csrf_token() }}'
                                    },
                                    success: function(response) {
                                        console.log(response.message);

                                        window.location.href = "{{ route('customer_chat.create') }}";
                                    },
                                    error: function(xhr, status, error) {
                                        console.error('Error occurred while updating user_read status:', error);
                                        alert('Error occurred while updating user_read status');
                                    }
                                });
                            });
                        });
                    </script>
                </ul>
            </nav>
        </div>
    </aside>

    <script src="{{ asset('assets/plugins/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('assets/plugins/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
    <script src="{{ asset('assets/dist/js/adminlte.min.js') }}"></script>
@endif
