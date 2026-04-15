@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="How We Work Steps" />
    @component('components.admin.data-table', [
        'values' => $howWeWorkSteps,
        'add_route' => 'how_we_work_step.add',
        'view_route' => 'how_we_work_step.show',
        'edit_route' => 'how_we_work_step.edit',
        'delete_route' => 'how_we_work_step.delete',
        'hidden_fields' => [
            'id',
            'created_at',
            'updated_at',
        ],
    ])
    @endcomponent
@endsection

@push('js')
    <script>
        new Sortable(document.getElementById('sortable-table'), {
            animation: 150,
            onEnd: function (evt) {
                let rows = document.querySelectorAll('#sortable-table tr');

                let order = [];
                rows.forEach((row, index) => {
                    order.push({
                        id: row.dataset.id,
                        order: index + 1
                    });
                });

                $.ajax({
                    url: "{{ route('how_we_work_step.update_order') }}",
                    method: 'POST',
                    data: {
                        _token: "{{ csrf_token() }}",
                        order: order
                    },
                    success: function (response) {
                        window.location.reload();
                    },
                    error: function (xhr) {
                        console.error('Error updating order:', xhr.responseText);
                    }
                })
                // console.log(order);
            }
        });
    </script>
@endpush
