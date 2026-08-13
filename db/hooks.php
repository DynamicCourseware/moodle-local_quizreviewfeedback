<?php

$callbacks = [
    [
        'hook' => \core\hook\after_config::class,
        'callback' => [
            \local_quizreviewfeedback\hook_callbacks::class,
            'after_config',
        ],
    ],
];