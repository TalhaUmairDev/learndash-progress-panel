# Course Progress Panel for LearnDash

Place a learner’s current courses on a WordPress dashboard or Elementor page. Each item links to the course and shows a native progress bar with a text percentage.

## Install and use

Install the repository ZIP on a staging site with LearnDash and PHP 7.4+. Activate the plugin and add the following to a Shortcode block or widget.

```text
[tud_course_panel limit="4" hide_completed="yes"]
```

With no attributes the panel shows up to six courses including completed ones. The limit ranges from 1 to 24. Filtering happens before the limit, so a completed course does not take up a slot when hidden.

## Learner privacy

The panel uses the current session. It accepts no learner ID. Exclude the dashboard from shared full-page caches, including CDN caches. Visitors see a sign-in link. Drafts and password-locked courses are skipped. Missing progress is shown as unavailable.

The module uses [LearnDash enrollment](https://developers.learndash.com/function/learndash_user_get_enrolled_courses/) and [course progress](https://developers.learndash.com/function/learndash_course_progress/) functions. It makes no changes to course completion.

## Verification

Run `php tests/run.php` for six checks with simulated WordPress and LearnDash responses. On staging, use two accounts with different enrollments, complete a lesson, compare the percentage with LearnDash and verify that signing out clears the panel.
