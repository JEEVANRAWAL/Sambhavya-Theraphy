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
        <x-admin.dashboard-card name="Today's Contacts" :count="$contact" color="primary" />
        <x-admin.dashboard-card viewRoute="booking.index" name="Bookings" :count="$booking" color="success" />
        <x-admin.dashboard-card name="Blogs" :count="$blog" color="info" />
        <x-admin.dashboard-card name="Questionary" :count="$questionary" color="warning" />
    </div>
@endsection
