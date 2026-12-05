<?php
declare(strict_types=1);

final class Student extends Model
{
    public function count(): int
    {
        return (int) $this->db->query('SELECT COUNT(*) FROM students')->fetchColumn();
    }

    public function recent(int $limit = 5): array
    {
        $statement = $this->db->prepare(
            'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at
             FROM students ORDER BY created_at DESC, id DESC LIMIT :limit'
        );
        $statement->bindValue(':limit', $limit, PDO::PARAM_INT);
        $statement->execute();
        return $statement->fetchAll();
    }


public function statistics(): array
{
    $statement = $this->db->query(
        "SELECT
            COUNT(*) AS total_students,
            SUM(CASE WHEN sex = 'Male' THEN 1 ELSE 0 END) AS male_students,
            SUM(CASE WHEN sex = 'Female' THEN 1 ELSE 0 END) AS female_students,
            SUM(CASE
                WHEN created_at >= CURRENT_DATE()
                AND created_at < CURRENT_DATE() + INTERVAL 1 DAY
                THEN 1 ELSE 0
            END) AS recent_records
        FROM students"
    );

    return $statement->fetch();
}


    public function all(string $search = ''): array
    {
        if ($search === '') {
            return $this->db->query(
                'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at
                 FROM students ORDER BY last_name ASC, first_name ASC, id ASC'
            )->fetchAll();
        }

        $statement = $this->db->prepare(
            'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day, created_at
             FROM students
             WHERE first_name LIKE :first_name
                OR middle_name LIKE :middle_name
                OR last_name LIKE :last_name
             ORDER BY last_name ASC, first_name ASC, id ASC'
        );
        $term = '%' . $search . '%';
        $statement->execute([
            ':first_name' => $term,
            ':middle_name' => $term,
            ':last_name' => $term,
        ]);
        return $statement->fetchAll();
    }

    public function find(int $id): ?array
    {
        $statement = $this->db->prepare(
            'SELECT id, first_name, middle_name, last_name, suffix, sex, birth_day
             FROM students WHERE id = :id LIMIT 1'
        );
        $statement->execute([':id' => $id]);
        $student = $statement->fetch();
        return $student === false ? null : $student;
    }

    public function create(array $student): int
    {
        $student = $this->normalizeOptionalFields($student);
        $statement = $this->db->prepare(
            'INSERT INTO students (first_name, middle_name, last_name, suffix, sex, birth_day)
             VALUES (:first_name, :middle_name, :last_name, :suffix, :sex, :birth_day)'
        );
        $statement->execute($student);
        return (int) $this->db->lastInsertId();
    }

    public function update(int $id, array $student): bool
    {
        $student = $this->normalizeOptionalFields($student);
        $student['id'] = $id;
        $statement = $this->db->prepare(
            'UPDATE students SET first_name = :first_name, middle_name = :middle_name,
             last_name = :last_name, suffix = :suffix, sex = :sex, birth_day = :birth_day
             WHERE id = :id'
        );
        $statement->execute($student);
        return $statement->rowCount() > 0 || $this->find($id) !== null;
    }

    public function delete(int $id): bool
    {
        $statement = $this->db->prepare('DELETE FROM students WHERE id = :id');
        $statement->execute([':id' => $id]);
        return $statement->rowCount() === 1;
    }

    private function normalizeOptionalFields(array $student): array
    {
        foreach (['middle_name', 'suffix'] as $field) {
            if ($student[$field] === '') {
                $student[$field] = null;
            }
        }

        return $student;
    }
}
