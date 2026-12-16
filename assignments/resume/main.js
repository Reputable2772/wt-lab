$(function () {
  // Mobile menu toggle
  $('.nav-toggle').on('click', function () {
    var open = $('.site-nav').toggleClass('is-open').hasClass('is-open');
    $(this).attr('aria-expanded', String(open));
  });

  // Print button on resume page
  $('#print-resume').on('click', function () {
    window.print();
  });

  // Category filter on projects page
  $('.filter-btn').on('click', function () {
    var tag = $(this).data('filter');
    $('.filter-btn').attr('aria-pressed', 'false');
    $(this).attr('aria-pressed', 'true');

    if (tag === 'all') {
      $('.project-item').show();
    } else {
      $('.project-item').each(function () {
        var tags = String($(this).data('tags') || '').split(',');
        $(this).toggle(tags.indexOf(tag) !== -1);
      });
    }
  });
});
