<?php

defined('MOODLE_INTERNAL') || die();

function xmldb_local_quizreviewfeedback_upgrade($oldversion) {

    global $DB;

    $dbman = $DB->get_manager();

    if ($oldversion < 2026081104) {

        // Define table quizreviewfeedback.
        $table = new xmldb_table('quizreviewfeedback');

        // Define fields.
        $table->add_field(
            'id',
            XMLDB_TYPE_INTEGER,
            '10',
            null,
            XMLDB_NOTNULL,
            XMLDB_SEQUENCE,
            null
        );

        $table->add_field(
            'quizid',
            XMLDB_TYPE_INTEGER,
            '10',
            null,
            XMLDB_NOTNULL,
            null,
            null
        );

        $table->add_field(
            'testoption',
            XMLDB_TYPE_INTEGER,
            '1',
            null,
            XMLDB_NOTNULL,
            null,
            '1'
        );

        // Define keys.
        $table->add_key(
            'primary',
            XMLDB_KEY_PRIMARY,
            ['id']
        );

        $table->add_key(
            'quizid',
            XMLDB_KEY_UNIQUE,
            ['quizid']
        );

        // Create table if it does not exist.
        if (!$dbman->table_exists($table)) {
            $dbman->create_table($table);
        }

        upgrade_plugin_savepoint(
            true,
            2026081104,
            'local',
            'quizreviewfeedback'
        );
    }

    if ($oldversion < 2026081105) {

        // Define table quizreviewfeedback.
        $table = new xmldb_table('quizreviewfeedback');

        // Define threshold field.
        $field = new xmldb_field(
            'threshold',
            XMLDB_TYPE_NUMBER,
            '5,2',
            null,
            XMLDB_NOTNULL,
            null,
            '50',
            'testoption'
        );

        // Add threshold field if it does not already exist.
        if (!$dbman->field_exists($table, $field)) {
            $dbman->add_field($table, $field);
        }

        upgrade_plugin_savepoint(
            true,
            2026081105,
            'local',
            'quizreviewfeedback'
        );
    }

    return true;
}