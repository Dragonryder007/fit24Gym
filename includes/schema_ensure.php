<?php
/**
 * Ensures users.regulations_accepted exists for membership + admin acceptance display.
 * When the column is first added, or for existing rows stuck at 0, members who already
 * submitted a signature are marked accepted (current form requires accept before submit).
 */
function fit24_ensure_users_regulations_column(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    $backfillSql = "UPDATE users SET regulations_accepted = 1 WHERE regulations_accepted = 0 AND signature IS NOT NULL AND signature != ''";

    try {
        $pdo->exec('ALTER TABLE users ADD COLUMN regulations_accepted TINYINT(1) NOT NULL DEFAULT 0 AFTER signature');
        $pdo->exec("UPDATE users SET regulations_accepted = 1 WHERE signature IS NOT NULL AND signature != ''");
        return;
    } catch (PDOException $e) {
        $code = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : 0;
        $msg = $e->getMessage();
        $duplicate = $code === 1060 || stripos($msg, 'Duplicate column') !== false;
        if (!$duplicate) {
            return;
        }
    }

    try {
        $pdo->exec($backfillSql);
    } catch (PDOException $e) {
        // Column may still be missing on restricted hosts; users API fallback handles reads
    }
}

/**
 * Ensures users.form_filled_date exists (date the member indicated on the paper-style form).
 */
function fit24_ensure_users_form_filled_date_column(PDO $pdo): void
{
    static $done = false;
    if ($done) {
        return;
    }
    $done = true;

    try {
        $pdo->exec('ALTER TABLE users ADD COLUMN form_filled_date DATE NULL AFTER dob');
    } catch (PDOException $e) {
        $code = isset($e->errorInfo[1]) ? (int) $e->errorInfo[1] : 0;
        $duplicate = $code === 1060 || stripos($e->getMessage(), 'Duplicate column') !== false;
        if (!$duplicate) {
            return;
        }
    }

    try {
        $pdo->exec('UPDATE users SET form_filled_date = DATE(registration_date) WHERE form_filled_date IS NULL AND registration_date IS NOT NULL');
    } catch (PDOException $e) {
    }
}
