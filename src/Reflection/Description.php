<?php

namespace Hahadu\Reflector\Reflection;

use Hahadu\Reflector\Reflection;
use Parsedown;

class Description implements \Reflector
{
    protected string $contents = '';

    /** @var array|null The contents, as an array of strings and Tag objects. */
    protected ?array $parsedContents = null;

    public function __construct(
        string $content,
        protected ?Reflection $docblock = null,
    ) {
        $this->setContent($content);
    }

    public function getContents(): string
    {
        return $this->contents;
    }

    public function setContent(string $content): static
    {
        $this->contents = trim($content);
        $this->parsedContents = null;
        return $this;
    }

    /** @return array An array of strings and tag objects */
    public function getParsedContents(): array
    {
        if (null === $this->parsedContents) {
            $this->parsedContents = preg_split(
                '/\{
                    # "{@}" is not a valid inline tag
                    (?!@\})
                    (\@
                        [^{}]*
                        (?:
                            (?:
                                \{(?1)?\}
                                |
                                \{
                            )
                            [^{}]*
                        )*
                    )
                \}/Sux',
                $this->contents,
                null,
                PREG_SPLIT_DELIM_CAPTURE
            );

            $count = count($this->parsedContents);
            for ($i = 1; $i < $count; $i += 2) {
                $this->parsedContents[$i] = Tag::createInstance(
                    $this->parsedContents[$i],
                    $this->docblock
                );
            }

            for ($i = 0; $i < $count; $i += 2) {
                $this->parsedContents[$i] = str_replace(
                    ['{@}', '{}'],
                    ['@', '}'],
                    $this->parsedContents[$i]
                );
            }
        }
        return $this->parsedContents;
    }

    public function getFormattedContents(): string
    {
        $result = $this->contents;

        if (str_contains($result, '<code>')) {
            $result = str_replace(
                ['<code>', "<code>\r\n", "<code>\n", "<code>\r", '</code>'],
                ['<pre><code>', '<code>', '<code>', '<code>', '</code></pre>'],
                $result
            );
        }

        $markdown = Parsedown::instance();
        return trim($markdown->parse($result));
    }

    public function getDocBlock(): ?Reflection
    {
        return $this->docblock;
    }

    public function setDocBlock(?Reflection $docblock = null): static
    {
        $this->docblock = $docblock;
        return $this;
    }

    public static function export(): never
    {
        throw new \Exception('Not yet implemented');
    }

    public function __toString(): string
    {
        return $this->getContents();
    }
}
