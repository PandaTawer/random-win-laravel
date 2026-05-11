<?php

namespace App\Contracts;

interface AccessTokenGenerator
{
    public function generate(): string;
}
