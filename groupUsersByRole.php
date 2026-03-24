<?php

declare(strict_types=1);

function groupUsersByRole(array $users): array
{
    $result = [];

    foreach ($users as $user) {
        if (!isset($user['name'], $user['role'])) {
            continue;
        }

        $name = (string) $user['name'];
        $role = (string) $user['role'];

        if (!isset($result[$role])) {
            $result[$role] = [];
        }

        $result[$role][] = $name;
    }

    return $result;
}

const MAX_USERS = 10;

$count = (int) readline("Сколько пользователей (макс. " . MAX_USERS . ")? ");
if ($count < 0) {
    $count = 0;
}
if ($count > MAX_USERS) {
    $count = MAX_USERS;
}

$users = [];

for ($i = 0; $i < $count; $i++) {
    $name = trim(readline("Имя #" . ($i + 1) . ": "));
    $role = trim(readline("Роль #" . ($i + 1) . ": "));

    $users[] = ['name' => $name, 'role' => $role];
}

$grouped = groupUsersByRole($users);
echo "admin: " . implode(', ', $grouped['admin'] ?? []) . PHP_EOL;
echo "user: " . implode(', ', $grouped['user'] ?? []) . PHP_EOL;
