<nav class="sidebar sidebar-offcanvas" id="sidebar">
    <ul class="nav" style="position: fixed; width: 260px; height: 100vh;">

        <li class="nav-item">
            <a class="nav-link" data-bs-toggle="collapse" href="#cmsMenu" role="button" aria-expanded="false" aria-controls="cmsMenu" style="display:flex; justify-content:space-between;">
                <span class="menu-title">CMS Management</span>
                <i class="mdi mdi-chevron-down menu-icon"></i>
            </a>

            <div class="collapse 
                @if (
                    str_contains(url()->current(), route('hero_section.index')) ||
                    str_contains(url()->current(), route('banner_section.index')) ||
                    str_contains(url()->current(), route('about_section.index')) ||
                    str_contains(url()->current(), route('why_choose_us_section.index')) ||
                    str_contains(url()->current(), route('services_blog.index')) ||
                    str_contains(url()->current(), route('how_we_work_step.index')) ||
                    str_contains(url()->current(), route('testimonial.index')) ||
                    str_contains(url()->current(), route('tag.index')) ||
                    str_contains(url()->current(), route('blog.index')) ||
                    str_contains(url()->current(), route('organization.index')) ||
                    str_contains(url()->current(), route('contact.index')) ||
                    str_contains(url()->current(), route('publication.index')) ||
                    str_contains(url()->current(), route('report.index')) ||
                    str_contains(url()->current(), route('resource-category.index')) ||
                    str_contains(url()->current(), route('resource.index'))
                ) show @endif
            " id="cmsMenu">

                <ul class="nav flex-column sub-menu">

                    <li class="nav-item @if (str_contains(url()->current(), route('hero_section.index'))) active @endif">
                        <a class="nav-link" href="{{ route('hero_section.index') }}">Hero Section</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('banner_section.index'))) active @endif">
                        <a class="nav-link" href="{{ route('banner_section.index') }}">Banner Section</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('about_section.index'))) active @endif">
                        <a class="nav-link" href="{{ route('about_section.index') }}">About Sambhavya</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('why_choose_us_section.index'))) active @endif">
                        <a class="nav-link" href="{{ route('why_choose_us_section.index') }}">Why Choose Us</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('services_blog.index'))) active @endif">
                        <a class="nav-link" href="{{ route('services_blog.index') }}">Services Blog</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('how_we_work_step.index'))) active @endif">
                        <a class="nav-link" href="{{ route('how_we_work_step.index') }}">How We Work Steps</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('testimonial.index'))) active @endif">
                        <a class="nav-link" href="{{ route('testimonial.index') }}">Testimonials</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('tag.index'))) active @endif">
                        <a class="nav-link" href="{{ route('tag.index') }}">Tags</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('blog.index'))) active @endif">
                        <a class="nav-link" href="{{ route('blog.index') }}">Blogs</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('organization.index'))) active @endif">
                        <a class="nav-link" href="{{ route('organization.index') }}">Organization</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('contact.index'))) active @endif">
                        <a class="nav-link" href="{{ route('contact.index') }}">Contact Messages</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('publication.index'))) active @endif">
                        <a class="nav-link" href="{{ route('publication.index') }}">Publications</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('report.index'))) active @endif">
                        <a class="nav-link" href="{{ route('report.index') }}">Reports</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('resource-category.index'))) active @endif">
                        <a class="nav-link" href="{{ route('resource-category.index') }}">Resource Categories</a>
                    </li>

                    <li class="nav-item @if (str_contains(url()->current(), route('resource.index'))) active @endif">
                        <a class="nav-link" href="{{ route('resource.index') }}">Resources</a>
                    </li>

                </ul>
            </div>

        </li>
        <li class="nav-item @if (str_contains(url()->current(), route('questionary.index'))) active @endif">
            <a class="nav-link" href="{{ route('questionary.index') }}" style="display:flex; justify-content:space-between;">
                <span class="menu-title">Questionary</span>
                <i class="mdi mdi-book"></i>
            </a>
        </li>
    </ul>
</nav>
