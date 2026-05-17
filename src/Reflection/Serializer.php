<?php

namespace Hahadu\Reflector\Reflection;

use Hahadu\Reflector\Reflection;

class Serializer
{
    public function __construct(
        protected int $indent = 0,
        protected string $indentString = ' ',
        protected bool $isFirstLineIndented = true,
        protected ?int $lineLength = null,
    ) {}

    public function setIndentationString(string $indentString): static
    {
        $this->indentString = $indentString;
        return $this;
    }

    public function getIndentationString(): string
    {
        return $this->indentString;
    }

    public function setIndent(int $indent): static
    {
        $this->indent = $indent;
        return $this;
    }

    public function getIndent(): int
    {
        return $this->indent;
    }

    public function setIsFirstLineIndented(bool $indentFirstLine): static
    {
        $this->isFirstLineIndented = $indentFirstLine;
        return $this;
    }

    public function isFirstLineIndented(): bool
    {
        return $this->isFirstLineIndented;
    }

    public function setLineLength(?int $lineLength): static
    {
        $this->lineLength = $lineLength;
        return $this;
    }

    public function getLineLength(): ?int
    {
        return $this->lineLength;
    }

    public function getDocComment(Reflection $docblock): string
    {
        $indent = str_repeat($this->indentString, $this->indent);
        $firstIndent = $this->isFirstLineIndented ? $indent : '';

        $text = $docblock->getText();
        if ($this->lineLength) {
            $wrapLength = $this->lineLength - strlen($indent) - 3;
            $text = wordwrap($text, $wrapLength);
        }
        $text = str_replace("\n", "\n{$indent} * ", $text);

        $comment = "{$firstIndent}/**\n{$indent} * {$text}\n{$indent} *\n";

        foreach ($docblock->getTags() as $tag) {
            $tagText = (string) $tag;
            if ($this->lineLength) {
                $tagText = wordwrap($tagText, $wrapLength);
            }
            $tagText = str_replace("\n", "\n{$indent} * ", $tagText);

            $comment .= "{$indent} * {$tagText}\n";
        }

        return $comment . $indent . ' */';
    }
}
