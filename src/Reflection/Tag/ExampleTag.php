<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection\Tag;

class ExampleTag extends SourceTag
{
    protected string $filePath = '';
    protected bool $isURI = false;

    public function getContent(): string
    {
        if (null === $this->content) {
            $filePath = '';
            if ($this->isURI) {
                if (!str_contains($this->filePath, ':')) {
                    $filePath = str_replace(
                        '%2F',
                        '/',
                        rawurlencode($this->filePath)
                    );
                } else {
                    $filePath = $this->filePath;
                }
            } else {
                $filePath = '"' . $this->filePath . '"';
            }

            $this->content = $filePath . ' ' . parent::getContent();
        }

        return $this->content;
    }

    public function setContent(string $content): static
    {
        Tag::setContent($content);
        if (preg_match(
            '/^
                # File component
                (?:
                    # File path in quotes
                    \"([^\"]+)\"
                    |
                    # File URI
                    (\S+)
                )
                # Remaining content (parsed by SourceTag)
                (?:\s+(.*))?
            $/sux',
            $this->description,
            $matches
        )) {
            if ('' !== $matches[1]) {
                $this->setFilePath($matches[1]);
            } else {
                $this->setFileURI($matches[2]);
            }

            if (isset($matches[3])) {
                parent::setContent($matches[3]);
            } else {
                $this->setDescription('');
            }
            $this->content = $content;
        }

        return $this;
    }

    public function getFilePath(): string
    {
        return $this->filePath;
    }

    public function setFilePath(string $filePath): static
    {
        $this->isURI = false;
        $this->filePath = trim($filePath);
        $this->content = null;
        return $this;
    }

    public function setFileURI(string $uri): static
    {
        $this->isURI = true;
        if (!str_contains($uri, ':')) {
            $this->filePath = rawurldecode(
                str_replace(['/', '\\'], '%2F', $uri)
            );
        } else {
            $this->filePath = $uri;
        }

        $this->content = null;
        return $this;
    }
}
