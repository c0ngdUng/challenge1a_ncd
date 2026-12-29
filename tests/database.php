<?php

declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    exit(1);
}

require __DIR__ . '/../app/bootstrap.php';

function verify(string $name, bool $condition): void
{
    if (!$condition) {
        throw new RuntimeException('FAIL ' . $name);
    }
    echo 'PASS ' . $name . PHP_EOL;
}

$columns = array_column(all('SHOW COLUMNS FROM challenges'), 'Field');
verify('Challenge schema has no answer or original filename column', $columns === [
    'id', 'teacher_id', 'title', 'hint', 'storage_key', 'created_at',
]);
$progressColumns = array_column(all('SHOW COLUMNS FROM challenge_progress'), 'Field');
verify('Challenge progress stores counts and times without submitted answers', $progressColumns === [
    'challenge_id', 'student_id', 'attempts', 'solved_at',
]);
foreach (all('SELECT * FROM challenges') as $challenge) {
    verify('Challenge uses an opaque directory key: ' . $challenge['id'], (bool) preg_match(
        '~^challenges/[a-f0-9]{32}$~D', $challenge['storage_key']
    ));
    $files = glob(storage_path($challenge['storage_key']) . '/*.txt');
    verify('Challenge keeps exactly one original TXT: ' . $challenge['id'], count($files) === 1);
    $stem = pathinfo($files[0], PATHINFO_FILENAME);
    verify('Challenge filename is absent from stored metadata: ' . $challenge['id'], !str_contains(
        json_encode($challenge, JSON_THROW_ON_ERROR), $stem
    ));
}
foreach (['teacher1', 'teacher2', 'student1', 'student2'] as $username) {
    $user = one('SELECT password_hash FROM users WHERE username = ?', [$username]);
    verify('Required demo password is hashed and correct: ' . $username, $user
        && $user['password_hash'] !== '123456a@A'
        && password_verify('123456a@A', $user['password_hash']));
}
foreach (all('SELECT storage_key, file_size FROM assignments') as $assignment) {
    verify('Assignment metadata matches physical file: ' . $assignment['storage_key'],
        is_file(storage_path($assignment['storage_key']))
        && filesize(storage_path($assignment['storage_key'])) === (int) $assignment['file_size']);
}
$duplicates = all('SELECT assignment_id, student_id FROM submissions GROUP BY assignment_id, student_id HAVING COUNT(*) > 1');
verify('Only one current submission exists per assignment and student', $duplicates === []);
echo 'Database checks passed.' . PHP_EOL;
