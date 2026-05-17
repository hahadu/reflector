<?php

namespace Hahadu\Reflector\Reflection;

class Location
{
    public function __construct(
        protected int $lineNumber = 0,
        protected int $columnNumber = 0,
    ) {}

    public function getLineNumber(): int
    {
        return $this->lineNumber;
    }

    public function setLineNumber(int $lineNumber): static
    {
        $this->lineNumber = $lineNumber;
        return $this;
    }

    public function getColumnNumber(): int
    {
        return $this->columnNumber;
    }

    public function setColumnNumber(int $columnNumber): static
    {
        $this->columnNumber = $columnNumber;
        return $this;
    }
}
