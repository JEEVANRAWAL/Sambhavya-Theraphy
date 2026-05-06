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
  <x-admin.page-header title="Notice" />

  @isset($notice)
    <x-admin.card title="Edit Notice">
      <form action="{{ route('notice.update', $notice->id) }}" method="post" enctype="multipart/form-data">
        @csrf
        <x-admin.input name="link" label="Link (Optional)" :oldvalue="$notice->link" placeholder="Paste Link" />

        @if ($notice->type === 'text')
          <x-admin.input-textarea :ckeditor="true" name="text" label="Text Notice" :oldvalue="$notice->text" />
        @elseif($notice->type === 'image')
          <x-admin.image-view :imageurl="$notice->image" title="Existing Image" />
          <x-admin.input type="file" name="image" label="Image Notice" />
        @endif
        <button type="submit" class="btn btn-primary">Update</button>
      </form>
    </x-admin.card>
  @else
    <x-admin.card title="Add Notice">

      <form action="{{ route('notice.store') }}" class="form-sample mt-4" method="POST" enctype="multipart/form-data">
        @csrf
        <x-admin.input name="link" label="Link (Optional)" placeholder="Paste Link" />
        <input type="hidden" name="type" value="text">
        <div class="tabs">
          <button type="button" class="tab-btn active" onclick="switchTab('text', this)">
            Text Notice
          </button>
          <button type="button" class="tab-btn" onclick="switchTab('image', this)">
            Image Notice
          </button>
        </div>

        <div id="tab-text" class="tab-content active">
          <x-admin.input-textarea :ckeditor="true" name="text" label="Text Notice" :required="true" />
        </div>

        <div id="tab-image" class="tab-content">
          <x-admin.input type="file" name="image" label="Image Notice" />
        </div>

        <button type="submit" class="btn btn-primary">Add</button>
      </form>
    </x-admin.card>
  @endisset
@endsection

@push('js')
  <script>
    function switchTab(name, btn) {
      document
        .querySelectorAll(".tab-btn")
        .forEach((b) => b.classList.remove("active"));
      document
        .querySelectorAll(".tab-content")
        .forEach((t) => t.classList.remove("active"));

      btn.classList.add("active");

      document.getElementById("tab-" + name).classList.add("active");

      $hiddenInput = document.querySelector("input[name='type']");
      $hiddenInput.value = name;

      $textarea = document.querySelector("textarea[name='text']");
      $imageInput = document.querySelector("input[name='image']");

      if (name == "text") {
        $textarea.setAttribute("required", "required");
        $imageInput.removeAttribute("required");
      } else if (name == "image") {
        $imageInput.setAttribute("required", "required");
        $textarea.removeAttribute("required");
      }

      if (name !== "text") {
        const editor = CKEDITOR.instances['text'];

        if (editor) {
          editor.setData('');
        }
      }
      if (name !== "image") {
        const parent = document.getElementById("tab-image");
        const input = parent.querySelector("input[type='file']");

        if (input) {
          input.value = '';
        }
      }
    }
  </script>
@endpush
