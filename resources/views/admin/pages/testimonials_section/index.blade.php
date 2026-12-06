@extends('admin.layout.admin-layout')
@section('body')
    <x-admin.page-header title="Testimonials" />
    @component('components.admin.data-table', [
        'values' => $testimonials,
        'canAdd' => 'add_testimonial',
        'canEdit' => 'edit_testimonial',
        'canDelete' => 'delete_testimonial',
        'add_route' => 'testimonial.add',
        'view_route' => 'testimonial.show',
        'edit_route' => 'testimonial.edit',
        'delete_route' => 'testimonial.delete',
        'hidden_fields' => [
            'id',
            'description',
            'created_at',
            'updated_at',
        ],
        'custom_render' => [
            'image' => function ($value, $row) {
                return view('components.image-render', ['path' => $value]);
            },
        ],
    ])
    @endcomponent
@endsection
