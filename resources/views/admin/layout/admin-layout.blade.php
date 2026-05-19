<!DOCTYPE html>
<html lang="en">

<head>
  <!-- Required meta tags -->
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <title>Sambhavya Admin Panel</title>
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
    integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm" crossorigin="anonymous">
  <!-- plugins:css -->
  <link rel="stylesheet" href="{{ asset('admin/vendors/mdi/css/materialdesignicons.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/vendors/ti-icons/css/themify-icons.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/vendors/css/vendor.bundle.base.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/vendors/font-awesome/css/font-awesome.min.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/vendors/bootstrap-datepicker/bootstrap-datepicker.min.css') }}">

  <!-- endinject -->

  <!-- Layout styles -->
  <link rel="stylesheet" href="{{ asset('admin/css/style.css') }}">

  {{-- script ck editor --}}

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"
    integrity="sha256-/JqT3SQfawRcv/BIHPThkBvs0OEvtFFmqPF/lYI/Cxo=" crossorigin="anonymous"></script>

  <script src="https://cdn.jsdelivr.net/npm/sortablejs@latest/Sortable.min.js"></script>

  <link rel="stylesheet" href="{{ asset('admin/css/adminGlobal.css') }}">
  <link rel="stylesheet" href="{{ asset('admin/css/sideNavbar.css') }}">

  <script src="https://code.jquery.com/jquery-3.2.1.slim.min.js"
    integrity="sha384-KJ3o2DKtIkvYIK3UENzmM7KCkRr/rE9/Qpg6aAZGJwFDMVNA/GpGFF93hXpG5KkN" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
    integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q" crossorigin="anonymous"></script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
    integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl" crossorigin="anonymous"></script>

  @stack('css')
</head>

<body>
  <div class="container-scroller">

    <!-- partial:partials/_navbar.html -->
    @include('admin.layout.admin-topbar')
    <!-- partial -->
    <div class="container-fluid page-body-wrapper">
      <!-- partial:partials/_sidebar.html -->
      @include('admin.layout.admin-nav')
      <!-- partial -->
      <div class="main-panel">
        <!-- content-wrapper starts -->
        <div class="content-wrapper">

          @yield('body')

        </div>
        <!-- content-wrapper ends -->

        <!-- partial:partials/_footer.html -->
        {{-- @include('admin.layout.admin-footer') --}}
        <!-- partial -->

      </div>
      <!-- main-panel ends -->
    </div>
    <!-- page-body-wrapper ends -->
  </div>

  {{-- toast --}}
  @if (session()->has('success'))
    <div class="toast-container position-fixed " style="z-index: 11;right:1rem; bottom:1rem;">
      <div class="toast fade  align-items-center text-white bg-success border-0" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            {{ session('success') }}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
            aria-label="Close"></button>
        </div>
      </div>
    </div>
  @endif

  @if (isset($errors) && $errors->any())
    <div class="toast-container position-fixed " style="z-index: 11;right:1rem; bottom:1rem;">
      <div class="toast fade  align-items-center text-white bg-danger border-0" role="alert" aria-live="assertive"
        aria-atomic="true">
        <div class="d-flex">
          <div class="toast-body">
            {{ $errors->first() }}
          </div>
          <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"
            aria-label="Close"></button>
        </div>
      </div>
    </div>
  @endif





  <script>
    document.addEventListener('DOMContentLoaded', function() {
      var toastEl = document.querySelector('.toast');
      if (toastEl) {
        var option = {
          autohide: true,
          delay: 5000 // 5 seconds
        };
        var toast = new bootstrap.Toast(toastEl, option);
        toast.show();
      }
    });
  </script>

  <!-- container-scroller -->
  <!-- plugins:js -->
  <script src="{{ asset('admin/vendors/js/vendor.bundle.base.js') }}"></script>
  <!-- endinject -->
  <!-- Plugin js for this page -->
  <script src="{{ asset('admin/vendors/chart.js/chart.umd.js') }}"></script>
  <script src="{{ asset('admin/vendors/bootstrap-datepicker/bootstrap-datepicker.min.js') }}"></script>
  <!-- End plugin js for this page -->
  <!-- inject:js -->
  <script src="{{ asset('admin/js/off-canvas.js') }}"></script>
  <script src="{{ asset('admin/js/misc.js') }}"></script>
  <script src="{{ asset('admin/js/settings.js') }}"></script>
  <script src="{{ asset('admin/js/todolist.js') }}"></script>
  <script src="{{ asset('admin/js/jquery.cookie.js') }}"></script>
  <script src="{{ asset('admin/js/sideNavBarStateManagement.js') }}"></script>


  <script src="{{ asset('js/admin/ckeditor/ckeditor.js') }}"></script>
  <script>
    var editor_config = {
      toolbar: [{
          name: 'document',
          groups: ['mode', 'document', 'doctools']
        },
        {
          name: 'clipboard',
          groups: ['clipboard', 'undo'],
          items: ['Cut', 'Copy', 'Paste', 'PasteText', 'PasteFromWord', '-', 'Undo', 'Redo']
        },
        {
          name: 'editing',
          groups: ['find', 'selection', 'spellchecker'],
          items: ['Find', 'Replace', '-', 'SelectAll', '-', 'Scayt']
        },
        {
          name: 'basicstyles',
          groups: ['basicstyles', 'cleanup'],
          items: ['Bold', 'Italic', 'Underline', '-', 'RemoveFormat']
        },
        {
          name: 'paragraph',
          groups: ['list', 'indent', 'blocks', 'align', 'bidi'],
          items: ['NumberedList', 'BulletedList', '-', 'Outdent', 'Indent', '-', '-', 'JustifyLeft',
            'JustifyCenter', 'JustifyRight', 'JustifyBlock'
          ]
        },
        {
          name: 'links',
          items: ['Link']
        },
        {
          name: 'insert',
          items: ['Image', 'Table', 'HorizontalRule', 'SpecialChar']
        },
        '/',
        {
          name: 'styles',
          items: ['Styles', 'Format', 'Font', 'FontSize']
        },
        {
          name: 'colors',
          items: ['TextColor']
        }
      ],
      width: '100%', // Set the width to 100%
      filebrowserUploadUrl: "{{ route('ckeditor.upload', ['_token' => csrf_token()]) }}",
      filebrowserUploadMethod: 'post'

    };


    function initCkEditor() {
      const editorElements = document.querySelectorAll('.ckeditor-here');
      editorElements.forEach((element) => {
        if (!element.classList.contains('ckeditor-initialized')) {
          CKEDITOR.replace(element, editor_config);
          element.classList.add('ckeditor-initialized');
        }
      });
    }

    // Call initCkEditor on page load
    document.addEventListener('DOMContentLoaded', () => {
      initCkEditor();
    });

    // Reinitialize CKEditor when new elements are added dynamically
    document.addEventListener('DOMNodeInserted', (event) => {
      if (event.target.classList?.contains('ckeditor-here')) {
        initCkEditor();
      }
    });
  </script>
  @stack('js')

</body>

</html>
