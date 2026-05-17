<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection\Tag;

class SourceTag extends Tag
{
    protected int $startingLine = 1;
    protected ?int $lineCount = null;

    public function getContent(): string
    {
        if (null === $this->content) {
            $this->content
                = "{$this->startingLine} {$this->lineCount} {$this->description}";
        }

        return $this->content;
    }

    public function setContent(string $content): static
    {
        parent::setContent($content);
        if (preg_match(
            '/^
                # Starting line
                ([1-9]\d*)
                \s*
                # Number of lines
                (?:
                    ((?1))
                    \s+
                )?
                # Description
                (.*)
            $/sux',
            $this->description,
            $matches
        )) {
            $this->startingLine = (int) $matches[1];
            if (isset($matches[2]) && '' !== $matches[2]) {
                $this->lineCount = (int) $matches[2];
            }
            $this->setDescription($matches[3]);
            $this->content = $content;
        }

        return $this;
    }

    public function getStartingLine(): int
    {
        return $this->startingLine;
    }

    public function setStartingLine(int $startingLine): static
    {
        $this->startingLine = $startingLine;
        $this->content = null;
        return $this;
    }

    public function getLineCount(): ?int
    {
        return $this->lineCount;
    }

    public function setLineCount(?int $lineCount): static
    {
        $this->lineCount = $lineCount;
        $this->content = null;
        return $this;
    }
}
