@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Bookings" />
    @component('components.admin.data-table', [
        'values' => $bookings,
        'view_route' => 'booking.show',
        'delete_route' => 'booking.delete',
        'hidden_fields' => [
            'id',
            'report',
            'created_at',
            'updated_at',
        ],
    ])
    @endcomponent
@endsection
