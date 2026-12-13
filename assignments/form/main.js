$(document).ready(function () {
  var $form = $('#registration-form');
  var $formCard = $('#form-card');
  var $profile = $('#profile-card');
  var $notice = $('#form-notice');
  var $cancel = $('#cancel-button');

  function value(id) {
    return ($('#' + id).val() || '').trim();
  }

  function showErrors(errors) {
    $('.error').text('');
    var keys = Object.keys(errors);

    if (!keys.length) {
      $notice.addClass('hidden');
      return;
    }

    $notice.removeClass('hidden');
    keys.forEach(function (key) {
      $('[data-error="' + key + '"]').text(errors[key]);
    });
  }

  function fillProfile() {
    var interests = [];

    $('input[name="interests[]"]:checked').each(function () {
      interests.push($(this).val());
    });

    $('.p-name').text(value('name'));
    $('.p-email').text(value('email'));
    $('.p-phone').text(value('phone'));
    $('.p-college').text(value('college'));
    $('.p-usn').text(value('usn'));
    $('.p-semester').text(value('semester'));
    $('.p-interests').text(interests.join(', '));
    $('.p-experience').text($('input[name="experience"]:checked').val());
    $('.p-reason').text(value('reason'));

    var github = value('github');

    if (github) {
      $('#p-github-link').attr('href', github).text(github).show();
      $('#p-github-empty').hide();
    } else {
      $('#p-github-link').hide();
      $('#p-github-empty').show();
    }
  }

  $form.on('submit', function (event) {
    event.preventDefault();

    var errors = {};
    var email = value('email');
    var phone = value('phone');
    var github = value('github');

    if (!value('name')) errors.name = 'Please enter your full name.';

    if (!email) {
      errors.email = 'Please enter your email address.';
    } else if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      errors.email = 'Enter a valid email address.';
    }

    if (!phone) {
      errors.phone = 'Please enter your phone number.';
    } else if (!/^[0-9+()\-\s]{7,20}$/.test(phone)) {
      errors.phone = 'Enter a valid phone number.';
    }

    if (!value('college')) errors.college = 'Please enter your college name.';
    if (!value('usn')) errors.usn = 'Please enter your USN / Student ID.';
    if (!value('semester')) errors.semester = 'Choose your current semester.';

    if (!$('input[name="interests[]"]:checked').length) {
      errors.interests = 'Choose at least one area of interest.';
    }

    if (!$('input[name="experience"]:checked').length) {
      errors.experience = 'Choose your experience level.';
    }

    if (github && !/^https?:\/\/\S+$/i.test(github)) {
      errors.github = 'Enter a valid URL starting with http:// or https://.';
    }

    if (!value('reason')) errors.reason = 'Tell us why you want to join.';

    showErrors(errors);

    if (Object.keys(errors).length) return;

    fillProfile();
    $formCard.addClass('hidden');
    $profile.removeClass('hidden');
    $cancel.addClass('hidden');
  });

  $('#edit-button').on('click', function () {
    $profile.addClass('hidden');
    $formCard.removeClass('hidden');
    $cancel.removeClass('hidden');
    $('#name').focus();
  });

  $cancel.on('click', function () {
    $formCard.addClass('hidden');
    $profile.removeClass('hidden');
  });

  $form.on('reset', function () {
    $('.error').text('');
    $notice.addClass('hidden');
  });
});
