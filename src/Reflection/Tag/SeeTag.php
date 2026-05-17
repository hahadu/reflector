<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection\Tag;

class SeeTag extends Tag
{
    protected string $refers = '';

    public function getContent(): string
    {
        if (null === $this->content) {
            $this->content = "{$this->refers} {$this->description}";
        }
        return $this->content;
    }

    public function setContent(string $content): static
    {
        parent::setContent($content);
        $parts = preg_split('/\s+/Su', $this->description, 2);

        $this->refers = $parts[0];
        $this->setDescription($parts[1] ?? '');

        $this->content = $content;
        return $this;
    }

    public function getReference(): string
    {
        return $this->refers;
    }

    public function setReference(string $refers): static
    {
        $this->refers = $refers;
        $this->content = null;
        return $this;
    }
}
