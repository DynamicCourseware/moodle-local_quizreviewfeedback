# Quiz Review Feedback Control

A Moodle local plugin that controls the visibility of quiz review feedback based on the **overall grade of the quiz**.

The plugin allows teachers to specify an overall grade threshold. When the overall quiz grade is below this threshold, feedback is displayed only for fully correct questions. Feedback for partially correct and incorrect questions is hidden.

## Features

- Enable or disable threshold-based feedback control for each quiz.
- Configure an overall grade threshold as a percentage.
- Default threshold for new quizzes: **70%**.
- Default state for new quizzes: **disabled**.
- Preserve all feedback when the overall quiz grade is at or above the threshold.
- When the overall quiz grade is below the threshold:
  - fully correct questions retain their feedback;
  - partially correct questions have their feedback hidden;
  - incorrect questions have their feedback hidden.
- Works with multiple questions on the same page.
- Works with questions distributed over multiple pages.
- Supports English, French, and Spanish.

## Behaviour

The threshold is applied to the **overall quiz grade**, not to the grade of each individual question.

### Overall grade below the threshold

| Question state | Feedback |
|---|---|
| Correct | Displayed |
| Partially correct | Hidden |
| Incorrect | Hidden |

### Overall grade at or above the threshold

| Question state | Feedback |
|---|---|
| Correct | Displayed |
| Partially correct | Displayed |
| Incorrect | Displayed |

The threshold comparison is inclusive at the threshold value.

For example, with a threshold of **80%**:

- Overall grade = 75% → feedback is hidden for partially correct and incorrect questions.
- Overall grade = 80% → all feedback is displayed.
- Overall grade = 90% → all feedback is displayed.

## Configuration

The plugin adds a **Quiz Review Feedback Control** section to the quiz settings.

### Enable threshold

Controls whether the threshold mechanism is active for the quiz.

Default for a new quiz:

**Disabled**

### Hide review feedback below (%)

Specifies the minimum overall quiz percentage required for all feedback to be displayed.

Default for a new quiz:

**70%**

The threshold field is disabled when **Enable threshold** is unchecked.

## Languages

The plugin currently provides language strings for:

- English
- French
- Spanish

Language files:

```text
lang/en/local_quizreviewfeedback.php
lang/fr/local_quizreviewfeedback.php
lang/es/local_quizreviewfeedback.php
```

## Requirements

The current release requires:

- Moodle **5.0 or later**

The Moodle requirement is defined in `version.php`.

## Installation

### Using the Moodle administration interface

1. Download the ZIP package for the desired release.
2. Log in to Moodle as an administrator.
3. Open **Site administration → Plugins → Install plugins**.
4. Upload the ZIP package.
5. Moodle should identify the plugin as a local plugin named `quizreviewfeedback`.
6. Follow Moodle's installation instructions.
7. After installation, configure the plugin in the settings of individual quizzes.

### Manual installation

Alternatively, extract the plugin into:

```text
moodle/local/quizreviewfeedback/
```

The plugin directory must have the following structure:

```text
moodle/
└── local/
    └── quizreviewfeedback/
        ├── classes/
        ├── db/
        ├── lang/
        ├── lib.php
        └── version.php
```

The directory must **not** contain an additional `quizreviewfeedback` directory level.

After copying the files, log in to Moodle as an administrator and allow Moodle to complete the installation or upgrade.

## Updating

Before updating the plugin, make a backup of the current working version.

To update:

1. Download the new release.
2. Replace the existing plugin files with the new version.
3. Log in to Moodle as an administrator.
4. Moodle will detect the new plugin version.
5. Allow Moodle to perform the required upgrade.
6. Purge Moodle caches if requested.
7. Test an existing quiz using the plugin.
8. Test a new quiz if the release changes quiz settings or defaults.

The plugin uses `db/upgrade.php` to perform database upgrades when required.

Existing quiz settings are preserved during the upgrade process.

## Download

Official source repository:

https://github.com/DynamicCourseware/moodle-local_quizreviewfeedback

### Moodle installation package

To install the plugin in Moodle, download:

**`quizreviewfeedback.zip`**

This ZIP is the Moodle installation package and contains the plugin in the directory structure expected by Moodle.

### Source code

GitHub also provides automatically generated source archives:

- **Source code (zip)**
- **Source code (tar.gz)**

These archives are generated automatically from the GitHub release tag and are intended primarily for accessing the source code.

Release packages are available from the repository's **GitHub Releases**.

## Database

The plugin uses the following database table:

```text
quizreviewfeedback
```

The table stores the configuration associated with each quiz:

- `quizid` — the Moodle quiz ID;
- `testoption` — whether threshold-based feedback control is enabled;
- `threshold` — the configured overall grade threshold.

Each quiz has at most one configuration record.

## Technical implementation

The plugin uses the Moodle `core\hook\after_config` hook to identify quiz review pages.

When a quiz attempt is reviewed, the plugin:

1. identifies the quiz attempt;
2. retrieves the corresponding quiz;
3. retrieves the plugin configuration for that quiz;
4. retrieves the attempt's overall grade;
5. retrieves the quiz's maximum grade from Moodle's quiz record;
6. calculates the overall quiz percentage;
7. compares the percentage with the configured threshold;
8. when the overall grade is below the threshold, processes the generated review HTML;
9. identifies the individual quiz questions;
10. determines whether each question is fully correct;
11. preserves feedback for fully correct questions;
12. removes specific feedback, general feedback, and right-answer information from partially correct and incorrect questions.

HTML processing is performed with PHP's:

- `DOMDocument`
- `DOMXPath`

The processing takes place on the generated review page and does not modify the underlying quiz questions or attempt data.

## File structure

```text
moodle-local_quizreviewfeedback/
├── classes/
│   └── hook_callbacks.php
│
├── db/
│   ├── hooks.php
│   ├── install.xml
│   └── upgrade.php
│
├── lang/
│   ├── en/
│   │   └── local_quizreviewfeedback.php
│   ├── es/
│   │   └── local_quizreviewfeedback.php
│   └── fr/
│       └── local_quizreviewfeedback.php
│
├── lib.php
├── README.md
└── version.php
```

## Current release

**Version:** 0.1

**Build:** 2026081106

The current release represents the tested working version of the plugin.

## Testing

The current version has been tested with:

- True/False questions;
- Multiple choice questions;
- multiple questions on the same page;
- questions distributed over multiple pages;
- fully correct questions;
- partially correct questions;
- different overall quiz grades;
- different threshold values;
- threshold values below and above the overall quiz grade;
- the threshold mechanism enabled and disabled.

The tested behaviour confirms that:

- fully correct questions retain their feedback when the overall grade is below the threshold;
- partially correct questions have their feedback hidden when the overall grade is below the threshold;
- incorrect questions have their feedback hidden when the overall grade is below the threshold;
- all feedback remains displayed when the overall grade is at or above the threshold;
- the mechanism works when questions are on the same page or on different pages.

## Backup

Before modifying the plugin, it is recommended to create a backup of the current working version.

The reference backup for this release is:

```text
quizreviewfeedback_version 2026081106
```

Backups should be kept **outside the Moodle installation directory**.

Backup files and development copies should not be included in the GitHub repository.

## License

© 2026 DynamicCourseware.org (Dominique Bauer)

**CC0 1.0 Universal Public Domain — No Copyright**

You may use, copy, modify, and distribute this code for any purpose, including commercial use, without needing permission or giving attribution.

Full license:

[CC0 1.0 Universal — Creative Commons](https://creativecommons.org/publicdomain/zero/1.0/deed.en?utm_source=chatgpt.com)

## Author

**DynamicCourseware.org**  
Dominique Bauer

https://dynamiccourseware.org/
