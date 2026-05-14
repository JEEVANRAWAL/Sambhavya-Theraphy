@extends('admin.layout.admin-layout')

@push('css')
  <style>
    .tabs {
      display: flex;
      border-bottom: 0.5px solid var(--color-border-tertiary);
      margin-bottom: 1.25rem;
    }

    .tab-btn {
      flex: 1;
      padding: 10px;
      background: none;
      border: none;
      border-bottom: 2px solid transparent;
      font-size: 14px;
      color: var(--color-text-secondary);
      cursor: pointer;
      text-align: center;
      margin-bottom: -0.5px;
    }

    .tab-btn.active {
      color: #2563eb;
      border-bottom: 2px solid #2563eb;
      font-weight: 500;
    }

    .tab-content {
      display: none;
    }

    .tab-content.active {
      display: block;
    }
  </style>
@endpush

@section('body')
  <x-admin.page-header title="Resource" />

  @isset($resource)
    <x-admin.card title="Edit Resource">
      <form action="{{ route('resource.update', $resource->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        <x-admin.input name="title" label="Title" :oldvalue="$resource->title" placeholder="Enter Title" />
        <x-admin.input-select name="resource__category_id" label="Select Category" :values="$categories" :oldvalue="$resource->resource__category_id" />
        <x-admin.image-view :imageurl="$resource->thumbnail" title="Existing Thumbnail" />
        <x-admin.input type="file" name="thumbnail" label="Choose Thumbnail" />
        @if ($resource->description !== null)
          <x-admin.input-textarea :ckeditor="true" name="description" label="Content" :oldvalue="$resource->description" />
        @endif
        @if ($resource->extra !== null && isset($resource->extra['file']) && $resource->extra['file'] !== null)
          <x-admin.pdf-view :pdfurl="$resource->extra['file']" title="Existing File" />
          <x-admin.input type="file" name="file" label="Choose File" />
        @endif
        @if (
            $resource->extra !== null &&
                isset($resource->extra['images']) &&
                $resource->extra['images'] !== null &&
                is_array($resource->extra['images']) &&
                count($resource->extra['images']) > 0)
          <div class="mx-3 d-flex flex-wrap">
            @foreach ($resource->extra['images'] as $image)
              <div class="mx-3" data-image="{{ $image }}">
                <button type="button" onclick="deleteImage('{{ $image }}')">Delete</button>
                <x-admin.image-view :imageurl="$image" title="Existing Image" />
              </div>
            @endforeach
          </div>
          <input type="hidden" name="deleted_images" id="deleted_images" />
          <x-admin.input type="file" name="images[]" label="Choose Gallery Images" multiple />
        @endif

        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </x-admin.card>
  @else
    <x-admin.card title="Add Resource">

      <form action="{{ route('resource.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
        @csrf
        <x-admin.input name="title" label="Title" placeholder="Enter Title" />
        <x-admin.input-select name="resource__category_id" label="Select Category" :values="$categories" />
        <x-admin.input type="file" name="thumbnail" label="Choose Thumbnail" />

        <div class="tabs">
          <button type="button" class="tab-btn active" onclick="switchTab('detail', this)">
            Detail Page
          </button>
          <button type="button" class="tab-btn" onclick="switchTab('file', this)">File</button>
          <button type="button" class="tab-btn" onclick="switchTab('gallery', this)">
            Gallery
          </button>
        </div>

        <div id="tab-detail" class="tab-content active">
          <x-admin.input-textarea :ckeditor="true" name="description" label="Description" :required="true" />
        </div>

        <div id="tab-file" class="tab-content">
          <x-admin.input type="file" name="file" label="Choose File" />
        </div>

        <div id="tab-gallery" class="tab-content">
          <x-admin.input type="file" name="images[]" label="Choose Gallery Images" multiple />
        </div>

        <button type="submit" class="btn btn-primary">Add</button>
      </form>
    </x-admin.card>
  @endisset
@endsection

@push('js')
  <script>
    let deletedImages = [];
    let deletedImagesInput = document.getElementById('deleted_images');

    function switchTab(name, btn) {
      document
        .querySelectorAll(".tab-btn")
        .forEach((b) => b.classList.remove("active"));
      document
        .querySelectorAll(".tab-content")
        .forEach((t) => t.classList.remove("active"));

      btn.classList.add("active");

      document.getElementById("tab-" + name).classList.add("active");

      $textarea = document.querySelector("textarea[name='description']");
      $fileInput = document.querySelector("input[name='file']");
      $imageInput = document.querySelector("input[name='image']");

      if (name == "detail") {
        $textarea.setAttribute("required", "required");
        $fileInput.removeAttribute("required");
        $imageInput.removeAttribute("required");
      } else if (name == "file") {
        $fileInput.setAttribute("required", "required");
        $textarea.removeAttribute("required");
        $imageInput.removeAttribute("required");
      } else if (name == "gallery") {
        $imageInput.setAttribute("required", "required");
        $textarea.removeAttribute("required");
        $fileInput.removeAttribute("required");
      }

    }

    function deleteImage(image) {

      if (!deletedImages.includes(image)) {
        deletedImages.push(image);
      }

      deletedImagesInput.value = JSON.stringify(deletedImages);

      // Remove preview from UI
      const imageElement = document.querySelector(`[data-image="${image}"]`);

      if (imageElement) {
        imageElement.remove();
      }
    }
  </script>
@endpush
