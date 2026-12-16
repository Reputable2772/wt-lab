<?php
declare(strict_types=1);

$club = 'Tech Club';
$cookieName = 'techclub_submission';
$semesters = range(1, 8);
$allowedInterests = ['Web Development', 'AI/ML', 'Cybersecurity', 'App Development'];
$allowedLevels = ['Beginner', 'Intermediate', 'Advanced'];

function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

function readSubmissionCookie(string $name): ?array
{
    if (empty($_COOKIE[$name])) {
        return null;
    }
    $decoded = json_decode((string) $_COOKIE[$name], true);
    if (!is_array($decoded) || empty($decoded['name']) || empty($decoded['usn'])) {
        return null;
    }
    return $decoded;
}

function cookieOptions(int $expires): array
{
    return [
        'expires' => $expires,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
    ];
}

$saved = readSubmissionCookie($cookieName);
$errors = [];
$values = [
    'name' => '',
    'email' => '',
    'phone' => '',
    'college' => '',
    'usn' => '',
    'semester' => '',
    'interests' => [],
    'experience' => '',
    'github' => '',
    'reason' => '',
];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = (string) ($_POST['action'] ?? 'submit');

    if ($action === 'clear') {
        setcookie($cookieName, '', cookieOptions(time() - 3600));
        header('Location: index.php?cleared=1', true, 303);
        exit;
    }

    $values['name'] = trim((string) ($_POST['name'] ?? ''));
    $values['email'] = trim((string) ($_POST['email'] ?? ''));
    $values['phone'] = trim((string) ($_POST['phone'] ?? ''));
    $values['college'] = trim((string) ($_POST['college'] ?? ''));
    $values['usn'] = strtoupper(trim((string) ($_POST['usn'] ?? '')));
    $values['semester'] = trim((string) ($_POST['semester'] ?? ''));
    $rawInterests = $_POST['interests'] ?? [];
    if (is_array($rawInterests)) {
        $values['interests'] = array_values(array_intersect($allowedInterests, array_map('strval', $rawInterests)));
    }
    $values['experience'] = trim((string) ($_POST['experience'] ?? ''));
    $values['github'] = trim((string) ($_POST['github'] ?? ''));
    $values['reason'] = trim((string) ($_POST['reason'] ?? ''));

    if ($values['name'] === '') {
        $errors['name'] = 'Please enter your full name.';
    }
    if ($values['email'] === '') {
        $errors['email'] = 'Please enter your email address.';
    } elseif (!filter_var($values['email'], FILTER_VALIDATE_EMAIL)) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if ($values['phone'] === '') {
        $errors['phone'] = 'Please enter your phone number.';
    } elseif (!preg_match('/^[0-9+()\-\s]{7,20}$/', $values['phone'])) {
        $errors['phone'] = 'Enter a valid phone number.';
    }
    if ($values['college'] === '') {
        $errors['college'] = 'Please enter your college name.';
    }
    if ($values['usn'] === '') {
        $errors['usn'] = 'Please enter your USN / Student ID.';
    }
    if ($values['semester'] === '' || !in_array((int) $values['semester'], $semesters, true)) {
        $errors['semester'] = 'Choose your current semester.';
    }
    if (empty($values['interests'])) {
        $errors['interests'] = 'Choose at least one area of interest.';
    }
    if ($values['experience'] === '' || !in_array($values['experience'], $allowedLevels, true)) {
        $errors['experience'] = 'Choose your experience level.';
    }
    if ($values['github'] !== '' && !preg_match('/^https?:\/\/\S+$/i', $values['github'])) {
        $errors['github'] = 'Enter a valid URL starting with http:// or https://.';
    }
    if ($values['reason'] === '') {
        $errors['reason'] = 'Tell us why you want to join.';
    }

    if (empty($errors)) {
        $now = new DateTimeImmutable('now', new DateTimeZone('Asia/Kolkata'));
        $regId = is_array($saved) && !empty($saved['reg_id'])
            ? (string) $saved['reg_id']
            : 'TC-' . strtoupper(substr(hash('sha256', $values['usn'] . microtime(true)), 0, 6));

        $record = array_merge($values, [
            'reg_id' => $regId,
            'submitted_at' => $now->format('d M Y, h:i A T'),
            'status' => 'Submitted',
        ]);

        setcookie(
            $cookieName,
            (string) json_encode($record, JSON_UNESCAPED_SLASHES),
            cookieOptions(time() + 86400 * 7)
        );
        header('Location: index.php?submitted=1', true, 303);
        exit;
    }
}

$isEditing = $saved !== null && ($_GET['edit'] ?? '') === '1' && $_SERVER['REQUEST_METHOD'] !== 'POST';
if ($isEditing) {
    foreach ($values as $key => $_) {
        if (isset($saved[$key])) {
            $values[$key] = $saved[$key];
        }
    }
}

$showReceipt = $saved !== null && !$isEditing && empty($errors) && $_SERVER['REQUEST_METHOD'] !== 'POST';
$justSubmitted = ($_GET['submitted'] ?? '') === '1';
$justCleared = ($_GET['cleared'] ?? '') === '1';
?>
<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title><?= h($club) ?> Registration</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>
  <header class="topbar">
    <div class="container topbar-inner">
      <a class="brand" href="index.php"><?= h($club) ?></a>
      <span class="badge-note">Member Portal</span>
    </div>
  </header>

  <main class="container">
    <?php if ($showReceipt) : ?>
      <section class="sheet" id="status-card" aria-labelledby="receipt-heading">
        <div class="sheet-head">
          <div>
            <p class="eyebrow">Registration Receipt</p>
            <h1 id="receipt-heading"><?= h((string) $saved['name']) ?></h1>
            <p class="subtext">
              <?= h((string) $saved['college']) ?> &middot; Semester <?= h((string) $saved['semester']) ?>
            </p>
          </div>
          <span class="status-pill" role="status">Status: Submitted</span>
        </div>

        <div class="info-banner" role="status">
          <?= $justSubmitted ? 'Application submitted.' : 'Form already submitted.' ?>
          <span class="ref-meta">
            Ref: <code><?= h((string) ($saved['reg_id'] ?? 'TC-SAVED')) ?></code>
            <?php if (!empty($saved['submitted_at'])) : ?>
              &middot; <?= h((string) $saved['submitted_at']) ?>
            <?php endif; ?>
          </span>
        </div>

        <div class="table-wrap" tabindex="0" role="region" aria-label="Submitted registration details">
          <table class="summary-table">
            <tbody>
              <tr>
                <th scope="row">Full Name</th>
                <td><?= h((string) $saved['name']) ?></td>
              </tr>
              <tr>
                <th scope="row">Email Address</th>
                <td><?= h((string) $saved['email']) ?></td>
              </tr>
              <tr>
                <th scope="row">Phone Number</th>
                <td><?= h((string) $saved['phone']) ?></td>
              </tr>
              <tr>
                <th scope="row">College Name</th>
                <td><?= h((string) $saved['college']) ?></td>
              </tr>
              <tr>
                <th scope="row">USN / Student ID</th>
                <td><code><?= h((string) $saved['usn']) ?></code></td>
              </tr>
              <tr>
                <th scope="row">Current Semester</th>
                <td><?= h((string) $saved['semester']) ?></td>
              </tr>
              <tr>
                <th scope="row">Areas of Interest</th>
                <td><?= h(implode(', ', (array) ($saved['interests'] ?? []))) ?></td>
              </tr>
              <tr>
                <th scope="row">Experience Level</th>
                <td><?= h((string) $saved['experience']) ?></td>
              </tr>
              <tr>
                <th scope="row">GitHub Profile</th>
                <td>
                  <?php if (!empty($saved['github'])) : ?>
                    <a href="<?= h((string) $saved['github']) ?>" target="_blank" rel="noopener"><?= h((string) $saved['github']) ?></a>
                  <?php else : ?>
                    <span class="muted">Not provided</span>
                  <?php endif; ?>
                </td>
              </tr>
              <tr>
                <th scope="row">Why Join</th>
                <td class="reason-cell"><?= h((string) $saved['reason']) ?></td>
              </tr>
            </tbody>
          </table>
        </div>

        <div class="actions">
          <a class="button" href="index.php?edit=1">Edit Details</a>
          <form method="post" action="index.php" class="inline-form">
            <input type="hidden" name="action" value="clear">
            <button class="button button-secondary" type="submit">Clear Submission</button>
          </form>
        </div>
      </section>
    <?php else : ?>
      <section class="sheet" id="form-card" aria-labelledby="form-heading">
        <div class="sheet-head">
          <div>
            <p class="eyebrow"><?= h($club) ?></p>
            <h1 id="form-heading">Club Registration Form</h1>
            <p class="subtext">Fields marked <span class="req-mark" aria-hidden="true">*</span> are required.</p>
          </div>
          <span class="status-pill status-draft"><?= $isEditing ? 'Editing Submission' : 'Not Submitted' ?></span>
        </div>

        <?php if ($justCleared) : ?>
          <p class="info-banner" role="status">Previous submission cleared. You can submit a new form below.</p>
        <?php elseif ($isEditing) : ?>
          <p class="info-banner" role="status">Editing your submitted registration.</p>
        <?php endif; ?>

        <p class="notice<?= empty($errors) ? ' hidden' : '' ?>" id="form-notice" role="alert">
          Please fix the highlighted fields before submitting.
        </p>

        <form id="registration-form" method="post" action="index.php" novalidate>
          <fieldset class="group-box">
            <legend>Personal Information</legend>
            <div class="grid">
              <div class="field full">
                <label for="name">Full Name <span class="req-mark" aria-hidden="true">*</span></label>
                <input id="name" name="name" type="text" autocomplete="name" required
                  value="<?= h($values['name']) ?>"
                  class="<?= isset($errors['name']) ? 'is-invalid' : '' ?>"
                  aria-invalid="<?= isset($errors['name']) ? 'true' : 'false' ?>"
                  data-error="err-name">
                <small class="error" id="err-name" data-error="name"><?= h($errors['name'] ?? '') ?></small>
              </div>
              <div class="field">
                <label for="email">Email Address <span class="req-mark" aria-hidden="true">*</span></label>
                <input id="email" name="email" type="email" autocomplete="email"
                  autocorrect="off" autocapitalize="none" spellcheck="false" required
                  value="<?= h($values['email']) ?>"
                  class="<?= isset($errors['email']) ? 'is-invalid' : '' ?>"
                  aria-invalid="<?= isset($errors['email']) ? 'true' : 'false' ?>"
                  data-error="err-email">
                <small class="error" id="err-email" data-error="email"><?= h($errors['email'] ?? '') ?></small>
              </div>
              <div class="field">
                <label for="phone">Phone Number <span class="req-mark" aria-hidden="true">*</span></label>
                <input id="phone" name="phone" type="tel" autocomplete="tel" inputmode="tel" required
                  value="<?= h($values['phone']) ?>"
                  class="<?= isset($errors['phone']) ? 'is-invalid' : '' ?>"
                  aria-invalid="<?= isset($errors['phone']) ? 'true' : 'false' ?>"
                  data-error="err-phone">
                <small class="error" id="err-phone" data-error="phone"><?= h($errors['phone'] ?? '') ?></small>
              </div>
            </div>
          </fieldset>

          <fieldset class="group-box">
            <legend>Academic Information</legend>
            <div class="grid">
              <div class="field full">
                <label for="college">College Name <span class="req-mark" aria-hidden="true">*</span></label>
                <input id="college" name="college" type="text" required
                  value="<?= h($values['college']) ?>"
                  class="<?= isset($errors['college']) ? 'is-invalid' : '' ?>"
                  aria-invalid="<?= isset($errors['college']) ? 'true' : 'false' ?>"
                  data-error="err-college">
                <small class="error" id="err-college" data-error="college"><?= h($errors['college'] ?? '') ?></small>
              </div>
              <div class="field">
                <label for="usn">USN / Student ID <span class="req-mark" aria-hidden="true">*</span></label>
                <input id="usn" name="usn" type="text"
                  autocorrect="off" autocapitalize="characters" spellcheck="false" required
                  value="<?= h($values['usn']) ?>"
                  class="<?= isset($errors['usn']) ? 'is-invalid' : '' ?>"
                  aria-invalid="<?= isset($errors['usn']) ? 'true' : 'false' ?>"
                  data-error="err-usn">
                <small class="error" id="err-usn" data-error="usn"><?= h($errors['usn'] ?? '') ?></small>
              </div>
              <div class="field">
                <label for="semester">Current Semester <span class="req-mark" aria-hidden="true">*</span></label>
                <select id="semester" name="semester" required
                  class="<?= isset($errors['semester']) ? 'is-invalid' : '' ?>"
                  aria-invalid="<?= isset($errors['semester']) ? 'true' : 'false' ?>"
                  data-error="err-semester">
                  <option value="">Select semester</option>
                  <?php foreach ($semesters as $sem) : ?>
                    <option value="<?= $sem ?>"<?= (string) $values['semester'] === (string) $sem ? ' selected' : '' ?>>
                      <?= $sem ?>
                    </option>
                  <?php endforeach; ?>
                </select>
                <small class="error" id="err-semester" data-error="semester"><?= h($errors['semester'] ?? '') ?></small>
              </div>
            </div>
          </fieldset>

          <fieldset class="group-box">
            <legend>Technical Information</legend>
            <div class="field">
              <span class="label">Areas of Interest <span class="req-mark" aria-hidden="true">*</span></span>
              <div class="options">
                <?php foreach ($allowedInterests as $interest) : ?>
                  <label class="option">
                    <input type="checkbox" name="interests[]" value="<?= h($interest) ?>"
                      <?= in_array($interest, (array) $values['interests'], true) ? 'checked' : '' ?>>
                    <span><?= h($interest) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
              <small class="error" id="err-interests" data-error="interests"><?= h($errors['interests'] ?? '') ?></small>
            </div>

            <div class="field">
              <span class="label">Programming Experience <span class="req-mark" aria-hidden="true">*</span></span>
              <div class="options">
                <?php foreach ($allowedLevels as $level) : ?>
                  <label class="option">
                    <input type="radio" name="experience" value="<?= h($level) ?>"
                      <?= $values['experience'] === $level ? 'checked' : '' ?>>
                    <span><?= h($level) ?></span>
                  </label>
                <?php endforeach; ?>
              </div>
              <small class="error" id="err-experience" data-error="experience"><?= h($errors['experience'] ?? '') ?></small>
            </div>

            <div class="field">
              <label for="github">GitHub Profile (optional)</label>
              <input id="github" name="github" type="url" autocomplete="url"
                autocorrect="off" autocapitalize="none" spellcheck="false"
                value="<?= h($values['github']) ?>"
                class="<?= isset($errors['github']) ? 'is-invalid' : '' ?>"
                aria-invalid="<?= isset($errors['github']) ? 'true' : 'false' ?>"
                data-error="err-github">
              <small class="error" id="err-github" data-error="github"><?= h($errors['github'] ?? '') ?></small>
            </div>
          </fieldset>

          <fieldset class="group-box">
            <legend>Additional Information</legend>
            <div class="field">
              <label for="reason">Why do you want to join the club? <span class="req-mark" aria-hidden="true">*</span></label>
              <textarea id="reason" name="reason" rows="4" required
                class="<?= isset($errors['reason']) ? 'is-invalid' : '' ?>"
                aria-invalid="<?= isset($errors['reason']) ? 'true' : 'false' ?>"
                data-error="err-reason"><?= h($values['reason']) ?></textarea>
              <small class="error" id="err-reason" data-error="reason"><?= h($errors['reason'] ?? '') ?></small>
            </div>
          </fieldset>

          <div class="actions">
            <button class="button" type="submit" id="submit-button">Submit Registration</button>
            <button class="button button-secondary" type="reset">Clear Form</button>
            <?php if ($isEditing) : ?>
              <a class="button button-secondary" href="index.php">Cancel</a>
            <?php endif; ?>
          </div>
        </form>
      </section>
    <?php endif; ?>
  </main>

  <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
  <script src="main.js"></script>
</body>
</html>
