<?php
$current_page = 'about';

/*
 * Load the team members from the about table (see the about section of database.sql).
 * - Each member's Part 1 and Part 2 contributions are stored one item per line.
 * - The fun facts table is built from the same rows.
 */
require 'settings.php';

/* Turn a text column with one item per line into <li> items. */
function about_items($text)
{
    $out = '';
    foreach (preg_split('/\R/', (string) $text) as $line) {
        $line = trim($line);
        if ($line !== '') {
            $out .= '              <li>' . htmlspecialchars($line, ENT_QUOTES, 'UTF-8') . "</li>\n";
        }
    }
    return $out;
}

/* Escape a value before printing it in the page. */
function about_h($text)
{
    return htmlspecialchars((string) $text, ENT_QUOTES, 'UTF-8');
}

mysqli_report(MYSQLI_REPORT_ERROR | MYSQLI_REPORT_STRICT);
$members = [];
$error   = false;

try {
    $conn = mysqli_connect($host, $user, $pwd, $dbname);
    mysqli_set_charset($conn, 'utf8mb4');
    $result = mysqli_query(
        $conn,
        'SELECT student_id, full_name, part1_work, part2_work, quote_vi, quote_en, dream_job, coding_snack, hometown
         FROM about ORDER BY display_order, full_name'
    );
    $members = mysqli_fetch_all($result, MYSQLI_ASSOC);
    mysqli_free_result($result);
    mysqli_close($conn);
} catch (mysqli_sql_exception $e) {
    error_log($e->getMessage());
    $error = true;
    http_response_code(503);
}
?>
<!DOCTYPE html>
<!--
  about.php - About page for Second Volt, member details loaded from the about table
  Author: Nguyen Tuan Minh (106393324), Group 6 (KMCC), COS10026
  Acknowledgements:
  - Shared header, footer and styles.css conventions by the team (see README.md).
  - Part 2: the about table and the database loading were drafted with help from Claude (Anthropic) and reviewed by the team.
-->
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <meta name="description" content="Meet Group 6, the team behind the Second Volt website.">
  <meta name="keywords" content="Second Volt, about us, Group 6, team members, COS10026">
  <meta name="author" content="Nguyen Tuan Minh - 106393324">
  <title>About Us - Second Volt</title>
  <link rel="stylesheet" href="styles/style.css">

  <!-- Embedded CSS (assignment requirement) -->
  <style>
    .student-id { letter-spacing: 0.06em; }
  </style>
</head>
<body>
<?php include 'header.inc'; ?>

  <main id="main">
    <section class="container hero" aria-labelledby="page-title">
      <h1 id="page-title">About us</h1>
      <!-- Inline CSS (assignment requirement) -->
      <p style="color: var(--muted);">Short intro to Group 6: who we are and what we built.</p>
    </section>

    <!-- Jump links to the sections below -->
    <nav class="container page-jump" aria-label="On this page">
      <ul>
        <li><a href="#group">Our group</a></li>
        <li><a href="#members">Team members</a></li>
        <li><a href="#photo">Group photo</a></li>
        <li><a href="#facts">Fun facts</a></li>
      </ul>
    </nav>

    <section class="container about-section" id="group" aria-labelledby="group-title">
      <h2 id="group-title">Our group</h2>
      <ul class="group-list">
        <li>Group name: Group 6
          <ul>
            <li>Class day: Wednesday</li>
            <li>Class time: 9:00 - 12:00</li>
          </ul>
        </li>
      </ul>
    </section>

    <section class="container about-section" id="members" aria-labelledby="members-title">
      <h2 id="members-title">Team members</h2>
<?php if ($error) { ?>
      <p role="alert">We cannot load the team details right now. Please try again later.</p>
<?php } elseif (count($members) === 0) { ?>
      <p>No team members have been added yet.</p>
<?php } else { ?>
      <dl class="member-list">
<?php foreach ($members as $m) { ?>
        <div class="member">
          <dt><?php echo about_h($m['full_name']); ?> (<span class="student-id"><?php echo about_h($m['student_id']); ?></span>)</dt>
          <dd class="member-work">
            <p class="member-work-title">Project Part 1</p>
            <ul>
<?php echo about_items($m['part1_work']); ?>
            </ul>
          </dd>
          <dd class="member-work">
            <p class="member-work-title">Project Part 2</p>
            <ul>
<?php echo about_items($m['part2_work']); ?>
            </ul>
          </dd>
          <dd class="quote"><q lang="vi"><?php echo about_h($m['quote_vi']); ?></q> (English: <q><?php echo about_h($m['quote_en']); ?></q>)</dd>
        </div>
<?php } ?>
      </dl>
<?php } ?>
    </section>

    <section class="container about-section" id="photo" aria-labelledby="photo-title">
      <h2 id="photo-title">Group photo</h2>
      <figure class="about-figure">
        <img src="images/group.jpg" alt="Team photo" width="800" height="1000">
        <figcaption>Team Photo</figcaption>
      </figure>
    </section>

    <section class="container about-section" id="facts" aria-labelledby="facts-title">
      <h2 id="facts-title">Fun facts</h2>
<?php if (!$error && count($members) > 0) { ?>
      <div class="table-wrap">
        <table class="facts-table">
          <caption>Fun facts about our team</caption>
          <thead>
            <tr>
              <th scope="col">Member</th>
              <th scope="col">Dream job</th>
              <th scope="col">Coding snack</th>
              <th scope="col">Hometown</th>
            </tr>
          </thead>
          <tbody>
<?php foreach ($members as $m) { ?>
            <tr><th scope="row"><?php echo about_h($m['full_name']); ?></th><td><?php echo about_h($m['dream_job']); ?></td><td><?php echo about_h($m['coding_snack']); ?></td><td><?php echo about_h($m['hometown']); ?></td></tr>
<?php } ?>
          </tbody>
        </table>
      </div>
<?php } else { ?>
      <p>Fun facts are not available right now.</p>
<?php } ?>
    </section>
  </main>

<?php include 'footer.inc'; ?>
</body>
</html>
