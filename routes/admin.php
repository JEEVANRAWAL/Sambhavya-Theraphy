<?php

//test routes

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


Route::get('change-password', [AuthController::class, 'showChangePasswordForm'])->name('change.password');
Route::post('update-password', [AuthController::class, 'changePassword'])->name('update.password');

Route::get('dashboard', [DashboardController::class,'index'])->name('dashboard');

// hero section
Route::get('hero-section', [HeroSectionController::class, 'index'])->name('hero_section.index');
Route::post('hero-section/update/{hero_section}', [HeroSectionController::class, 'update'])->name('hero_section.update');

// banner section
Route::get('banner-section', [BannerSectionController::class, 'index'])->name('banner_section.index');
Route::post('banner-section/update/{banner_section}', [BannerSectionController::class,'update'])->name('banner_section.update');

// about section
Route::get('about-section', [AboutController::class, 'index'])->name('about_section.index');
Route::post('about-section/update/{about}', [AboutController::class,'update'])->name('about_section.update');

// why choose us section
Route::get('why-choose-us-section', [WhyChooseUsController::class, 'index'])->name('why_choose_us_section.index');
Route::post('why-choose-us-section/update/{why_choose_us}', [WhyChooseUsController::class,'update'])->name('why_choose_us_section.update');

// services blog section
Route::get('services-blogs', [ServiceController::class, 'index'])->name('services_blog.index');
Route::get('services-blog/create', [ServiceController::class, 'create'])->name('services_blog.add');
Route::post('services-blog/store', [ServiceController::class, 'store'])->name('services_blog.store');
Route::get('services-blog/show/{service}', [ServiceController::class, 'show'])->name('services_blog.show');
Route::get('services-blog/edit/{service}', [ServiceController::class, 'edit'])->name('services_blog.edit');
Route::post('services-blog/update/{service}', [ServiceController::class, 'update'])->name('services_blog.update');
Route::get('services-blog/delete/{service}', [ServiceController::class, 'destroy'])->name('services_blog.delete');

// how we work steps section
Route::get('how-we-work-steps-section', [HowWeWorkStepController::class, 'index'])->name('how_we_work_step.index');
Route::get('how-we-work-step/create', [HowWeWorkStepController::class, 'create'])->name('how_we_work_step.add');
Route::post('how-we-work-step/store', [HowWeWorkStepController::class, 'store'])->name('how_we_work_step.store');
Route::get('how-we-work-step/show/{howWeWork_step}', [HowWeWorkStepController::class, 'show'])->name('how_we_work_step.show');
Route::get('how-we-work-step/edit/{howWeWork_step}', [HowWeWorkStepController::class, 'edit'])->name('how_we_work_step.edit');
Route::post('how-we-work-step/update/{howWeWork_step}', [HowWeWorkStepController::class, 'update'])->name('how_we_work_step.update');
Route::get('how-we-work-step/delete/{howWeWork_step}', [HowWeWorkStepController::class, 'destroy'])->name('how_we_work_step.delete');
Route::post('how-we-work-step/update-order', [HowWeWorkStepController::class, 'updateOrder'])->name('how_we_work_step.update_order');

// testimonials section
Route::get('testimonials', [TestimonialController::class, 'index'])->name('testimonial.index');
Route::get('testimonials/create', [TestimonialController::class,'create'])->name('testimonial.add');
Route::post('testimonials/store', [TestimonialController::class,'store'])->name('testimonial.store');
Route::get('testimonials/show/{testimonial}', [TestimonialController::class,'show'])->name('testimonial.show');
Route::get('testimonials/edit/{testimonial}', [TestimonialController::class,'edit'])->name('testimonial.edit');
Route::post('testimonials/update/{testimonial}', [TestimonialController::class,'update'])->name('testimonial.update');
Route::get('testimonials/delete/{testimonial}', [TestimonialController::class,'destroy'])->name('testimonial.delete');

// tags section
Route::get('tags', [TagController::class, 'index'])->name('tag.index');
Route::get('tags/create', [TagController::class,'create'])->name('tag.add');
Route::post('tags/store', [TagController::class,'store'])->name('tag.store');
Route::get('tags/show/{tag}', [TagController::class,'show'])->name('tag.show');
Route::get('tags/edit/{tag}', [TagController::class,'edit'])->name('tag.edit');
Route::post('tags/update/{tag}', [TagController::class,'update'])->name('tag.update');
Route::get('tags/delete/{tag}', [TagController::class,'destroy'])->name('tag.delete');

// blogs section
Route::get('blogs', [BlogController::class, 'index'])->name('blog.index');
Route::get('blogs/create', [BlogController::class, 'create'])->name('blog.add');
Route::post('blogs/store', [BlogController::class, 'store'])->name('blog.store');
Route::get('blogs/show/{blog}', [BlogController::class, 'show'])->name('blog.show');
Route::get('blogs/edit/{blog}', [BlogController::class, 'edit'])->name('blog.edit');
Route::post('blogs/update/{blog}', [BlogController::class, 'update'])->name('blog.update');
Route::get('blogs/delete/{blog}', [BlogController::class, 'destroy'])->name('blog.delete');

// organization routes
Route::get('organization', [OrganizationController::class, 'organization'])->name('organization.index');
Route::get('organization/edit{organization}', [OrganizationController::class, 'organizationEdit'])->name('admin.organization.edit');
Route::post('organization/{organization}/update', [OrganizationController::class, 'organizationUpdate'])->name('admin.organization.update');

// contact routes
Route::get('contact', [ContactController::class, 'index'])->name('contact.index');
Route::get('contact/show/{contact}', [ContactController::class, 'show'])->name('contact.show');

// publication routes
Route::get('publications', [PublicationController::class, 'index'])->name('publication.index');
Route::get('publications/create', [PublicationController::class, 'create'])->name('publication.add');
Route::post('publications/store', [PublicationController::class, 'store'])->name('publication.store');
Route::get('publications/show/{publication}', [PublicationController::class, 'show'])->name('publication.show');
Route::get('publications/edit/{publication}', [PublicationController::class,'edit'])->name('publication.edit');
Route::post('publications/update/{publication}', [PublicationController::class,'update'])->name('publication.update');
Route::get('publications/delete/{publication}', [PublicationController::class,'destroy'])->name('publication.delete');

// report routes
Route::get('reports', [ReportController::class, 'index'])->name('report.index');
Route::get('reports/create', [ReportController::class, 'create'])->name('report.add');
Route::post('reports/store', [ReportController::class, 'store'])->name('report.store');
Route::get('reports/show/{report}', [ReportController::class, 'show'])->name('report.show');
Route::get('reports/edit/{report}', [ReportController::class,'edit'])->name('report.edit');
Route::post('reports/update/{report}', [ReportController::class,'update'])->name('report.update');
Route::get('reports/delete/{report}', [ReportController::class,'destroy'])->name('report.delete');

// resource category routes
Route::get('resource-categories', [ResourceCategoryController::class, 'index'])->name('resource-category.index');
Route::get('resource-categories/create', [ResourceCategoryController::class, 'create'])->name('resource-category.create');
Route::post('resource-categories/store', [ResourceCategoryController::class, 'store'])->name('resource-category.store');
Route::get('resource-categories/show/{resource_category}', [ResourceCategoryController::class, 'show'])->name('resource-category.show');
Route::get('resource-categories/edit/{resource_category}', [ResourceCategoryController::class, 'edit'])->name('resource-category.edit');
Route::post('resource-categories/update/{resource_category}', [ResourceCategoryController::class, 'update'])->name('resource-category.update');
Route::get('resource-categories/delete/{resource_category}', [ResourceCategoryController::class, 'destroy'])->name('resource-category.delete');

// resource routes
Route::get('resources', [ResourceController::class, 'index'])->name('resource.index');
Route::get('resources/create', [ResourceController::class, 'create'])->name('resource.create');
Route::post('resources/store', [ResourceController::class, 'store'])->name('resource.store');
Route::get('resources/show/{resource}', [ResourceController::class, 'show'])->name('resource.show');
Route::get('resources/edit/{resource}', [ResourceController::class,'edit'])->name('resource.edit');
Route::post('resources/update/{resource}', [ResourceController::class,'update'])->name('resource.update');
Route::get('resources/delete/{resource}', [ResourceController::class,'destroy'])->name('resource.delete');

// theraphy types routes
Route::get('theraphy-types', [TheraphyTypeController::class,'index'])->name('theraphy-type.index');
Route::get('theraphy-types/create', [TheraphyTypeController::class,'create'])->name('theraphy-type.create');
Route::post('theraphy-types/store', [TheraphyTypeController::class,'store'])->name('theraphy-type.store');
Route::get('theraphy-types/show/{theraphy_type}', [TheraphyTypeController::class,'show'])->name('theraphy-type.show');
Route::get('theraphy-types/edit/{theraphy_type}', [TheraphyTypeController::class,'edit'])->name('theraphy-type.edit');
Route::post('theraphy-types/update/{theraphy_type}', [TheraphyTypeController::class,'update'])->name('theraphy-type.update');
Route::get('theraphy-types/delete/{theraphy_type}', [TheraphyTypeController::class,'destroy'])->name('theraphy-type.delete');
Route::get('theraphy-types/change-status/{id}', [TheraphyTypeController::class, 'changeStatus'])->name('theraphy-type.change-status');



// questionary routes
Route::get('funnel-categories', [FunnelCategoryController::class, 'index'])->name('funnel-category.index');
Route::get('questionaries', [QuestionaryController::class, 'index'])->name('questionary.index');
Route::post('questionaries/update', [QuestionaryController::class, 'update'])->name('questionary.update');

// booking routes
Route::get('bookings', [BookingController::class, 'index'])->name('booking.index');
Route::get('bookings/show/{booking}', [BookingController::class, 'show'])->name('booking.show');
Route::get('bookings/delete/{booking}', [BookingController::class, 'destroy'])->name('booking.delete');

// department routes
Route::get('departments', [DepartmentController::class, 'index'])->name('department.index');
Route::get('departments/create', [DepartmentController::class, 'create'])->name('department.create');
Route::post('departments/store', [DepartmentController::class, 'store'])->name('department.store');
Route::get('departments/show/{department}', [DepartmentController::class, 'show'])->name('department.show');
Route::get('departments/edit/{department}', [DepartmentController::class, 'edit'])->name('department.edit');
Route::post('departments/update/{department}', [DepartmentController::class, 'update'])->name('department.update');
Route::get('departments/delete/{department}', [DepartmentController::class, 'destroy'])->name('department.delete');

// team routes
Route::get('teams', [TeamController::class, 'index'])->name('team.index');
Route::get('teams/create', [TeamController::class, 'create'])->name('team.create');
Route::post('teams/store', [TeamController::class, 'store'])->name('team.store');
Route::get('teams/show/{team}', [TeamController::class, 'show'])->name('team.show');
Route::get('teams/edit/{team}', [TeamController::class,'edit'])->name('team.edit');
Route::post('teams/update/{team}', [TeamController::class,'update'])->name('team.update');
Route::get('teams/delete/{team}', [TeamController::class,'destroy'])->name('team.delete');

// qualified therapist routes
Route::get('qualified-therapists-content', [QualifiedTherapyController::class, 'index'])->name('qualified-therapist.index');
Route::post('qualified-therapists-content/update/{qualifiedTherapy}', [QualifiedTherapyController::class, 'update'])->name('qualified-therapist.update');

// excel export
Route::get('bookings-excel-export', [BookingController::class, 'export'])->name('booking.export');

// notice routes
Route::get('notices', [NoticeController::class, 'index'])->name('notice.index');
Route::get('notice/create', [NoticeController::class, 'create'])->name('notice.create');
Route::post('notices/store', [NoticeController::class, 'store'])->name('notice.store');
Route::get('notices/show/{notice}', [NoticeController::class, 'show'])->name('notice.show');
Route::get('notices/edit/{notice}', [NoticeController::class,'edit'])->name('notice.edit');
Route::post('notices/update/{notice}', [NoticeController::class,'update'])->name('notice.update');
Route::get('notices/delete/{notice}', [NoticeController::class,'destroy'])->name('notice.delete');
Route::get('notices/change-status/{id}', [NoticeController::class, 'changeStatus'])->name('notice.change-status');

// email configuration routes
Route::get('email-configuration', [EmailConfigurationController::class, 'index'])->name('email-configuration.index');
Route::post('email-configuration/update/{emailConfiguration}', [EmailConfigurationController::class, 'update'])->name('email-configuration.update');

// album routes
Route::get('albums', [AlbumController::class, 'index'])->name('album.index');
Route::get('albums/create', [AlbumController::class, 'create'])->name('album.create');
Route::post('albums/store', [AlbumController::class, 'store'])->name('album.store');
Route::get('albums/show/{album}', [AlbumController::class, 'show'])->name('album.show');
Route::get('albums/edit/{album}', [AlbumController::class, 'edit'])->name('album.edit');
Route::post('albums/update/{album}', [AlbumController::class, 'update'])->name('album.update');
Route::get('albums/delete/{album}', [AlbumController::class, 'destroy'])->name('album.delete');

// gallery routes
Route::get('galleries', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('galleries/create', [GalleryController::class, 'create'])->name('gallery.create');
Route::post('galleries/store', [GalleryController::class, 'store'])->name('gallery.store');
Route::get('galleries/show/{gallery}', [GalleryController::class, 'show'])->name('gallery.show');
Route::get('galleries/delete/{gallery}', [GalleryController::class, 'destroy'])->name('gallery.delete');

// video routes
Route::get('videos', [VideoController::class, 'index'])->name('video.index');
Route::get('videos/create', [VideoController::class, 'create'])->name('video.create');
Route::post('videos/store', [VideoController::class, 'store'])->name('video.store');
Route::get('videos/show/{video}', [VideoController::class, 'show'])->name('video.show');
Route::get('videos/delete/{video}', [VideoController::class, 'destroy'])->name('video.delete');

// homepage section info routes
Route::get('homepage-section-info', [HomepageSectionInfoController::class, 'homepageSectionInfo'])->name('homepage-section-info.index');
Route::get('homepage-section-info/create', [HomepageSectionInfoController::class, 'create'])->name('homepage-section-info.create');
Route::post('homepage-section-info/store', [HomepageSectionInfoController::class, 'store'])->name('homepage-section-info.store');
Route::get('homepage-section-info/show/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'show'])->name('homepage-section-info.show');
Route::get('homepage-section-info/edit/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'edit'])->name('homepage-section-info.edit');
Route::post('homepage-section-info/update/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'update'])->name('homepage-section-info.update');
Route::get('homepage-section-info/delete/{homepageSectionInfo}', [HomepageSectionInfoController::class, 'destroy'])->name('homepage-section-info.delete');

// quick links routes
Route::get('quick-links', [QuicklinkController::class, 'index'])->name('quick-links.index');
Route::get('quick-links/create', [QuicklinkController::class, 'create'])->name('quick-links.create');
Route::post('quick-links/store', [QuicklinkController::class, 'store'])->name('quick-links.store');
Route::get('quick-links/show/{quicklink}', [QuicklinkController::class, 'show'])->name('quick-links.show');
Route::get('quick-links/edit/{quicklink}', [QuicklinkController::class, 'edit'])->name('quick-links.edit');
Route::post('quick-links/update/{quicklink}', [QuicklinkController::class, 'update'])->name('quick-links.update');
Route::get('quick-links/delete/{quicklink}', [QuicklinkController::class, 'destroy'])->name('quick-links.delete');
Route::get('quick-links/change-highlight/{id}', [QuicklinkController::class, 'changeHighlight'])->name('quick-links.change-highlight');

// resource quick links routes
Route::get('resource-quick-links', [ResourceQuickLinkController::class, 'index'])->name('resource-quick-links.index');
Route::get('resource-quick-links/create', [ResourceQuickLinkController::class, 'create'])->name('resource-quick-links.create');
Route::post('resource-quick-links/store', [ResourceQuickLinkController::class, 'store'])->name('resource-quick-links.store');
Route::get('resource-quick-links/show/{resourceQuickLink}', [ResourceQuickLinkController::class, 'show'])->name('resource-quick-links.show');
Route::get('resource-quick-links/edit/{resourceQuickLink}', [ResourceQuickLinkController::class, 'edit'])->name('resource-quick-links.edit');
Route::post('resource-quick-links/update/{resourceQuickLink}', [ResourceQuickLinkController::class, 'update'])->name('resource-quick-links.update');
Route::get('resource-quick-links/delete/{resourceQuickLink}', [ResourceQuickLinkController::class, 'destroy'])->name('resource-quick-links.delete');

// become member button customization routes
Route::get('become-member-button', [BecomeMemberController::class, 'index'])->name('become-member-button.index');
Route::get('become-member-button/edit/{becomeMember}', [BecomeMemberController::class, 'edit'])->name('become-member-button.edit');
Route::post('become-member-button/update/{becomeMember}', [BecomeMemberController::class, 'update'])->name('become-member-button.update');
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
