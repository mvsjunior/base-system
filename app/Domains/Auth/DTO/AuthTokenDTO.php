<?php

namespace App\Domains\Auth\DTO;

class AuthTokenDTO
{
    public function __construct(
        public string $token,
        public string $type = 'bearer',
        public int $expiresIn = 3600
    ) {}

    public function toArray(): array
    {
        return [
            'access_token' => $this->token,
            'token_type'   => $this->type,
            'expires_in'   => $this->expiresIn,
        ];
    }
}
