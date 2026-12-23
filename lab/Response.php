<?php

declare(strict_types=1);

namespace Lab;

final readonly class Response
{
    public function __construct(public int $status, public string $body) {}

    public function isOk(): bool
    {
        return $this->status === 200;
    }

    /** A value from the JSON in the body, or null. */
    public function get(string $name): mixed
    {
        return json_decode($this->body, true)[$name] ?? null;
    }
}
