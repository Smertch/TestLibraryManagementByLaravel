<?php

declare(strict_types=1);

namespace App\DTO;

use App\Http\Requests\AuthorRequest;

readonly class AuthorDTO
{
    public function __construct(
        public string $firstName,
        public string $lastName,
    ) {
    }

    public static function fromRequest(AuthorRequest $request): self
    {
        return new self(
            firstName: (string) $request->input('first_name'),
            lastName: (string) $request->input('last_name'),
        );
    }

    /**
     * @param array{first_name: string, last_name: string} $data
     */
    public static function fromArray(array $data): self
    {
        return new self(
            firstName: (string) $data['first_name'],
            lastName: (string) $data['last_name'],
        );
    }

    /**
     * @return array{first_name: string, last_name: string}
     */
    public function toArray(): array
    {
        return [
            'first_name' => $this->firstName,
            'last_name' => $this->lastName,
        ];
    }
}
