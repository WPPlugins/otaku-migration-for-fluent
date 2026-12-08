<?php

// Built by scripts/build-move.sh from the shared switches: edit those, not this copy.

namespace OtakuMigration\Lib\Forms;

if (!defined('ABSPATH')) {
    exit;
}

/** Thrown in place of the exit at the end of wp_send_json(), so the importer's answer can be read and used. */
class SendJsonStop extends \RuntimeException
{
}
