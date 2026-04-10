
const addTemplateForm = document.getElementById('addTemplateForm');

function handleFileUpload(event) {
  event.preventDefault();
  event.stopPropagation();
  console.log('handleFileUpload');
  const file = event.target.files[0];
  if (file) {
    const reader = new FileReader();
    reader.onload = function (e) {
      currentImageData = e.target.result;
      document.getElementById('previewImg').src = currentImageData;
      document.getElementById('uploadPlaceholder').classList.add('hidden');
      document.getElementById('imagePreview').classList.remove('hidden');
    };
    reader.readAsDataURL(file);
  }
}

function removeImage(event) {
  event.preventDefault();
  event.stopPropagation();
  currentImageData = null;
  document.getElementById('fileInput').value = '';
  document.getElementById('uploadPlaceholder').classList.remove('hidden');
  document.getElementById('imagePreview').classList.add('hidden');
}

// function deleteTemplate(id) {
//   if (confirm('Are you sure you want to delete this template?')) {
//     templates = templates.filter(t => t.id !== id);
//     renderGallery();
//   }
// }

function previewTemplate(id) {
  const banner = banners.find(t => t.id === id);
  console.log(id);
  if (banner) {
    document.getElementById('modalTitle').textContent = banner.title;
    document.getElementById('modalImage').src = "/storage/" + banner.image_path;
    document.getElementById('modalDescription').textContent = banner.subtitle;
    document.getElementById('modalDate').textContent = 'Created: ' + banner.created_at;
    document.getElementById('previewModal').classList.remove('hidden');
  }
}

function closeModal(event) {
  if (!event || event.target.id === 'previewModal') {
    document.getElementById('previewModal').classList.add('hidden');
  }
}

function toggleVisibility(id) {
  const banner = banners.find(t => t.id === id);
  if (banner) {
    // If trying to set visible, check if we already have 4 visible templates
    if (!banner.status) {
      const visibleCount = banners.filter(t => t.status).length;
      if (visibleCount >= 1) {
        alert(
          'Maximum of 1 banner can be visible on the website at once. Please hide another banner first.');
        location.reload();
        return;
      }
    }

    const newStatus = !banner.status;
    fetch(`banners/update/${id}`, {
      method: 'POST',
      headers: {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content
      },
      body: JSON.stringify({ status: newStatus })
    })
      .then(res => res.json())
      .then(response => {
        banner.status = newStatus;
        location.reload();
      })
      .catch(error => {
        console.error('Error:', error);
        alert('Update failed.');
        location.reload();
      });


  }
}