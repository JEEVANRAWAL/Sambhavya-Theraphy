<?php

// test routes

use App\Http\Controllers\AboutController;
use App\Http\Controllers\AlbumController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\BannerSectionController;
use App\Http\Controllers\BecomeMemberController;
use App\Http\Controllers\BlogController;
use App\Http\Controllers\BookingController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\EmailConfigurationController;
use App\Http\Controllers\FunnelCategoryController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\HeroSectionController;
use App\Http\Controllers\HomepageSectionInfoController;
use App\Http\Controllers\HowWeWorkStepController;
use App\Http\Controllers\MediaController;
use App\Http\Controllers\NoticeController;
use App\Http\Controllers\OrganizationController;
use App\Http\Controllers\PublicationController;
use App\Http\Controllers\QualifiedTherapyController;
use App\Http\Controllers\QuestionaryController;
use App\Http\Controllers\QuicklinkController;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ResourceCategoryController;
use App\Http\Controllers\ResourceController;
use App\Http\Controllers\ResourceQuickLinkController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\TeamController;
use App\Http\Controllers\TestimonialController;
use App\Http\Controllers\TheraphyTypeController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\WhyChooseUsController;
use Illuminate\Support\Facades\Route;

// new routes
Route::post('logout', [AuthController::class, 'logout'])->name('logout');

Route::get('profile', [AuthController::class, 'profile'])->name('profile');

Route::get('change-password', [AuthController::class, 'showChangePasswordForm'])->name('change.password');
Route::post('update-password', [AuthController::class, 'changePassword'])->name('update.password');

Route::get('dashboard', [DashboardController::class, 'index'])->name('dashboard');

// hero section
Route::get('hero-section', [HeroSectionController::class, 'index'])->name('hero_section.index')->middleware('can:view_hero_section');
Route::post('hero-section/update/{hero_section}', [HeroSectionController::class, 'update'])->name('hero_section.update')->middleware('can:edit_hero_section');

// banner section
Route::get('banner-section', [BannerSectionController::class, 'index'])->name('banner_section.index')->middleware('can:view_banner_section');
Route::post('banner-section/update/{banner_section}', [BannerSectionController::class, 'update'])->name('banner_section.update')->middleware('can:edit_banner_section');

// about section
Route::get('about-section', [AboutController::class, 'index'])->name('about_section.index')->middleware('can:view_about_section');
Route::post('about-section/update/{about}', [AboutController::class, 'update'])->name('about_section.update')->middleware('can:edit_about_section');

// why choose us section
Route::get('why-choose-us-section', [WhyChooseUsController::class, 'index'])->name('why_choose_us_section.index')->middleware('can:view_why_choose_us');
Route::post('why-choose-us-section/update/{why_choose_us}', [WhyChooseUsController::class, 'update'])->name('why_choose_us_section.update')->middleware('can:edit_why_choose_us');

// services blog section
Route::get('services-blogs', [ServiceController::class, 'index'])->name('services_blog.index')->middleware('can:view_services_blog');
Route::get('services-blog/create', [ServiceController::class, 'create'])->name('services_blog.add')->middleware('can:add_services_blog');
Route::post('services-blog/store', [ServiceController::class, 'store'])->name('services_blog.store')->middleware('can:add_services_blog');
Route::get('services-blog/show/{service}', [ServiceController::class, 'show'])->name('services_blog.show')->middleware('can:view_services_blog');
Route::get('services-blog/edit/{service}', [ServiceController::class, 'edit'])->name('services_blog.edit')->middleware('can:edit_services_blog');
Route::post('services-blog/update/{service}', [ServiceController::class, 'update'])->name('services_blog.update')->middleware('can:edit_services_blog');
Route::get('services-blog/delete/{service}', [ServiceController::class, 'destroy'])->name('services_blog.delete')->middleware('can:delete_services_blog');

// how we work steps section
Route::get('how-we-work-steps-section', [HowWeWorkStepController::class, 'index'])->name('how_we_work_step.index')->middleware('can:view_how_we_work_step');
Route::get('how-we-work-step/create', [HowWeWorkStepController::class, 'create'])->name('how_we_work_step.add')->middleware('can:add_how_we_work_step');
Route::post('how-we-work-step/store', [HowWeWorkStepController::class, 'store'])->name('how_we_work_step.store')->middleware('can:add_how_we_work_step');
Route::get('how-we-work-step/show/{howWeWork_step}', [HowWeWorkStepController::class, 'show'])->name('how_we_work_step.show')->middleware('can:view_how_we_work_step');
Route::get('how-we-work-step/edit/{howWeWork_step}', [HowWeWorkStepController::class, 'edit'])->name('how_we_work_step.edit')->middleware('can:edit_how_we_work_step');
Route::post('how-we-work-step/update/{howWeWork_step}', [HowWeWorkStepController::class, 'update'])->name('how_we_work_step.update')->middleware('can:edit_how_we_work_step');
Route::get('how-we-work-step/delete/{howWeWork_step}', [HowWeWorkStepController::class, 'destroy'])->name('how_we_work_step.delete')->middleware('can:delete_how_we_work_step');
Route::post('how-we-work-step/update-order', [HowWeWorkStepController::class, 'updateOrder'])->name('how_we_work_step.update_order')->middleware('can:edit_how_we_work_step');

// testimonials section
Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonial.index')->middleware('can:view_testimonial');
Route::get('testimonials/create', [TestimonialController::class, 'create'])->name('testimonial.add')->middleware('can:add_testimonial');
Route::post('testimonials/store', [TestimonialController::class, 'store'])->name('testimonial.store')->middleware('can:add_testimonial');
Route::get('testimonials/show/{testimonial}', [TestimonialController::class, 'show'])->name('testimonial.show')->middleware('can:view_testimonial');
Route::get('testimonials/edit/{testimonial}', [TestimonialController::class, 'edit'])->name('testimonial.edit')->middleware('can:edit_testimonial');
Route::post('testimonials/update/{testimonial}', [TestimonialController::class, 'update'])->name('testimonial.update')->middleware('can:edit_testimonial');
Route::get('testimonials/delete/{testimonial}', [TestimonialController::class, 'destroy'])->name('testimonial.delete')->middleware('can:delete_testimonial');

// tags section
Route::get('tags', [TagController::class, 'index'])->name('tag.index')->middleware('can:view_tag');
Route::get('tags/create', [TagController::class, 'create'])->name('tag.add')->middleware('can:add_tag');
Route::post('tags/store', [TagController::class, 'store'])->name('tag.store')->middleware('can:add_tag');
Route::get('tags/show/{tag}', [TagController::class, 'show'])->name('tag.show')->middleware('can:view_tag');
Route::get('tags/edit/{tag}', [TagController::class, 'edit'])->name('tag.edit')->middleware('can:edit_tag');
Route::post('tags/update/{tag}', [TagController::class, 'update'])->name('tag.update')->middleware('can:edit_tag');
Route::get('tags/delete/{tag}', [TagController::class, 'destroy'])->name('tag.delete')->middleware('can:delete_tag');

// blogs section
Route::get('blogs', [BlogController::class, 'index'])->name('blog.index')->middleware('can:view_blog');
Route::get('blogs/create', [BlogController::class, 'create'])->name('blog.add')->middleware('can:add_blog');
Route::post('blogs/store', [BlogController::class, 'store'])->name('blog.store')->middleware('can:add_blog');
Route::get('blogs/show/{blog}', [BlogController::class, 'show'])->name('blog.show')->middleware('can:view_blog');
Route::get('blogs/edit/{blog}', [BlogController::class, 'edit'])->name('blog.edit')->middleware('can:edit_blog');
Route::post('blogs/update/{blog}', [BlogController::class, 'update'])->name('blog.update')->middleware('can:edit_blog');
Route::get('blogs/delete/{blog}', [BlogController::class, 'destroy'])->name('blog.delete')->middleware('can:delete_blog');

// organization routes
Route::get('organization', [OrganizationController::class, 'organization'])->name('organization.index')->middleware('can:view_organization');
Route::get('organization/edit{organization}', [OrganizationController::class, 'organizationEdit'])->name('admin.organization.edit')->middleware('can:edit_organization');
Route::post('organization/{organization}/update', [OrganizationController::class, 'organizationUpdate'])->name('admin.organization.update')->middleware('can:edit_organization');

// contact routes
Route::get('contact', [ContactController::class, 'index'])->name('contact.index')->middleware('can:view_contact');
Route::get('contact/show/{contact}', [ContactController::class, 'show'])->name('contact.show')->middleware('can:view_contact');

// publication routes
Route::get('publications', [PublicationController::class, 'index'])->name('publication.index')->middleware('can:view_publication');
Route::get('publications/create', [PublicationController::class, 'create'])->name('publication.add')->middleware('can:add_publication');
Route::post('publications/store', [PublicationController::class, 'store'])->name('publication.store')->middleware('can:add_publication');
Route::get('publications/show/{publication}', [PublicationController::class, 'show'])->name('publication.show')->middleware('can:view_publication');
Route::get('publications/edit/{publication}', [PublicationController::class, 'edit'])->name('publication.edit')->middleware('can:edit_publication');
Route::post('publications/update/{publication}', [PublicationController::class, 'update'])->name('publication.update')->middleware('can:edit_publication');
Route::get('publications/delete/{publication}', [PublicationController::class, 'destroy'])->name('publication.delete')->middleware('can:delete_publication');

// report routes
Route::get('reports', [ReportController::class, 'index'])->name('report.index')->middleware('can:view_report');
Route::get('reports/create', [ReportController::class, 'create'])->name('report.add')->middleware('can:add_report');
Route::post('reports/store', [ReportController::class, 'store'])->name('report.store')->middleware('can:add_report');
Route::get('reports/show/{report}', [ReportController::class, 'show'])->name('report.show')->middleware('can:view_report');
Route::get('reports/edit/{report}', [ReportController::class, 'edit'])->name('report.edit')->middleware('can:edit_report');
Route::post('reports/update/{report}', [ReportController::class, 'update'])->name('report.update')->middleware('can:edit_report');
Route::get('reports/delete/{report}', [ReportController::class, 'destroy'])->name('report.delete')->middleware('can:delete_report');

// resource category routes
Route::get('resource-categories', [ResourceCategoryController::class, 'index'])->name('resource-category.index')->middleware('can:view_resource_category');
Route::get('resource-categories/create', [ResourceCategoryController::class, 'create'])->name('resource-category.create')->middleware('can:add_resource_category');
Route::post('resource-categories/store', [ResourceCategoryController::class, 'store'])->name('resource-category.store')->middleware('can:add_resource_category');
Route::get('resource-categories/show/{resource_category}', [ResourceCategoryController::class, 'show'])->name('resource-category.show')->middleware('can:view_resource_category');
Route::get('resource-categories/edit/{resource_category}', [ResourceCategoryController::class, 'edit'])->name('resource-category.edit')->middleware('can:edit_resource_category');
Route::post('resource-categories/update/{resource_category}', [ResourceCategoryController::class, 'update'])->name('resource-category.update')->middleware('can:edit_resource_category');
Route::get('resource-categories/delete/{resource_category}', [ResourceCategoryController::class, 'destroy'])->name('resource-category.delete')->middleware('can:delete_resource_category');

// resource routes
Route::get('resources', [ResourceController::class, 'index'])->name('resource.index')->middleware('can:view_resource');
Route::get('resources/create', [ResourceController::class, 'create'])->name('resource.create')->middleware('can:add_resource');
Route::post('resources/store', [ResourceController::class, 'store'])->name('resource.store')->middleware('can:add_resource');
Route::get('resources/show/{resource}', [ResourceController::class, 'show'])->name('resource.show')->middleware('can:view_resource');
Route::get('resources/edit/{resource}', [ResourceController::class, 'edit'])->name('resource.edit')->middleware('can:edit_resource');
Route::post('resources/update/{resource}', [ResourceController::class, 'update'])->name('resource.update')->middleware('can:edit_resource');
Route::get('resources/delete/{resource}', [ResourceController::class, 'destroy'])->name('resource.delete')->middleware('can:delete_resource');

// theraphy types routes
Route::get('theraphy-types', [TheraphyTypeController::class, 'index'])->name('theraphy-type.index')->middleware('can:view_theraphy_type');
Route::get('theraphy-types/create', [TheraphyTypeController::class, 'create'])->name('theraphy-type.create')->middleware('can:add_theraphy_type');
Route::post('theraphy-types/store', [TheraphyTypeController::class, 'store'])->name('theraphy-type.store')->middleware('can:add_theraphy_type');
Route::get('theraphy-types/show/{theraphy_type}', [TheraphyTypeController::class, 'show'])->name('theraphy-type.show')->middleware('can:view_theraphy_type');
Route::get('theraphy-types/edit/{theraphy_type}', [TheraphyTypeController::class, 'edit'])->name('theraphy-type.edit')->middleware('can:edit_theraphy_type');
Route::post('theraphy-types/update/{theraphy_type}', [TheraphyTypeController::class, 'update'])->name('theraphy-type.update')->middleware('can:edit_theraphy_type');
Route::get('theraphy-types/delete/{theraphy_type}', [TheraphyTypeController::class, 'destroy'])->name('theraphy-type.delete')->middleware('can:delete_theraphy_type');
Route::get('theraphy-types/change-status/{id}', [TheraphyTypeController::class, 'changeStatus'])->name('theraphy-type.change-status')->middleware('can:edit_theraphy_type');

// questionary routes
Route::get('funnel-categories', [FunnelCategoryController::class, 'index'])->name('funnel-category.index')->middleware('can:view_questionary');
Route::get('questionaries', [QuestionaryController::class, 'index'])->name('questionary.index')->middleware('can:view_questionary');
Route::post('questionaries/update', [QuestionaryController::class, 'update'])->name('questionary.update')->middleware('can:edit_questionary');

// booking routes
Route::get('bookings', [BookingController::class, 'index'])->name('booking.index')->middleware('can:view_booking');
Route::get('bookings/show/{booking}', [BookingController::class, 'show'])->name('booking.show')->middleware('can:view_booking');
Route::get('bookings/delete/{booking}', [BookingController::class, 'destroy'])->name('booking.delete')->middleware('can:delete_booking');

// department routes
Route::get('departments', [DepartmentController::class, 'index'])->name('department.index')->middleware('can:view_department');
Route::get('departments/create', [DepartmentController::class, 'create'])->name('department.create')->middleware('can:add_department');
Route::post('departments/store', [DepartmentController::class, 'store'])->name('department.store')->middleware('can:add_department');
Route::get('departments/show/{department}', [DepartmentController::class, 'show'])->name('department.show')->middleware('can:view_department');
Route::get('departments/edit/{department}', [DepartmentController::class, 'edit'])->name('department.edit')->middleware('can:edit_department');
Route::post('departments/update/{department}', [DepartmentController::class, 'update'])->name('department.update')->middleware('can:edit_department');
Route::get('departments/delete/{department}', [DepartmentController::class, 'destroy'])->name('department.delete')->middleware('can:delete_department');

// team routes
Route::get('teams', [TeamController::class, 'index'])->name('team.index')->middleware('can:view_team');
Route::get('teams/create', [TeamController::class, 'create'])->name('team.create')->middleware('can:add_team');
Route::post('teams/store', [TeamController::class, 'store'])->name('team.store')->middleware('can:add_team');
Route::get('teams/show/{team}', [TeamController::class, 'show'])->name('team.show')->middleware('can:view_team');
Route::get('teams/edit/{team}', [TeamController::class, 'edit'])->name('team.edit')->middleware('can:edit_team');
Route::post('teams/update/{team}', [TeamController::class, 'update'])->name('team.update')->middleware('can:edit_team');
Route::get('teams/delete/{team}', [TeamController::class, 'destroy'])->name('team.delete')->middleware('can:delete_team');

// qualified therapist routes
Route::get('qualified-therapists-content', [QualifiedTherapyController::class, 'index'])->name('qualified-therapist.index')->middleware('can:view_qualified_therapist');
Route::post('qualified-therapists-content/update/{qualifiedTherapy}', [QualifiedTherapyController::class, 'update'])->name('qualified-therapist.update')->middleware('can:edit_qualified_therapist');

// excel export
Route::get('bookings-excel-export', [BookingController::class, 'export'])->name('booking.export')->middleware('can:export_booking');

// notice routes
Route::get('notices', [NoticeController::class, 'index'])->name('notice.index')->middleware('can:view_notice');
Route::get('notice/create', [NoticeController::class, 'create'])->name('notice.create')->middleware('can:add_notice');
Route::post('notices/store', [NoticeController::class, 'store'])->name('notice.store')->middleware('can:add_notice');
Route::get('notices/show/{notice}', [NoticeController::class, 'show'])->name('notice.show')->middleware('can:view_notice');
Route::get('notices/edit/{notice}', [NoticeController::class, 'edit'])->name('notice.edit')->middleware('can:edit_notice');
Route::post('notices/update/{notice}', [NoticeController::class, 'update'])->name('notice.update')->middleware('can:edit_notice');
Route::get('notices/delete/{notice}', [NoticeController::class, 'destroy'])->name('notice.delete')->middleware('can:delete_notice');
Route::get('notices/change-status/{id}', [NoticeController::class, 'changeStatus'])->name('notice.change-status')->middleware('can:edit_notice');

// email configuration routes
Route::get('email-configuration', [EmailConfigurationController::class, 'index'])->name('email-configuration.index')->middleware('can:view_email_configuration');
Route::post('email-configuration/update/{emailConfiguration}', [EmailConfigurationController::class, 'update'])->name('email-configuration.update')->middleware('can:edit_email_configuration');

// album routes
Route::get('albums', [AlbumController::class, 'index'])->name('album.index')->middleware('can:view_album');
Route::get('albums/create', [AlbumController::class, 'create'])->name('album.create')->middleware('can:add_album');
Route::post('albums/store', [AlbumController::class, 'store'])->name('album.store')->middleware('can:add_album');
Route::get('albums/show/{album}', [AlbumController::class, 'show'])->name('album.show')->middleware('can:view_album');
Route::get('albums/edit/{album}', [AlbumController::class, 'edit'])->name('album.edit')->middleware('can:edit_album');
Route::post('albums/update/{album}', [AlbumController::class, 'update'])->name('album.update')->middleware('can:edit_album');
Route::get('albums/delete/{album}', [AlbumController::class, 'destroy'])->name('album.delete')->middleware('can:delete_album');

// gallery routes
Route::get('galleries', [GalleryController::class, 'index'])->name('gallery.index')->middleware('can:view_gallery');
Route::get('galleries/create', [GalleryController::class, 'create'])->name('gallery.create')->middleware('can:add_gallery');
Route::post('galleries/store', [GalleryController::class, 'store'])->name('gallery.store')->middleware('can:add_gallery');
Route::get('galleries/show/{gallery}', [GalleryController::class, 'show'])->name('gallery.show')->middleware('can:view_gallery');
Route::get('galleries/delete/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.delete')->middleware('can:delete_gallery');

// video routes
Route::get('videos', [VideoController::class, 'index'])->name('video.index')->middleware('can:view_video');
Route::get('videos/create', [VideoController::class, 'create'])->name('video.create')->middleware('can:add_video');
Route::post('videos/store', [VideoController::class, 'store'])->name('video.store')->middleware('can:add_video');
Route::get('videos/show/{video}', [VideoController::class, 'show'])->name('video.show')->middleware('can:view_video');
Route::get('videos/delete/{video}', [VideoController::class, 'destroy'])->name('video.delete')->middleware('can:delete_video');

// homepage section info routes
Route::get('homepage-section-info', [HomepageSectionInfoController::class, 'homepageSectionInfo'])->name('homepage-section-info.index')->middleware('can:view_homepage_section_info');
Route::get('homepage-section-info/create', [HomepageSectionInfoController::class, 'create'])->name('homepage-section-info.create')->middleware('can:add_homepage_section_info');
Route::post('homepage-section-info/store', [HomepageSectionInfoController::class, 'store'])->name('homepage-section-info.store')->middleware('can:add_homepage_section_info');
Route::get('homepage-section-info/show/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'show'])->name('homepage-section-info.show')->middleware('can:view_homepage_section_info');
Route::get('homepage-section-info/edit/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'edit'])->name('homepage-section-info.edit')->middleware('can:edit_homepage_section_info');
Route::post('homepage-section-info/update/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'update'])->name('homepage-section-info.update')->middleware('can:edit_homepage_section_info');
Route::get('homepage-section-info/delete/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'destroy'])->name('homepage-section-info.delete')->middleware('can:delete_homepage_section_info');

// quick links routes
Route::get('quick-links', [QuicklinkController::class, 'index'])->name('quick-links.index')->middleware('can:view_quicklink');
Route::get('quick-links/create', [QuicklinkController::class, 'create'])->name('quick-links.create')->middleware('can:add_quicklink');
Route::post('quick-links/store', [QuicklinkController::class, 'store'])->name('quick-links.store')->middleware('can:add_quicklink');
Route::get('quick-links/show/{quicklink}', [QuicklinkController::class, 'show'])->name('quick-links.show')->middleware('can:view_quicklink');
Route::get('quick-links/edit/{quicklink}', [QuicklinkController::class, 'edit'])->name('quick-links.edit')->middleware('can:edit_quicklink');
Route::post('quick-links/update/{quicklink}', [QuicklinkController::class, 'update'])->name('quick-links.update')->middleware('can:edit_quicklink');
Route::get('quick-links/delete/{quicklink}', [QuicklinkController::class, 'destroy'])->name('quick-links.delete')->middleware('can:delete_quicklink');
Route::get('quick-links/change-highlight/{id}', [QuicklinkController::class, 'changeHighlight'])->name('quick-links.change-highlight')->middleware('can:edit_quicklink');

// resource quick links routes
Route::get('resource-quick-links', [ResourceQuickLinkController::class, 'index'])->name('resource-quick-links.index')->middleware('can:view_resource_quicklink');
Route::get('resource-quick-links/create', [ResourceQuickLinkController::class, 'create'])->name('resource-quick-links.create')->middleware('can:add_resource_quicklink');
Route::post('resource-quick-links/store', [ResourceQuickLinkController::class, 'store'])->name('resource-quick-links.store')->middleware('can:add_resource_quicklink');
Route::get('resource-quick-links/show/{resourceQuickLink}', [ResourceQuickLinkController::class, 'show'])->name('resource-quick-links.show')->middleware('can:view_resource_quicklink');
Route::get('resource-quick-links/edit/{resourceQuickLink}', [ResourceQuickLinkController::class, 'edit'])->name('resource-quick-links.edit')->middleware('can:edit_resource_quicklink');
Route::post('resource-quick-links/update/{resourceQuickLink}', [ResourceQuickLinkController::class, 'update'])->name('resource-quick-links.update')->middleware('can:edit_resource_quicklink');
Route::get('resource-quick-links/delete/{resourceQuickLink}', [ResourceQuickLinkController::class, 'destroy'])->name('resource-quick-links.delete')->middleware('can:delete_resource_quicklink');

// become member button customization routes
Route::get('become-member-button', [BecomeMemberController::class, 'index'])->name('become-member-button.index')->middleware('can:view_become_member');
Route::get('become-member-button/edit/{becomeMember}', [BecomeMemberController::class, 'edit'])->name('become-member-button.edit')->middleware('can:edit_become_member');
Route::post('become-member-button/update/{becomeMember}', [BecomeMemberController::class, 'update'])->name('become-member-button.update')->middleware('can:edit_become_member');

// user management routes
Route::get('users', [UserController::class, 'index'])->name('user.index')->middleware('can:view_user');
Route::get('users/create', [UserController::class, 'create'])->name('user.add')->middleware('can:add_user');
Route::post('users/store', [UserController::class, 'store'])->name('user.store')->middleware('can:add_user');
Route::get('users/show/{user}', [UserController::class, 'show'])->name('user.show')->middleware('can:view_user');
Route::get('users/edit/{user}', [UserController::class, 'edit'])->name('user.edit')->middleware('can:edit_user');
Route::post('users/update/{user}', [UserController::class, 'update'])->name('user.update')->middleware('can:edit_user');
Route::get('users/delete/{user}', [UserController::class, 'destroy'])->name('user.delete')->middleware('can:delete_user');

// media
Route::post('upload', [MediaController::class, 'upload'])->name('ckeditor.upload');
