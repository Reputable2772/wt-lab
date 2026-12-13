<?php
$club = 'Tech Club';
$semesters = range(1, 8);
$interests = ['Web Development', 'AI/ML', 'Cybersecurity', 'App Development'];
$levels = ['Beginner', 'Intermediate', 'Advanced'];
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= $club ?> Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="site-header">
    <a class="brand" href="index.php"><?= $club ?></a>
    <span class="tag">Registration</span>
  </header>

  <main>
    <section class="card" id="form-card">
      <p class="eyebrow"><?= $club ?></p>
      <h1>Join the Tech Club</h1>
      <p class="muted">Tell us about yourself. Fields marked * are required.</p>
      <p class="notice hidden" id="form-notice">Please fix the highlighted fields.</p>

      <form id="registration-form" novalidate>
        <fieldset>
          <legend>Personal Information</legend>
          <div class="grid">
            <div class="field full">
              <label for="name">Full Name *</label>
              <input id="name" name="name" type="text" required>
              <small class="error" data-error="name"></small>
            </div>
            <div class="field">
              <label for="email">Email Address *</label>
              <input id="email" name="email" type="email" required>
              <small class="error" data-error="email"></small>
            </div>
            <div class="field">
              <label for="phone">Phone Number *</label>
              <input id="phone" name="phone" type="tel" required>
              <small class="error" data-error="phone"></small>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend>Academic Information</legend>
          <div class="grid">
            <div class="field full">
              <label for="college">College Name *</label>
              <input id="college" name="college" type="text" required>
              <small class="error" data-error="college"></small>
            </div>
            <div class="field">
              <label for="usn">USN / Student ID *</label>
              <input id="usn" name="usn" type="text" required>
              <small class="error" data-error="usn"></small>
            </div>
            <div class="field">
              <label for="semester">Current Semester *</label>
              <select id="semester" name="semester" required>
                <option value="">Select semester</option>
                <?php foreach ($semesters as $sem) : ?>
                <option value="<?= $sem ?>"><?= $sem ?></option>
                <?php endforeach; ?>
              </select>
              <small class="error" data-error="semester"></small>
            </div>
          </div>
        </fieldset>

        <fieldset>
          <legend>Technical Information</legend>
          <div class="field">
            <span class="label">Areas of Interest *</span>
            <div class="options">
              <?php foreach ($interests as $interest) : ?>
              <label class="option"><input type="checkbox" name="interests[]" value="<?= $interest ?>"> <?= $interest ?></label>
              <?php endforeach; ?>
            </div>
            <small class="error" data-error="interests"></small>
          </div>
          <div class="field">
            <span class="label">Programming Experience *</span>
            <div class="options">
              <?php foreach ($levels as $level) : ?>
              <label class="option"><input type="radio" name="experience" value="<?= $level ?>"> <?= $level ?></label>
              <?php endforeach; ?>
            </div>
            <small class="error" data-error="experience"></small>
          </div>
          <div class="field">
            <label for="github">GitHub Profile</label>
            <input id="github" name="github" type="url">
            <small class="error" data-error="github"></small>
          </div>
        </fieldset>

        <fieldset>
          <legend>Additional Information</legend>
          <div class="field">
            <label for="reason">Why do you want to join the club? *</label>
            <textarea id="reason" name="reason" required></textarea>
            <small class="error" data-error="reason"></small>
          </div>
        </fieldset>

        <div class="actions">
          <button class="button" type="submit">Submit</button>
          <button class="button button-secondary" type="reset">Reset</button>
          <button class="button button-secondary hidden" type="button" id="cancel-button">Cancel</button>
        </div>
      </form>
    </section>

    <section class="card hidden" id="profile-card">
      <div class="profile-head">
        <div>
          <p class="eyebrow">Tech Club member</p>
          <h1 class="p-name"></h1>
          <p class="muted"><span class="p-college"></span> &middot; Semester <span class="p-semester"></span></p>
        </div>
        <span class="status">Registered</span>
      </div>

      <div class="profile-grid">
        <section class="profile-section">
          <h2>Personal Details</h2>
          <dl>
            <dt>Full Name</dt><dd class="p-name"></dd>
            <dt>Email</dt><dd class="p-email"></dd>
            <dt>Phone</dt><dd class="p-phone"></dd>
          </dl>
        </section>
        <section class="profile-section">
          <h2>Academic Details</h2>
          <dl>
            <dt>College</dt><dd class="p-college"></dd>
            <dt>USN / Student ID</dt><dd class="p-usn"></dd>
            <dt>Semester</dt><dd class="p-semester"></dd>
          </dl>
        </section>
        <section class="profile-section">
          <h2>Technical Profile</h2>
          <dl>
            <dt>Interests</dt><dd class="p-interests"></dd>
            <dt>Experience</dt><dd class="p-experience"></dd>
            <dt>GitHub</dt>
            <dd><a id="p-github-link" href="#" target="_blank" rel="noopener"></a><span id="p-github-empty">Not provided</span></dd>
          </dl>
        </section>
        <section class="profile-section">
          <h2>Application Details</h2>
          <dl>
            <dt>Why join</dt><dd class="p-reason"></dd>
            <dt>Status</dt><dd><span class="status">Registered</span></dd>
          </dl>
        </section>
      </div>

      <div class="actions">
        <button class="button" type="button" id="edit-button">Edit details</button>
      </div>
    </section>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="main.js"></script>
</body>
</html>
