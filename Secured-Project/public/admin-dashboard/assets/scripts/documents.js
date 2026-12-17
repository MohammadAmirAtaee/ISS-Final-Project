/* Documents page: UI behavior only. Data is rendered by Laravel/Blade into HTML. */
document.addEventListener('DOMContentLoaded', function () {
  var filter = document.getElementById('document-filter');
  if (filter) filter.removeAttribute('onchange');
});