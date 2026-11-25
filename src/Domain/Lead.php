<?php

namespace Leads\Domain;

class Lead {
    public const STATUS_NEW = 'new';
    public const STATUS_DONE = 'done';
    public const STATUS_SPAM = 'spam';

    public ?int $id;
    public string $name;
    public string $email;
    public string $status;

    public function __construct(
        ?int $id,
        string $name,
        string $email,
        string $status = self::STATUS_NEW,
    ) {
        $this->id = $id;
        $this->name = $name;
        $this->email = $email;
        $this->status = $status;
    }

    public static function from_row( array $row ): Lead {
        return new self(
            (int) $row['id'],
            $row['name'],
            $row['email'],
            $row['status'],
        );
    }

    public function status_label(): string {
        $labels = [
            self::STATUS_NEW => 'New',
            self::STATUS_DONE => 'Done',
            self::STATUS_SPAM => 'Spam',
        ];

        return $labels[ $this->status ] ?? 'Unknown';
    }
}
