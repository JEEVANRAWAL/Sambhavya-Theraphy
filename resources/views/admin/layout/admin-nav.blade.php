<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav" style="position: fixed; height: 100vh;">

        <li class="nav-item @if (str_contains(url()->current(), route('hero_section.index'))) active @endif">
            <a class="nav-link" href="{{ route('hero_section.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Hero Section</span>
                <i class="mdi mdi-home menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('banner_section.index'))) active @endif">
            <a class="nav-link" href="{{ route('banner_section.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Banner Section</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('about_section.index'))) active @endif">
            <a class="nav-link" href="{{ route('about_section.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">About Sambhavya</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('why_choose_us_section.index'))) active @endif">
            <a class="nav-link" href="{{ route('why_choose_us_section.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Why Choose Us</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>
        <li class="nav-item @if (str_contains(url()->current(), route('services_blog.index'))) active @endif">
            <a class="nav-link" href="{{ route('services_blog.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Services Blog</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('how_we_work_step.index'))) active @endif">
            <a class="nav-link" href="{{ route('how_we_work_step.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">How We Work Steps</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('testimonial.index'))) active @endif">
            <a class="nav-link" href="{{ route('testimonial.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Testimonials</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('tag.index'))) active @endif">
            <a class="nav-link" href="{{ route('tag.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Tags</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('blog.index'))) active @endif">
            <a class="nav-link" href="{{ route('blog.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Blogs</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('organization.index'))) active @endif">
            <a class="nav-link" href="{{ route('organization.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Organization</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('contact.index'))) active @endif">
            <a class="nav-link" href="{{ route('contact.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Contact Messages</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('publication.index'))) active @endif">
            <a class="nav-link" href="{{ route('publication.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Publications</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>

        <li class="nav-item @if (str_contains(url()->current(), route('report.index'))) active @endif">
            <a class="nav-link" href="{{ route('report.index') }}" style="display: flex; gap: 35px;">
                <span class="menu-title">Reports</span>
                <i class="mdi mdi-map menu-icon"></i>
            </a>
        </li>
    </ul>
</nav>
