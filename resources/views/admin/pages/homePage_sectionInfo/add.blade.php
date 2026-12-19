@extends('admin.layout.admin-layout')
@section('body')
  <x-admin.page-header title="Section Info" />

  @isset($homepageSectionInfo)
    <x-admin.card title="Edit Section Info">
      <form action="{{ route('homepage-section-info.update', $homepageSectionInfo->id) }}" method="post">
        @csrf
        <x-admin.input name="title" label="Title" placeholder="Enter Title" :oldvalue="$homepageSectionInfo->title" />
        @if ($homepageSectionInfo->sub_title != null)
          <x-admin.input name="sub_title" label="Sub Title" placeholder="Enter Sub Title" :oldvalue="$homepageSectionInfo->sub_title" />
        @endif
        @if ($homepageSectionInfo->description != null)
          <x-admin.input name="description" label="Description" placeholder="Enter Description" :oldvalue="$homepageSectionInfo->description" />
        @endif
        @if ($homepageSectionInfo->button_text != null)
          <x-admin.input name="button_text" label="Button Text" placeholder="Enter Button Text" :oldvalue="$homepageSectionInfo->button_text" />
        @endif
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </x-admin.card>
  @else
    @if (isset($sections) && count($sections) > 0)
      <x-admin.card title="Add Section Info">

        <form action="{{ route('homepage-section-info.store') }}" class="form-sample mt-4" method="POST">
          @csrf
          <x-admin.custom-input-select name="section_name" label="Select Section" :values="$sections"
            onchange="toggleFields()" />
          <x-admin.input name="title" label="Title" placeholder="Enter Title" />
          <x-admin.input class="conditional-field" name="sub_title" label="Sub Title" placeholder="Enter Sub Title" />
          <x-admin.input class="conditional-field" name="description" label="Description" placeholder="Enter Description" />
          <x-admin.input class="conditional-field" name="button_text" label="Button Text" placeholder="Enter Button Text" />

          <button type="submit" class="btn btn-primary">Add</button>
        </form>
      </x-admin.card>
    @else
      <div class="alert alert-info" role="alert">
        All sections already have information. You cannot add more section info.
      </div>
      <a href="{{ route('homepage-section-info.index') }}" class="btn btn-primary">Back</a>
    @endif
  @endisset
@endsection
@push('js')
  <script>
    function toggleFields() {
      const sectionSelect = document.getElementById('section_name');
      const selectedSection = sectionSelect.value;

      // Hide all fields initially
      document.querySelectorAll('.conditional-field').forEach(field => field.style.display = 'none');

      // Show fields based on selected section
      if (selectedSection == 'about_us') {
        document.getElementById('button_text').style.display = 'block';
        document.getElementById('button_text').parentElement.style.display = 'block';
      } else if (selectedSection == 'why_choose_us') {
        document.getElementById('button_text').style.display = 'block';
        document.getElementById('button_text').parentElement.style.display = 'block';
      } else if (selectedSection == 'what_we_do') {
        document.getElementById('sub_title').style.display = 'block';
        document.getElementById('sub_title').parentElement.style.display = 'block';
        document.getElementById('description').style.display = 'block';
        document.getElementById('description').parentElement.style.display = 'block';
        document.getElementById('button_text').style.display = 'block';
        document.getElementById('button_text').parentElement.style.display = 'block';
      } else if (selectedSection == 'how_we_work') {
        document.getElementById('sub_title').style.display = 'block';
        document.getElementById('sub_title').parentElement.style.display = 'block';
        document.getElementById('description').style.display = 'block';
        document.getElementById('description').parentElement.style.display = 'block';
      } else if (selectedSection == 'testimonials') {
        document.getElementById('sub_title').style.display = 'block';
        document.getElementById('sub_title').parentElement.style.display = 'block';
        document.getElementById('description').style.display = 'block';
        document.getElementById('description').parentElement.style.display = 'block';
      } else if (selectedSection == 'blogs') {
        document.getElementById('sub_title').style.display = 'block';
        document.getElementById('sub_title').parentElement.style.display = 'block';
        document.getElementById('description').style.display = 'block';
        document.getElementById('description').parentElement.style.display = 'block';
      } else if (selectedSection == 'consultation') {
        document.getElementById('sub_title').style.display = 'block';
        document.getElementById('sub_title').parentElement.style.display = 'block';
        document.getElementById('description').style.display = 'block';
        document.getElementById('description').parentElement.style.display = 'block';
        document.getElementById('button_text').style.display = 'block';
        document.getElementById('button_text').parentElement.style.display = 'block';
      }
    }

    document.addEventListener('DOMContentLoaded', function() {
      toggleFields();
    });
  </script>
@endpush
