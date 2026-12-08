<?php

declare(strict_types=1);

class Student extends Model
{
    public function total(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM students')->fetchColumn();
    }

    public function countBySex(string $sex): int
    {
        $stmt = $this->db->prepare('SELECT COUNT(*) FROM students WHERE sex = :sex');
        $stmt->execute(['sex' => $sex]);
        return (int) $stmt->fetchColumn();
    }

    public function recent(int $limit = 5): array
    {
        $limit = max(1, min(20, $limit));
        $stmt = $this->db->prepare('SELECT * FROM students ORDER BY created_at DESC, id DESC LIMIT ' . $limit);
        $stmt->execute();
        return $stmt->fetchAll();
    }

    public function monthlyRegistrations(int $months = 6): array
    {
        $months = max(1, min(12, $months));
        $stmt = $this->db->prepare(
            'SELECT DATE_FORMAT(created_at, "%Y-%m") AS month_key,
                    COUNT(*) AS total
             FROM students
             WHERE created_at >= DATE_SUB(CURDATE(), INTERVAL ' . $months . ' MONTH)
             GROUP BY DATE_FORMAT(created_at, "%Y-%m")
             ORDER BY month_key ASC'
        );
        $stmt->execute();
        $counts = [];
        foreach ($stmt->fetchAll() as $row) {
            $counts[$row['month_key']] = (int) $row['total'];
        }

        $result = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $date = (new DateTimeImmutable('today'))->modify("-{$i} months")->modify('first day of this month');
            $key = $date->format('Y-m');
            $result[] = [
                'label' => $date->format('M'),
                'total' => $counts[$key] ?? 0,
            ];
        }
        return $result;
    }

    public function search(string $search, string $sex, int $page, int $perPage): array
    {
        $page = max(1, $page);
        $perPage = max(1, min(100, $perPage));
        $offset = ($page - 1) * $perPage;
        $conditions = [];
        $params = [];

        if ($search !== '') {
            $conditions[] = '(first_name LIKE :search_first
                              OR middle_name LIKE :search_middle
                              OR last_name LIKE :search_last
                              OR CAST(id AS CHAR) LIKE :search_id)';
            $term = '%' . $search . '%';
            $params['search_first'] = $term;
            $params['search_middle'] = $term;
            $params['search_last'] = $term;
            $params['search_id'] = $term;
        }

        if ($sex === 'Male' || $sex === 'Female') {
            $conditions[] = 'sex = :sex';
            $params['sex'] = $sex;
        }

        $where = $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';

        $countStmt = $this->db->prepare('SELECT COUNT(*) FROM students ' . $where);
        $countStmt->execute($params);
        $total = (int) $countStmt->fetchColumn();

        $sql = 'SELECT * FROM students ' . $where
            . ' ORDER BY created_at DESC, id DESC LIMIT ' . $perPage . ' OFFSET ' . $offset;
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return [
            'records' => $stmt->fetchAll(),
            'total' => $total,
            'pages' => max(1, (int) ceil($total / $perPage)),
        ];
    }

    public function find(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT * FROM students WHERE id = :id');
        $stmt->execute(['id' => $id]);
        $student = $stmt->fetch();
        return $student ?: null;
    }

    public function create(array $data): bool
    {
        $stmt = $this->db->prepare(
            'INSERT INTO students (first_name, middle_name, last_name, suffix, sex, birth_day)
             VALUES (:first_name, :middle_name, :last_name, :suffix, :sex, :birth_day)'
        );
        return $stmt->execute([
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'] !== '' ? $data['middle_name'] : null,
            'last_name' => $data['last_name'],
            'suffix' => $data['suffix'] !== '' ? $data['suffix'] : null,
            'sex' => $data['sex'],
            'birth_day' => $data['birth_day'],
        ]);
    }

    public function update(int $id, array $data): bool
    {
        $stmt = $this->db->prepare(
            'UPDATE students
             SET first_name = :first_name,
                 middle_name = :middle_name,
                 last_name = :last_name,
                 suffix = :suffix,
                 sex = :sex,
                 birth_day = :birth_day
             WHERE id = :id'
        );
        return $stmt->execute([
            'id' => $id,
            'first_name' => $data['first_name'],
            'middle_name' => $data['middle_name'] !== '' ? $data['middle_name'] : null,
            'last_name' => $data['last_name'],
            'suffix' => $data['suffix'] !== '' ? $data['suffix'] : null,
            'sex' => $data['sex'],
            'birth_day' => $data['birth_day'],
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM students WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
