/* Sales page: UI behavior only. Data is rendered by Laravel/Blade into HTML. */
document.addEventListener('DOMContentLoaded', function () {
  var filter = document.getElementById('sales-filter');
  var status = document.getElementById('sales-status-filter');
  [filter, status].forEach(function (el) { if (el) el.removeAttribute('onchange'); });
});