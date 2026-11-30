<?php

namespace iutnc\deefy\action;

abstract class Action
{
    abstract public function execute(): string;

    protected function h(?string $value): string
    {
        return htmlspecialchars($value ?? '', ENT_QUOTES, 'UTF-8');
    }
}
