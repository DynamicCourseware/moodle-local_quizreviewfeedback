<?php

namespace local_quizreviewfeedback;

defined('MOODLE_INTERNAL') || die();

class hook_callbacks {

    /**
     * Start output buffering on quiz review pages.
     *
     * @param \core\hook\after_config $hook
     */
    public static function after_config(
        \core\hook\after_config $hook
    ): void {

        global $DB;

        if (!CLI_SCRIPT && !empty($_SERVER['SCRIPT_NAME'])
                && str_ends_with(
                    $_SERVER['SCRIPT_NAME'],
                    '/mod/quiz/review.php'
                )) {

            // Get the attempt ID.
            $attemptid = optional_param(
                'attempt',
                0,
                PARAM_INT
            );

            if (!$attemptid) {
                return;
            }

            // Get the attempt.
            $attempt = $DB->get_record(
                'quiz_attempts',
                ['id' => $attemptid],
                'id, quiz, sumgrades',
                IGNORE_MISSING
            );

            if (!$attempt) {
                return;
            }

            // Get the quiz ID.
            $quizid = (int) $attempt->quiz;

            // Get the plugin settings for this quiz.
            $settings = $DB->get_record(
                'quizreviewfeedback',
                ['quizid' => $quizid],
                '*',
                IGNORE_MISSING
            );

            // If there are no settings, the plugin is not active.
            if (!$settings) {
                return;
            }

            /*
             * Test option controls whether the threshold mechanism
             * is active.
             */
            if (empty($settings->testoption)) {
                return;
            }

            // Get the configured threshold.
            $threshold = isset($settings->threshold)
                ? (float) $settings->threshold
                : 70.0;

            // Get the marks obtained for the whole quiz.
            $sumgrades = (float) $attempt->sumgrades;

            /*
             * Moodle stores the total maximum mark of the quiz
             * in quiz.sumgrades.
             */
            $quiz = $DB->get_record(
                'quiz',
                ['id' => $quizid],
                'id, sumgrades',
                IGNORE_MISSING
            );

            if (!$quiz) {
                return;
            }

            $totalmaxmark = (float) $quiz->sumgrades;

            // Calculate the overall quiz percentage.
            $percentage = 0.0;

            if ($totalmaxmark > 0) {
                $percentage =
                    ($sumgrades / $totalmaxmark) * 100.0;
            }

            /*
             * Determine whether the overall quiz grade is below
             * the configured threshold.
             */
            $belowthreshold = $percentage < $threshold;

            /*
             * Start output buffering.
             */
            ob_start(
                function(string $html) use (
                    $belowthreshold
                ): string {

                    /*
                     * If the overall quiz grade is at or above
                     * the threshold, leave the page unchanged.
                     */
                    if (!$belowthreshold) {
                        return $html;
                    }

                    $dom = new \DOMDocument();

                    libxml_use_internal_errors(true);

                    $dom->loadHTML(
                        '<?xml encoding="UTF-8">' . $html,
                        LIBXML_HTML_NOIMPLIED |
                        LIBXML_HTML_NODEFDTD
                    );

                    $xpath = new \DOMXPath($dom);

                    /*
                     * Find all quiz questions.
                     */
                    $questions = $xpath->query(
                        '//*[contains(
                            concat(
                                " ",
                                normalize-space(@class),
                                " "
                            ),
                            " que "
                        )]'
                    );

                    foreach ($questions as $question) {

                        $classes = trim(
                            $question->getAttribute('class')
                        );

                        $classlist = preg_split(
                            '/\s+/',
                            $classes
                        );

                        /*
                         * A question is considered fully correct
                         * when its outer question div has the
                         * "correct" class.
                         */
                        $isfullycorrect = in_array(
                            'correct',
                            $classlist,
                            true
                        );

                        /*
                         * Correct questions retain all feedback.
                         */
                        if ($isfullycorrect) {
                            continue;
                        }

                        /*
                         * For partially correct and incorrect
                         * questions, remove:
                         *
                         * - specific feedback
                         * - general feedback
                         * - right answer
                         */
                        $feedbacknodes = $xpath->query(
                            './/*[contains(
                                concat(
                                    " ",
                                    normalize-space(@class),
                                    " "
                                ),
                                " specificfeedback "
                            )
                            or
                            contains(
                                concat(
                                    " ",
                                    normalize-space(@class),
                                    " "
                                ),
                                " generalfeedback "
                            )
                            or
                            contains(
                                concat(
                                    " ",
                                    normalize-space(@class),
                                    " "
                                ),
                                " rightanswer "
                            )]',
                            $question
                        );

                        foreach ($feedbacknodes as $node) {

                            if ($node->parentNode) {
                                $node->parentNode->removeChild(
                                    $node
                                );
                            }
                        }
                    }

                    libxml_clear_errors();

                    return $dom->saveHTML();
                }
            );
        }
    }
}