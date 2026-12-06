@extends('admin.layout.admin-layout')
@section('body')
    <div class="page-header">
        <h3 class="page-title">
            <span class="page-title-icon bg-gradient-primary text-white me-2">
                <i class="mdi mdi-home"></i>
            </span>
            Dashboard
        </h3>
    </div>

    <div class="row">
        @can('view_contact')
            <x-admin.dashboard-card name="Today's Contacts" :count="$contact" color="primary" />
        @endcan
        @can('view_booking')
            <x-admin.dashboard-card viewRoute="booking.index" name="Bookings" :count="$booking" color="success" />
        @endcan
        @can('view_blog')
            <x-admin.dashboard-card name="Blogs" :count="$blog" color="info" />
        @endcan
        @can('view_questionary')
            <x-admin.dashboard-card name="Questionary" :count="$questionary" color="warning" />
        @endcan
    </div>
@endsection
