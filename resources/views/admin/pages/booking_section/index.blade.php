@extends('admin.layout.admin-layout')
@section('body')
  <div class="wrapper" style="display: flex; justify-content: space-between;">
    <x-admin.page-header title="Bookings" />
    @can('export_booking')
      <div class="button" style="background-color: #fff; padding: 10px; border-radius: 5px; cursor: pointer;">
        <a style="text-decoration: none;" href="{{ route('booking.export') }}">Export to Excel</a>
      </div>
    @endcan
  </div>
  @component('components.admin.data-table', [
      'values' => $bookings,
      'canDelete' => 'delete_booking',
      'view_route' => 'booking.show',
      'delete_route' => 'booking.delete',
      'hidden_fields' => ['id', 'report', 'created_at', 'updated_at'],
      'columns' => [
          'booking_type' => 'Booking Type',
      ],
  ])
  @endcomponent
@endsection
