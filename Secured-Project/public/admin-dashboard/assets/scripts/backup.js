/* BACKUP.JS - UI only. Backup import/export must be implemented by Laravel backend. */
document.addEventListener('DOMContentLoaded', function () {
  var fileInput = document.getElementById('backup-file-input');
  var note = document.getElementById('backup-note');
  if (fileInput && note) {
    fileInput.addEventListener('change', function () {
      note.textContent = this.files.length ? 'فایل برای ارسال به Backend انتخاب شد.' : 'فایلی انتخاب نشده است.';
    });
  }
});
