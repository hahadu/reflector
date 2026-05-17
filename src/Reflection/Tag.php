<?php

namespace Hahadu\Reflector\Reflection;

use Hahadu\Reflector\Reflection;
use Hahadu\Reflector\Reflection\Tag\{AuthorTag, CoversTag, DeprecatedTag};

class Tag implements \Reflector
{
    const REGEX_TAGNAME = '[\w\-\_\\\\]+';

    protected string $tag = '';

    protected ?string $content = null;

    protected string $description = '';

    /** @var array|null The description, as an array of strings and Tag objects. */
    protected ?array $parsedDescription = null;

    /** @var array<string, class-string<Tag>> */
    private static array $tagHandlerMappings = [
        'author' => AuthorTag::class,
        'covers' => CoversTag::class,
        'deprecated' => DeprecatedTag::class,
        'example' => Tag\ExampleTag::class,
        'link' => Tag\LinkTag::class,
        'method' => Tag\MethodTag::class,
        'param' => Tag\ParamTag::class,
        'property-read' => Tag\PropertyReadTag::class,
        'property' => Tag\PropertyTag::class,
        'property-write' => Tag\PropertyWriteTag::class,
        'return' => Tag\ReturnTag::class,
        'see' => Tag\SeeTag::class,
        'since' => Tag\SinceTag::class,
        'source' => Tag\SourceTag::class,
        'throw' => Tag\ThrowsTag::class,
        'throws' => Tag\ThrowsTag::class,
        'uses' => Tag\UsesTag::class,
        'var' => Tag\VarTag::class,
        'version' => Tag\VersionTag::class,
    ];

    final public static function createInstance(
        string $tag_line,
        ?Reflection $docblock = null,
        ?Location $location = null,
    ): static {
        if (!preg_match(
            '/^@(' . self::REGEX_TAGNAME . ')(?:\s*([^\s].*)|$)?/us',
            $tag_line,
            $matches
        )) {
            throw new \InvalidArgumentException(
                'Invalid tag_line detected: ' . $tag_line
            );
        }

        $handler = __CLASS__;
        if (isset(self::$tagHandlerMappings[$matches[1]])) {
            $handler = self::$tagHandlerMappings[$matches[1]];
        } elseif (isset($docblock)) {
            $tagName = (string) new Type\Collection(
                [$matches[1]],
                $docblock->getContext()
            );

            if (isset(self::$tagHandlerMappings[$tagName])) {
                $handler = self::$tagHandlerMappings[$tagName];
            }
        }

        return new $handler(
            $matches[1],
            $matches[2] ?? '',
            $docblock,
            $location
        );
    }

    final public static function registerTagHandler(string $tag, ?string $handler): bool
    {
        $tag = trim($tag);

        if (null === $handler) {
            unset(self::$tagHandlerMappings[$tag]);
            return true;
        }

        if ('' !== $tag
            && class_exists($handler, true)
            && is_subclass_of($handler, __CLASS__)
            && !str_contains($tag, '\\')
        ) {
            self::$tagHandlerMappings[$tag] = $handler;
            return true;
        }

        return false;
    }

    public function __construct(
        string $name,
        string $content,
        protected ?Reflection $docblock = null,
        protected ?Location $location = null,
    ) {
        $this
            ->setName($name)
            ->setContent($content);
    }

    public function getName(): string
    {
        return $this->tag;
    }

    public function setName(string $name): static
    {
        if (!preg_match('/^' . self::REGEX_TAGNAME . '$/u', $name)) {
            throw new \InvalidArgumentException(
                'Invalid tag name supplied: ' . $name
            );
        }

        $this->tag = $name;
        return $this;
    }

    public function getContent(): string
    {
        if (null === $this->content) {
            $this->content = $this->description;
        }

        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->setDescription($content);
        $this->content = $content;
        return $this;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->content = null;
        $this->parsedDescription = null;
        $this->description = trim($description);
        return $this;
    }

    /** @return array An array of strings and tag objects */
    public function getParsedDescription(): array
    {
        if (null === $this->parsedDescription) {
            $description = new Description($this->description, $this->docblock);
            $this->parsedDescription = $description->getParsedContents();
        }
        return $this->parsedDescription;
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

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    public function setLocation(?Location $location = null): static
    {
        $this->location = $location;
        return $this;
    }

    public static function export(): never
    {
        throw new \Exception('Not yet implemented');
    }

    public function __toString(): string
    {
        return "@{$this->getName()} {$this->getContent()}";
    }
}
