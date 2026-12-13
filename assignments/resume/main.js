$(function () {
  // Mobile menu toggle.
  $('.nav-toggle').on('click', function () {
    var open = $('.site-nav').toggleClass('is-open').hasClass('is-open');
    $(this).toggleClass('is-open').attr('aria-expanded', open);
  });
});
