@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Booking" />

    <x-admin.table-view :values="$booking" canDelete="delete_booking" delete_route="booking.delete" />
@endsection
