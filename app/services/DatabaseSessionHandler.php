<?php

declare(strict_types=1);

final class DatabaseSessionHandler implements
    SessionHandlerInterface,
    SessionIdInterface,
    SessionUpdateTimestampHandlerInterface
{
    private PDO $connection;
    private ?string $lockedId = null;

    public function __construct(PDO $connection)
    {
        $this->connection = $connection;
    }

    public function open(string $path, string $name): bool
    {
        return true;
    }

    public function close(): bool
    {
        if ($this->lockedId === null) {
            return true;
        }

        try {
            $statement = $this->connection->prepare(
                'SELECT RELEASE_LOCK(:lock_name)'
            );

            $statement->execute([
                'lock_name' => $this->lockName($this->lockedId),
            ]);

            $this->lockedId = null;

            return true;
        } catch (Throwable $exception) {
            $this->lockedId = null;

            return false;
        }
    }

    public function read(string $id): string|false
    {
        $statement = $this->connection->prepare(
            'SELECT GET_LOCK(:lock_name, 10)'
        );

        $statement->execute([
            'lock_name' => $this->lockName($id),
        ]);

        if ((int) $statement->fetchColumn() !== 1) {
            throw new RuntimeException('Unable to acquire session lock.');
        }

        $this->lockedId = $id;

        $expiresAt = time() - (int) ini_get('session.gc_maxlifetime');

        $statement = $this->connection->prepare(
            'SELECT data
             FROM php_sessions
             WHERE id = :id
             AND last_activity > :expires_at
             LIMIT 1'
        );

        $statement->execute([
            'id' => $id,
            'expires_at' => $expiresAt,
        ]);

        $data = $statement->fetchColumn();

        return $data === false ? '' : (string) $data;
    }

    public function write(string $id, string $data): bool
    {
        $statement = $this->connection->prepare(
            'INSERT INTO php_sessions (id, data, last_activity)
             VALUES (:id, :data, :last_activity)
             ON DUPLICATE KEY UPDATE
                data = VALUES(data),
                last_activity = VALUES(last_activity)'
        );

        return $statement->execute([
            'id' => $id,
            'data' => $data,
            'last_activity' => time(),
        ]);
    }

    public function destroy(string $id): bool
    {
        $statement = $this->connection->prepare(
            'DELETE FROM php_sessions WHERE id = :id'
        );

        return $statement->execute([
            'id' => $id,
        ]);
    }

    public function gc(int $max_lifetime): int|false
    {
        $expiresAt = time() - $max_lifetime;

        $statement = $this->connection->prepare(
            'DELETE FROM php_sessions WHERE last_activity < :expires_at'
        );

        $statement->execute([
            'expires_at' => $expiresAt,
        ]);

        return $statement->rowCount();
    }

    public function create_sid(): string
    {
        return bin2hex(random_bytes(32));
    }

    public function validateId(string $id): bool
    {
        $expiresAt = time() - (int) ini_get('session.gc_maxlifetime');

        $statement = $this->connection->prepare(
            'SELECT 1
             FROM php_sessions
             WHERE id = :id
             AND last_activity > :expires_at
             LIMIT 1'
        );

        $statement->execute([
            'id' => $id,
            'expires_at' => $expiresAt,
        ]);

        return $statement->fetchColumn() !== false;
    }

    public function updateTimestamp(string $id, string $data): bool
    {
        return $this->write($id, $data);
    }

    private function lockName(string $id): string
    {
        return 'w3admin_sess_' . substr(hash('sha256', $id), 0, 48);
    }
}
