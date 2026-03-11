function confirmDelete(id, name) {
  document.getElementById('modalDesc').textContent =
    'Are you sure you want to delete "' + name + '"? This cannot be undone.';
  document.getElementById('confirmDeleteBtn').href = '?delete=' + id;
  document.getElementById('deleteModal').classList.add('open');
}

function closeModal() {
  document.getElementById('deleteModal').classList.remove('open');
}

document.addEventListener('DOMContentLoaded', function() {
  const modal = document.getElementById('deleteModal');
  if (modal) {
    modal.addEventListener('click', function(e) {
      if (e.target === this) closeModal();
    });
  }
  
  const toast = document.querySelector('.toast');
  if (toast) setTimeout(() => toast.style.opacity = '0', 4000);
  
  // Initialize dropzones: elements with class `dropzone`.
  // Expected markup:
  // <label class="dropzone" for="file-input-1">
  //   <input id="file-input-1" type="file" />
  //   <div class="dz-text">Drop files here or click to select</div>
  //   <div class="dz-hint">Supported: .pdf, .jpg</div>
  // </label>
  function setupDropzone(zone) {
    const input = zone.querySelector('input[type=file]');
    const text = zone.querySelector('.dz-text');

    zone.addEventListener('click', (e) => {
      if (input) input.click();
    });

    zone.addEventListener('dragover', (e) => {
      e.preventDefault();
      zone.classList.add('dragover');
    });
    zone.addEventListener('dragleave', (e) => {
      zone.classList.remove('dragover');
    });
    zone.addEventListener('drop', (e) => {
      e.preventDefault();
      zone.classList.remove('dragover');
      const files = e.dataTransfer.files;
      if (input && files && files.length) {
        // put files into input (FileList is readonly; use DataTransfer)
        const dt = new DataTransfer();
        for (let i=0;i<files.length;i++) dt.items.add(files[i]);
        input.files = dt.files;
        if (text) text.textContent = dt.files.length > 1 ? dt.files.length + ' files selected' : dt.files[0].name;
      }
    });

    if (input) {
      input.addEventListener('change', () => {
        if (input.files && input.files.length) {
          text.textContent = input.files.length > 1 ? input.files.length + ' files selected' : input.files[0].name;
        } else {
          text.textContent = 'Drop files here or click to select';
        }
      });
    }
  }

  document.querySelectorAll('.dropzone').forEach(setupDropzone);
});
