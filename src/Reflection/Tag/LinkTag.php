<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection\Tag;

class LinkTag extends Tag
{
    protected string $link = '';

    public function getContent(): string
    {
        if (null === $this->content) {
            $this->content = "{$this->link} {$this->description}";
        }

        return $this->content;
    }

    public function setContent(string $content): static
    {
        parent::setContent($content);
        $parts = preg_split('/\s+/Su', $this->description, 2);

        $this->link = $parts[0];
        $this->setDescription($parts[1] ?? $parts[0]);

        $this->content = $content;
        return $this;
    }

    public function getLink(): string
    {
        return $this->link;
    }

    public function setLink(string $link): static
    {
        $this->link = $link;
        $this->content = null;
        return $this;
    }
}
