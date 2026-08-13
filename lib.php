<?php

defined('MOODLE_INTERNAL') || die();

/**
 * Add Quiz Review Feedback settings to the quiz settings form.
 *
 * @param object $formwrapper
 * @param object $mform
 */
function local_quizreviewfeedback_coursemodule_standard_elements(
    $formwrapper,
    $mform
) {
    global $DB;

    $mform->addElement(
        'header',
        'quizreviewfeedback_test',
        get_string('pluginname', 'local_quizreviewfeedback')
    );

    // Enable threshold.
    $mform->addElement(
        'checkbox',
        'quizreviewfeedback_testoption',
        '',
        get_string('enablethreshold', 'local_quizreviewfeedback')
    );

    // Enable threshold is disabled by default for a new quiz.
    $mform->setDefault(
        'quizreviewfeedback_testoption',
        0
    );

    // Threshold.
    $mform->addElement(
        'text',
        'quizreviewfeedback_threshold',
        get_string('threshold', 'local_quizreviewfeedback')
    );

    $mform->setType(
        'quizreviewfeedback_threshold',
        PARAM_FLOAT
    );

    // Default threshold for a new quiz.
    $mform->setDefault(
        'quizreviewfeedback_threshold',
        70
    );

    // Disable threshold when Enable threshold is not checked.
    $mform->disabledIf(
        'quizreviewfeedback_threshold',
        'quizreviewfeedback_testoption',
        'notchecked'
    );

    $current = $formwrapper->get_current();

    if (!empty($current->id)) {

        $record = $DB->get_record(
            'quizreviewfeedback',
            ['quizid' => $current->id]
        );

        if ($record) {

            $current->quizreviewfeedback_testoption =
                (int) $record->testoption;

            $current->quizreviewfeedback_threshold =
                (float) $record->threshold;

            $formwrapper->set_data($current);
        }
    }
}


/**
 * Save the plugin settings when a course module is added or updated.
 *
 * @param stdClass $data
 * @param stdClass $course
 * @return stdClass
 */
function local_quizreviewfeedback_coursemodule_edit_post_actions(
    $data,
    $course
) {
    global $DB;

    if (empty($data->instance)) {
        return $data;
    }

    // Enable threshold.
    $testoption = !empty(
        $data->quizreviewfeedback_testoption
    ) ? 1 : 0;

    // Threshold.
    $threshold = isset(
        $data->quizreviewfeedback_threshold
    ) ? (float) $data->quizreviewfeedback_threshold : 70.0;

    $record = $DB->get_record(
        'quizreviewfeedback',
        ['quizid' => $data->instance]
    );

    if ($record) {

        $record->testoption = $testoption;
        $record->threshold = $threshold;

        $DB->update_record(
            'quizreviewfeedback',
            $record
        );

    } else {

        $record = new stdClass();

        $record->quizid = $data->instance;
        $record->testoption = $testoption;
        $record->threshold = $threshold;

        $DB->insert_record(
            'quizreviewfeedback',
            $record
        );
    }

    return $data;
}