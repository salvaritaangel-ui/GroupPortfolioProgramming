
<?php

function e($value) {
    return htmlspecialchars(
        (string)$value,
        ENT_QUOTES,
        'UTF-8'
    );
}

function loadMembers() {

    $file = __DIR__ . '/data/members.json';

    if (!file_exists($file)) {
        return [];
    }

    $content = file_get_contents($file);
    $members = json_decode($content, true);

    return is_array($members) ? $members : [];
}

function saveMembers($members) {

    $folder = __DIR__ . '/data';

    if (!is_dir($folder)) {
        mkdir($folder, 0755, true);
    }

    $file = $folder . '/members.json';

    $content = json_encode(
        $members,
        JSON_PRETTY_PRINT
    );

    if ($content === false) {
        return false;
    }

    return file_put_contents(
        $file,
        $content,
        LOCK_EX
    ) !== false;
}

?>
