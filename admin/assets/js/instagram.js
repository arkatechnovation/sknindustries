document.querySelectorAll('.instagram-delete').forEach(function (form) {
  form.addEventListener('submit', function (event) {
    if (!window.confirm('Delete this Instagram post and its cover image? This cannot be undone.')) event.preventDefault();
  });
});
var instagramFile = document.getElementById('cover-image');
if (instagramFile) {
  var instagramObjectUrl;
  var instagramPreview = document.getElementById('cover-preview');
  var instagramOriginalSrc = instagramPreview.getAttribute('src');
  instagramFile.addEventListener('change', function () {
    if (instagramObjectUrl) URL.revokeObjectURL(instagramObjectUrl);
    var file = instagramFile.files[0];
    var error = document.getElementById('upload-error');
    error.textContent = '';
    instagramFile.setCustomValidity('');
    if (!file) {
      if (instagramOriginalSrc) instagramPreview.src = instagramOriginalSrc;
      instagramPreview.hidden = !instagramOriginalSrc;
      return;
    }
    if (!/\.(jpe?g|png|webp)$/i.test(file.name) || !['image/jpeg', 'image/png', 'image/webp'].includes(file.type) || file.size > 10 * 1024 * 1024) {
      error.textContent = 'Choose a JPG, PNG or WEBP image up to 10 MB.';
      instagramFile.setCustomValidity(error.textContent);
      instagramPreview.hidden = true;
      return;
    }
    instagramObjectUrl = URL.createObjectURL(file);
    instagramPreview.src = instagramObjectUrl;
    instagramPreview.hidden = false;
  });
  document.getElementById('instagram-post-form').addEventListener('submit', function () {
    document.getElementById('save-post').disabled = true;
    document.getElementById('upload-status').textContent = 'Uploading and saving… Please wait.';
  });
}
