$(function () {
  var $form = $('#registration-form');
  var $notice = $('#form-notice');
  var $submitBtn = $('#submit-button');

  if (!$form.length) {
    return;
  }

  function value(id) {
    return ($('#' + id).val() || '').trim();
  }

  function setFieldError(inputId, errorKey, message) {
    var $err = $('[data-error="' + errorKey + '"]').filter('small');
    var $input = inputId ? $('#' + inputId) : $();

    $err.text(message || '');

    if ($input.length) {
      $input.toggleClass('is-invalid', Boolean(message));
      $input.attr('aria-invalid', message ? 'true' : 'false');
      if (message && $err.attr('id')) {
        $input.attr('aria-describedby', $err.attr('id'));
      } else {
        $input.removeAttr('aria-describedby');
      }
    }

    var anyError = $form.find('small.error').toArray().some(function (el) {
      return $(el).text().trim() !== '';
    });
    if (!anyError) {
      $notice.addClass('hidden');
    }
  }

  function clearErrors() {
    $notice.addClass('hidden');
    $form.find('.is-invalid').removeClass('is-invalid');
    $form.find('input, select, textarea').attr('aria-invalid', 'false').removeAttr('aria-describedby');
    $form.find('small.error').text('');
  }

  $form.on('input change', 'input, select, textarea', function () {
    var $el = $(this);
    var name = $el.attr('name');

    if (name === 'interests[]') {
      if ($('input[name="interests[]"]:checked').length) {
        setFieldError(null, 'interests', '');
      }
      return;
    }

    if (name === 'experience') {
      if ($('input[name="experience"]:checked').length) {
        setFieldError(null, 'experience', '');
      }
      return;
    }

    if ($el.attr('id')) {
      setFieldError($el.attr('id'), $el.attr('id'), '');
    }
  });

  $form.on('submit', function (event) {
    var errors = {};
    var firstInvalidId = null;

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

    clearErrors();

    var keys = Object.keys(errors);
    if (keys.length) {
      event.preventDefault();
      $notice.removeClass('hidden');

      keys.forEach(function (key) {
        var isField = key !== 'interests' && key !== 'experience';
        setFieldError(isField ? key : null, key, errors[key]);
        if (isField && !firstInvalidId) {
          firstInvalidId = key;
        }
      });

      if (firstInvalidId) {
        $('#' + firstInvalidId).focus();
      }
      return;
    }

    // Allow native POST submission to index.php (which sets the cookie and redirects)
    $submitBtn.prop('disabled', true).text('Submitting...');
  });

  $form.on('reset', function () {
    setTimeout(clearErrors, 0);
  });
});
