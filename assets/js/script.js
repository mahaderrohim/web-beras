document.addEventListener('DOMContentLoaded', function () {
  var tombol = document.querySelector('.menu-toggle');
  var menu = document.querySelector('.navbar nav');

  if (tombol && menu) {
    tombol.addEventListener('click', function () {
      menu.classList.toggle('open');
    });
  }
});