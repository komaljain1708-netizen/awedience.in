document.querySelectorAll('.chips button').forEach(function (chip) {
  chip.addEventListener('click', function () { chip.classList.toggle('selected'); });
});
var refreshButton = document.getElementById('refreshButton');
if (refreshButton) {
  refreshButton.addEventListener('click', function () {
    refreshButton.textContent = 'Refreshing recommendations...';
    window.setTimeout(function () { refreshButton.innerHTML = '<span aria-hidden="true">&#10227;</span> Refresh recommendations (5 left)'; }, 650);
  });
}
