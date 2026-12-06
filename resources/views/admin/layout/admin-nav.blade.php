<nav class="sidebar sidebar-offcanvas" id="sidebar">
  <ul class="nav">

    <li class="nav-item @if (str_contains(url()->current(), route('dashboard'))) active @endif">
      <a class="nav-link" href="{{ route('dashboard') }}" style="display:flex; justify-content:space-between;">
        <span class="menu-title">Dashboard</span>
        <i class="mdi mdi-home"></i>
      </a>
    </li>

    @can('view_theraphy_type')
      <li class="nav-item @if (str_contains(url()->current(), route('theraphy-type.index'))) active @endif">
        <a class="nav-link" href="{{ route('theraphy-type.index') }}"
          style="display:flex; justify-content:space-between;">
          <span class="menu-title">Theraphy Types</span>
          <i class="mdi mdi-hospital"></i>
        </a>
      </li>
    @endcan

    @can('view_questionary')
      <li class="nav-item @if (str_contains(url()->current(), route('funnel-category.index'))) active @endif">
        <a class="nav-link" href="{{ route('funnel-category.index') }}"
          style="display:flex; justify-content:space-between;">
          <span class="menu-title">Questionaire</span>
          <i class="mdi mdi-book"></i>
        </a>
      </li>
    @endcan

    @can('view_booking')
      <li class="nav-item @if (str_contains(url()->current(), route('booking.index'))) active @endif">
        <a class="nav-link" href="{{ route('booking.index') }}" style="display:flex; justify-content:space-between;">
          <span class="menu-title">Bookings</span>
          <i class="mdi mdi-calendar-check"></i>
        </a>
      </li>
    @endcan

    @can('view_notice')
      <li class="nav-item @if (str_contains(url()->current(), route('notice.index'))) active @endif">
        <a class="nav-link" href="{{ route('notice.index') }}" style="display:flex; justify-content:space-between;">
          <span class="menu-title">Notices</span>
          <i class="mdi mdi-bullhorn"></i>
        </a>
      </li>
    @endcan

    @canany(['view_album', 'view_gallery', 'view_video'])
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#mediaDropdown" role="button" aria-expanded="false"
          aria-controls="mediaDropdown" style="display:flex; justify-content:space-between;">
          <span class="menu-title">Media Management</span>
          <i class="mdi mdi-chevron-down menu-icon"></i>
        </a>

        <div class="collapse" id="mediaDropdown">

          <ul class="nav nav-tabs flex-column sub-menu" style="margin-bottom: 0px; padding-bottom: 0px;">

            @can('view_album')
              <li class="nav-item @if (str_contains(url()->current(), route('album.index'))) active @endif">
                <a class="nav-link" href="{{ route('album.index') }}">Albums</a>
              </li>
            @endcan

            @can('view_gallery')
              <li class="nav-item @if (str_contains(url()->current(), route('gallery.index'))) active @endif">
                <a class="nav-link" href="{{ route('gallery.index') }}">Gallery</a>
              </li>
            @endcan

            @can('view_video')
              <li class="nav-item @if (str_contains(url()->current(), route('video.index'))) active @endif">
                <a class="nav-link" href="{{ route('video.index') }}">Videos</a>
              </li>
            @endcan
          </ul>
        </div>
      </li>
    @endcanany

    @can('view_email_configuration')
      <li class="nav-item @if (str_contains(url()->current(), route('email-configuration.index'))) active @endif">
        <a class="nav-link" href="{{ route('email-configuration.index') }}"
          style="display:flex; justify-content:space-between;">
          <span class="menu-title">Email Configuration</span>
          <i class="mdi mdi-email"></i>
        </a>
      </li>
    @endcan

    @can('view_user')
      <li class="nav-item @if (str_contains(url()->current(), route('user.index'))) active @endif">
        <a class="nav-link" href="{{ route('user.index') }}" style="display:flex; justify-content:space-between;">
          <span class="menu-title">Users</span>
          <i class="mdi mdi-account-multiple"></i>
        </a>
      </li>
    @endcan

    @canany([
        'view_hero_section',
        'view_banner_section',
        'view_homepage_section_info',
        'view_about_section',
        'view_qualified_therapist',
        'view_why_choose_us',
        'view_services_blog',
        'view_how_we_work_step',
        'view_testimonial',
        'view_tag',
        'view_blog',
        'view_organization',
        'view_contact',
        'view_resource_category',
        'view_resource',
        'view_department',
        'view_team',
        'view_quicklink',
        'view_resource_quicklink',
        'view_become_member',
    ])
      <li class="nav-item">
        <a class="nav-link" data-bs-toggle="collapse" href="#cmsMenu" role="button" aria-expanded="false"
          aria-controls="cmsMenu" style="display:flex; justify-content:space-between;">
          <span class="menu-title">CMS Management</span>
          <i class="mdi mdi-chevron-down menu-icon"></i>
        </a>

        <div class="collapse" id="cmsMenu">

          <ul class="nav flex-column sub-menu" style="margin-bottom: 0px; padding-bottom: 0px;">

            @can('view_hero_section')
              <li class="nav-item @if (str_contains(url()->current(), route('hero_section.index'))) active @endif">
                <a class="nav-link" href="{{ route('hero_section.index') }}">Hero Section</a>
              </li>
            @endcan

            @can('view_banner_section')
              <li class="nav-item @if (str_contains(url()->current(), route('banner_section.index'))) active @endif">
                <a class="nav-link" href="{{ route('banner_section.index') }}">Banner Section</a>
              </li>
            @endcan

            @can('view_homepage_section_info')
              <li
                class="nav-item @if (str_contains(url()->current(), route('homepage-section-info.index'))) active @endif">
                <a class="nav-link" href="{{ route('homepage-section-info.index') }}">Section Info Manager</a>
              </li>
            @endcan

            @can('view_about_section')
              <li class="nav-item @if (str_contains(url()->current(), route('about_section.index'))) active @endif">
                <a class="nav-link" href="{{ route('about_section.index') }}">About Sambhavya</a>
              </li>
            @endcan

            @can('view_qualified_therapist')
              <li
                class="nav-item @if (str_contains(url()->current(), route('qualified-therapist.index'))) active @endif">
                <a class="nav-link" href="{{ route('qualified-therapist.index') }}">Qualified Therapist</a>
              </li>
            @endcan

            @can('view_why_choose_us')
              <li
                class="nav-item @if (str_contains(url()->current(), route('why_choose_us_section.index'))) active @endif">
                <a class="nav-link" href="{{ route('why_choose_us_section.index') }}">Why Choose Us</a>
              </li>
            @endcan

            @can('view_services_blog')
              <li class="nav-item @if (str_contains(url()->current(), route('services_blog.index'))) active @endif">
                <a class="nav-link" href="{{ route('services_blog.index') }}">Services Blog</a>
              </li>
            @endcan

            @can('view_how_we_work_step')
              <li class="nav-item @if (str_contains(url()->current(), route('how_we_work_step.index'))) active @endif">
                <a class="nav-link" href="{{ route('how_we_work_step.index') }}">How We Work Steps</a>
              </li>
            @endcan

            @can('view_testimonial')
              <li class="nav-item @if (str_contains(url()->current(), route('testimonial.index'))) active @endif">
                <a class="nav-link" href="{{ route('testimonial.index') }}">Testimonials</a>
              </li>
            @endcan

            @can('view_tag')
              <li class="nav-item @if (str_contains(url()->current(), route('tag.index'))) active @endif">
                <a class="nav-link" href="{{ route('tag.index') }}">Tags</a>
              </li>
            @endcan

            @can('view_blog')
              <li class="nav-item @if (str_contains(url()->current(), route('blog.index'))) active @endif">
                <a class="nav-link" href="{{ route('blog.index') }}">Blogs</a>
              </li>
            @endcan

            @can('view_organization')
              <li class="nav-item @if (str_contains(url()->current(), route('organization.index'))) active @endif">
                <a class="nav-link" href="{{ route('organization.index') }}">Organization</a>
              </li>
            @endcan

            @can('view_contact')
              <li class="nav-item @if (str_contains(url()->current(), route('contact.index'))) active @endif">
                <a class="nav-link" href="{{ route('contact.index') }}">Contact Messages</a>
              </li>
            @endcan

            {{-- <li class="nav-item @if (str_contains(url()->current(), route('publication.index'))) active @endif">
            <a class="nav-link" href="{{ route('publication.index') }}">Publications</a>
          </li>

          <li class="nav-item @if (str_contains(url()->current(), route('report.index'))) active @endif">
            <a class="nav-link" href="{{ route('report.index') }}">Reports</a>
          </li> --}}

            @can('view_resource_category')
              <li class="nav-item @if (str_contains(url()->current(), route('resource-category.index'))) active @endif">
                <a class="nav-link" href="{{ route('resource-category.index') }}">Resource Categories</a>
              </li>
            @endcan

            @can('view_resource')
              <li class="nav-item @if (str_contains(url()->current(), route('resource.index'))) active @endif">
                <a class="nav-link" href="{{ route('resource.index') }}">Resources</a>
              </li>
            @endcan

            @can('view_department')
              <li class="nav-item @if (str_contains(url()->current(), route('department.index'))) active @endif">
                <a class="nav-link" href="{{ route('department.index') }}">Departments</a>
              </li>
            @endcan

            @can('view_team')
              <li class="nav-item @if (str_contains(url()->current(), route('team.index'))) active @endif">
                <a class="nav-link" href="{{ route('team.index') }}">Our Experts</a>
              </li>
            @endcan

            @can('view_quicklink')
              <li class="nav-item @if (str_contains(url()->current(), route('quick-links.index'))) active @endif">
                <a class="nav-link" href="{{ route('quick-links.index') }}">Quick Links</a>
              </li>
            @endcan

            @can('view_resource_quicklink')
              <li
                class="nav-item @if (str_contains(url()->current(), route('resource-quick-links.index'))) active @endif">
                <a class="nav-link" href="{{ route('resource-quick-links.index') }}">Resource Quick Links</a>
              </li>
            @endcan

            @can('view_become_member')
              <li class="nav-item @if (str_contains(url()->current(), route('become-member-button.index'))) active @endif">
                <a class="nav-link" href="{{ route('become-member-button.index') }}">Become Member</a>
              </li>
            @endcan

          </ul>
        </div>

      </li>
    @endcanany
  </ul>
</nav>
