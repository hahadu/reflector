<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection\Tag;
use Hahadu\Reflector\Reflection\Type\Collection;

class ReturnTag extends Tag
{
    protected string $type = '';

    protected ?Collection $types = null;

    public function getContent(): string
    {
        if (null === $this->content) {
            $this->content = "{$this->type} {$this->description}";
        }

        return $this->content;
    }

    public function setContent(string $content): static
    {
        parent::setContent($content);

        $parts = preg_split('/\s+/Su', $this->description, 2);

        $this->type = $parts[0];
        $this->types = null;

        $this->setDescription($parts[1] ?? '');

        $this->content = $content;
        return $this;
    }

    /** @return string[] */
    public function getTypes(): array
    {
        return $this->getTypesCollection()->getArrayCopy();
    }

    public function getType(): string
    {
        return (string) $this->getTypesCollection();
    }

    protected function getTypesCollection(): Collection
    {
        if (null === $this->types) {
            $this->types = new Collection(
                [$this->type],
                $this->docblock?->getContext()
            );
        }
        return $this->types;
    }
}
