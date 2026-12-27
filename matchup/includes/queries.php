<?php
/*
 * queries.php
 * All SQL for interests, members and connections is kept here.
 */

/* ---------- Interests ---------- */

/* Every interest with the number of members who chose it. */
function get_interests(): array
{
    return db()->query(
        'SELECT i.id, i.name, i.category, COUNT(ui.user_id) AS members
         FROM interests i
         LEFT JOIN user_interests ui ON ui.interest_id = i.id
         GROUP BY i.id, i.name, i.category
         ORDER BY i.category, i.name'
    )->fetchAll();
}

/* The interest ids chosen by one user. */
function get_user_interest_ids(int $userId): array
{
    $query = db()->prepare('SELECT interest_id FROM user_interests WHERE user_id = ?');
    $query->execute([$userId]);
    return array_map('intval', $query->fetchAll(PDO::FETCH_COLUMN));
}

/* Replaces a user's interests with a new list. */
function save_user_interests(int $userId, array $interestIds): void
{
    db()->prepare('DELETE FROM user_interests WHERE user_id = ?')->execute([$userId]);
    $insert = db()->prepare('INSERT INTO user_interests (user_id, interest_id) VALUES (?, ?)');
    foreach ($interestIds as $interestId) {
        $insert->execute([$userId, $interestId]);
    }
}

/* ---------- Users ---------- */

function find_user_by_email(string $email): ?array
{
    $query = db()->prepare('SELECT * FROM users WHERE email = ?');
    $query->execute([$email]);
    return $query->fetch() ?: null;
}

/* Saves a new account with its interests and returns the new id. */
function create_user(array $data, array $interestIds): int
{
    db()->beginTransaction(); // both steps are saved, or neither
    try {
        $insert = db()->prepare(
            'INSERT INTO users (full_name, email, password_hash, birth_date, looking_for) VALUES (?, ?, ?, ?, ?)'
        );
        $insert->execute([
            $data['full_name'],
            $data['email'],
            password_hash($data['password'], PASSWORD_DEFAULT),
            $data['birth_date'],
            $data['looking_for'],
        ]);
        $userId = (int) db()->lastInsertId();
        save_user_interests($userId, $interestIds);
        db()->commit();
        return $userId;
    } catch (Throwable $error) {
        db()->rollBack();
        throw $error;
    }
}

/* ---------- Members and matches ---------- */

/*
 * Finds other members, the ones with the most shared interests first.
 * Filters (all optional): interest (id), goal (friends/dating), search (name or city).
 */
function get_members(array $me, array $filters = []): array
{
    $sql = 'SELECT u.id, u.full_name, u.email, u.birth_date, u.city, u.bio, u.looking_for,
                (SELECT COUNT(*)
                 FROM user_interests mine
                 JOIN user_interests theirs ON theirs.interest_id = mine.interest_id
                 WHERE mine.user_id = ? AND theirs.user_id = u.id) AS shared_count,
                EXISTS (SELECT 1 FROM hellos WHERE sender_id = ? AND receiver_id = u.id) AS i_said_hi,
                EXISTS (SELECT 1 FROM hellos WHERE sender_id = u.id AND receiver_id = ?) AS they_said_hi
            FROM users u
            WHERE u.id <> ?';
    $values = [$me['id'], $me['id'], $me['id'], $me['id']];

    if (!empty($filters['interest'])) {
        $sql .= ' AND EXISTS (SELECT 1 FROM user_interests f WHERE f.user_id = u.id AND f.interest_id = ?)';
        $values[] = $filters['interest'];
    }
    if (!empty($filters['goal'])) {
        $sql .= " AND u.looking_for IN (?, 'both')";
        $values[] = $filters['goal'];
    }
    if (!empty($filters['search'])) {
        // % and _ are special in LIKE, so they are escaped first
        $like = '%' . addcslashes($filters['search'], '%_\\') . '%';
        $sql .= ' AND (u.full_name LIKE ? OR u.city LIKE ?)';
        array_push($values, $like, $like);
    }

    $query = db()->prepare($sql . ' ORDER BY shared_count DESC, u.full_name');
    $query->execute($values);

    $myInterests = get_user_interest_ids((int) $me['id']);
    $members = [];
    foreach ($query->fetchAll() as $row) {
        $members[] = build_member($row, $myInterests);
    }
    return $members;
}

/* Turns a database row into the data that a member card needs. */
function build_member(array $row, array $myInterests): array
{
    $query = db()->prepare(
        'SELECT i.id, i.name FROM interests i
         JOIN user_interests ui ON ui.interest_id = i.id
         WHERE ui.user_id = ? ORDER BY i.name'
    );
    $query->execute([$row['id']]);

    $shared = [];
    $other = [];
    foreach ($query->fetchAll() as $interest) {
        if (in_array((int) $interest['id'], $myInterests, true)) {
            $shared[] = $interest['name'];
        } else {
            $other[] = $interest['name'];
        }
    }

    $status = hello_status((bool) $row['i_said_hi'], (bool) $row['they_said_hi']);

    return [
        'id'       => (int) $row['id'],
        'name'     => $row['full_name'],
        'initial'  => mb_strtoupper(mb_substr($row['full_name'], 0, 1)),
        'age'      => age_from($row['birth_date']),
        'city'     => (string) $row['city'],
        'bio'      => (string) $row['bio'],
        'goal'     => $row['looking_for'],
        'goalText' => GOALS[$row['looking_for']],
        'shared'   => $shared,
        'other'    => $other,
        'status'   => $status,
        // the email stays private until both people have said hi
        'email'    => $status === 'connected' ? $row['email'] : '',
    ];
}

/* Two people fit when they want the same thing, or one of them is open to both. */
function goals_fit(string $first, string $second): bool
{
    return $first === $second || $first === 'both' || $second === 'both';
}

/* Members with at least one shared interest and a goal that fits. */
function get_potential_matches(array $me): array
{
    return array_values(array_filter(get_members($me), function (array $member) use ($me): bool {
        return count($member['shared']) > 0 && goals_fit($me['looking_for'], $member['goal']);
    }));
}

/* ---------- Saying hi ---------- */

function hello_status(bool $iSaidHi, bool $theySaidHi): string
{
    if ($iSaidHi && $theySaidHi) {
        return 'connected';
    }
    if ($iSaidHi) {
        return 'sent';
    }
    return $theySaidHi ? 'received' : 'none';
}

/* Says hi to a member, or takes it back if it was already sent. */
function toggle_hello(int $senderId, int $receiverId): void
{
    $delete = db()->prepare('DELETE FROM hellos WHERE sender_id = ? AND receiver_id = ?');
    $delete->execute([$senderId, $receiverId]);
    if ($delete->rowCount() === 0) {
        db()->prepare('INSERT INTO hellos (sender_id, receiver_id) VALUES (?, ?)')->execute([$senderId, $receiverId]);
    }
}
