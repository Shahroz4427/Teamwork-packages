<div class="menu">
    <div class="menu-header">
        <a href="#" class="menu-header-logo">
            <img src="{{ asset('logo.png') }}" alt="logo" style="width: 310px">
        </a>
        <a href="#" class="btn btn-sm menu-close-btn">
            <i class="bi bi-x"></i>
        </a>
    </div>
    <div class="menu-body">
        <div class="dropdown">
            <a href="#" class="d-flex align-items-center" data-bs-toggle="dropdown">
                <div class="avatar me-3">
                    <span class="avatar-text rounded-circle">S</span>
                </div>
                <div>
                    <div class="fw-bold">{{ Auth::user()->name }}</div>
                </div>
            </a>
            <div class="dropdown-menu dropdown-menu-end">
                <a href="/change-password" class="dropdown-item d-flex align-items-center">
                    <i class="bi bi-person dropdown-item-icon"></i> Change Password
                </a>
                <a href="#" onclick="event.preventDefault();
                                                     document.getElementById('logout-form').submit();"
                   class="dropdown-item d-flex align-items-center text-danger" target="_blank">
                    <i class="bi bi-box-arrow-right dropdown-item-icon"></i> Logout
                </a>
                <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
                    @csrf
                </form>
            </div>
        </div>
        <ul>
            <li class="menu-divider">Navigations</li>
            <li>
                <a href="/services" class="{{ request()->segment(1) == 'services' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-receipt"></i>
                    </span>
                    <span>Services</span>
                </a>
            </li>
            <li>
                <a href="#">
                    <span class="nav-link-icon">
                        <i class="bi bi-pencil-square"></i>
                    </span>
                    <span>CMS</span>
                </a>
                <ul class="nav flex-column">

                    <li class="nav-item">
                        <a href="{{ route('cms.home.edit') }}" class="{{ request()->routeIs('cms.home.edit') ? 'nav-link active' : 'nav-link' }}">
                            Home
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('cms.about.edit') }}" class="{{ request()->routeIs('cms.about.edit') ? 'nav-link active' : 'nav-link' }}">
                            About
                        </a>
                    </li>

                    <li class="nav-item">
                        <a href="{{ route('cms.career.edit') }}" class="{{ request()->routeIs('cms.career.edit') ? 'nav-link active' : 'nav-link' }}">
                            Career
                        </a>
                    </li>

                    <li class="nav-item" >
                        <a  href="{{ route('cms.contact.edit') }}" class="{{ request()->routeIs('cms.contact.edit') ? 'nav-link active' : 'nav-link' }}">
                            Contact
                        </a>
                    </li>

                </ul>
            </li>
            <li>
                <a href="#">
                   <span class="nav-link-icon">
                        <i class="bi bi-globe"></i>
                    </span>
                    <span>Globals</span>
                </a>
                <ul class="nav flex-column">

                    <li class="nav-item">
                        <a href="{{route('tags.index')}}" class="{{ request()->routeIs('tags*') ? 'nav-link active' : 'nav-link' }}">
                            Manage Tags
                        </a>
                    </li>

                    <li class="nav-item">
                        <a  href="{{route('pie-chart.edit')}}" class="{{ request()->routeIs('pie-chart.edit') ? 'nav-link active' : 'nav-link' }}">
                            Manage Pie Chart
                        </a>
                    </li>
                </ul>
            </li>
            <li>
                <a href="{{ route('seo.index') }}" class="{{ request()->segment(1) == 'seo' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-tag"></i> <!-- Tag icon for SEO tags -->
                    </span>
                    <span>Manage SEO Tags</span>
                </a>
            </li>


            <li>
                <a href="{{route('testimonials.index')}}"
                   class="{{ request()->segment(1) == 'testimonials' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-chat-left-quote"></i>
                    </span>
                    <span>Manage Testimonials</span>
                </a>

            </li>

            <li>

                <a href="{{route('brands.index')}}" class="{{ request()->segment(1) == 'brands' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-shield-check"></i>
                    </span>
                    <span>Brands</span>
                </a>
            </li>


            <li>
                <a href="{{ route('faq.index') }}" class="{{ request()->segment(1) == 'faqs' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-question-circle-fill"></i>
                    </span>
                    <span>FAQ's</span>
                </a>
            </li>

            <li>
                <a href="/banners" class="{{ request()->segment(1) == 'banners' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi-card-image"></i>
                    </span>
                    <span>Banner Images</span>
                </a>

            </li>
            <li>
                <a href="/phone-number-and-email/edit"
                   class="{{ request()->segment(1) == 'phone-number-and-email' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-telephone-fill"></i>
                    </span>
                    <span>Phone & Email</span>
                </a>
            </li>
            {{--            <li>--}}
            {{--                <a href="{{ route('email.edit') }}" class="{{ request()->segment(1) == 'email' ? 'active' : '' }}">--}}
            {{--                    <span class="nav-link-icon">--}}
            {{--                        <i class="bi bi-envelope"></i>--}}
            {{--                    </span>--}}
            {{--                    <span>Email</span>--}}
            {{--                </a>--}}
            {{--            </li>--}}
            <li>
                <a href="/location" class="{{ request()->segment(1) == 'location' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-geo-alt-fill"></i>
                    </span>
                    <span>Location & Time</span>
                </a>
            </li>
            <li>
                <a href="/service-contact-us"
                   class="{{ request()->segment(1) == 'service-contact-us' ? 'active' : '' }}">
                    <span class="nav-link-icon">
                        <i class="bi bi-person-lines-fill"></i>
                    </span>
                    <span>Contact Us</span>
                </a>
            </li>
        </ul>
    </div>
</div>
