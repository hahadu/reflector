<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection\Tag;

class ParamTag extends ReturnTag
{
    protected string $variableName = '';
    protected bool $isVariadic = false;

    public function getContent(): string
    {
        if (null === $this->content) {
            $this->content
                = "{$this->type} {$this->variableName} {$this->description}";
        }
        return $this->content;
    }

    public function setContent(string $content): static
    {
        Tag::setContent($content);
        $parts = preg_split(
            '/(\s+)/Su',
            $this->description,
            3,
            PREG_SPLIT_DELIM_CAPTURE
        );

        // if the first item is not a variable; it is a type
        if (isset($parts[0])
            && strlen($parts[0]) > 0
            && !str_starts_with($parts[0], '$')
        ) {
            $this->type = array_shift($parts);
            array_shift($parts);
        }

        // if the next item starts with $ or ...$ it must be the variable name
        if (isset($parts[0])
            && strlen($parts[0]) > 0
            && (str_starts_with($parts[0], '$') || str_starts_with($parts[0], '...$'))
        ) {
            $this->variableName = array_shift($parts);
            array_shift($parts);

            if (str_starts_with($this->variableName, '...')) {
                $this->isVariadic = true;
                $this->variableName = substr($this->variableName, 3);
            }
        }

        $this->setDescription(implode('', $parts));
        $this->content = $content;
        return $this;
    }

    public function getVariableName(): string
    {
        return $this->variableName;
    }

    public function setVariableName(string $name): static
    {
        $this->variableName = $name;
        $this->content = null;
        return $this;
    }

    public function isVariadic(): bool
    {
        return $this->isVariadic;
    }
}
