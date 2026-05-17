<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection\Tag;

class MethodTag extends ReturnTag
{
    protected string $method_name = '';
    protected string $arguments = '';
    protected bool $isStatic = false;

    public function getContent(): string
    {
        if (null === $this->content) {
            $this->content = '';
            if ($this->isStatic) {
                $this->content .= 'static ';
            }
            $this->content .= $this->type .
                " {$this->method_name}({$this->arguments}) " .
                $this->description;
        }

        return $this->content;
    }

    public function setContent(string $content): static
    {
        Tag::setContent($content);
        if (preg_match(
            '/^
                # Static keyword
                (?:
                    (static)
                    \s+
                )?
                # Return type
                (?:
                    ([\w\|_\\\\]+)
                    \s+
                )?
                # Legacy method name (not captured)
                (?:
                    [\w_]+\(\)\s+
                )?
                # Method name
                ([\w\|_\\\\]+)
                # Arguments
                \(([^\)]*)\)
                \s*
                # Description
                (.*)
            $/sux',
            $this->description,
            $matches
        )) {
            [
                ,
                $static,
                $this->type,
                $this->method_name,
                $this->arguments,
                $this->description,
            ] = $matches;

            $this->isStatic = false;
            if ($static) {
                if (!$this->type) {
                    $this->type = 'static';
                } else {
                    $this->isStatic = true;
                }
            } elseif (!$this->type) {
                $this->type = 'void';
            }
            $this->parsedDescription = null;
        }

        return $this;
    }

    public function setMethodName(string $method_name): static
    {
        $this->method_name = $method_name;
        $this->content = null;
        return $this;
    }

    public function getMethodName(): string
    {
        return $this->method_name;
    }

    public function setArguments(string $arguments): static
    {
        $this->arguments = $arguments;
        $this->content = null;
        return $this;
    }

    /** @return array[] */
    public function getArguments(): array
    {
        if (empty($this->arguments)) {
            return [];
        }

        return array_map(
            fn($value) => explode(' ', trim($value)),
            explode(',', $this->arguments)
        );
    }

    public function isStatic(): bool
    {
        return $this->isStatic;
    }

    public function setIsStatic(bool $isStatic): static
    {
        $this->isStatic = $isStatic;
        $this->content = null;
        return $this;
    }
}
