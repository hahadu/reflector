<?php

namespace Hahadu\Reflector;

use Hahadu\Reflector\Reflection\{Tag, Context, Location, Description};
use LogicException;

class Reflection implements \Reflector
{
    protected string $short_description = '';

    protected ?Description $long_description = null;

    /** @var Tag[] */
    protected array $tags = [];

    /** @var bool Is this Reflection the start of a template? */
    protected bool $isTemplateStart = false;

    /** @var bool Does this Reflection signify the end of a template? */
    protected bool $isTemplateEnd = false;

    public function __construct(
        \Reflector|string $docblock,
        protected ?Context $context = null,
        protected ?Location $location = null,
    ) {
        if (is_object($docblock)) {
            if (!method_exists($docblock, 'getDocComment')) {
                throw new \InvalidArgumentException(
                    '传递的对象无效:给定的Reflection必须支持getDocComment方法'
                );
            }

            $docblock = $docblock->getDocComment();
        }

        $docblock = $this->cleanInput($docblock);

        [$templateMarker, $short, $long, $tags] = $this->splitDocBlock($docblock);
        $this->isTemplateStart = $templateMarker === '#@+';
        $this->isTemplateEnd = $templateMarker === '#@-';
        $this->short_description = $short;
        $this->long_description = new Description($long, $this);
        $this->parseTags($tags);
    }

    protected function cleanInput(string $comment): string
    {
        $comment = trim(
            preg_replace(
                '#[ \t]*(?:\/\*\*|\*\/|\*)?[ \t]{0,1}(.*)?#u',
                '$1',
                $comment
            )
        );

        // reg ex above is not able to remove */ from a single line docblock
        if (str_ends_with($comment, '*/')) {
            $comment = trim(substr($comment, 0, -2));
        }

        // normalize strings
        return str_replace(["\r\n", "\r"], "\n", $comment);
    }

    /**
     * @return string[] containing template marker (if any), summary, description, and tag string
     */
    protected function splitDocBlock(string $comment): array
    {
        // If the first char is @, only tags exist — skip the regex
        if (str_starts_with($comment, '@')) {
            return ['', '', '', $comment];
        }

        // Clear all extra horizontal whitespace from line endings
        $comment = preg_replace('/\h*$/Sum', '', $comment);

        preg_match(
            '/
            \A
            # 1. Extract the template marker
            (?:(\#\@\+|\#\@\-)\n?)?

            # 2. Extract the summary
            (?:
              (?! @\pL ) # The summary may not start with an @
              (
                [^\n.]+
                (?:
                  (?! \. \n | \n{2} )     # End summary upon a dot followed by newline or two newlines
                  [\n.] (?! [ \t]* @\pL ) # End summary when an @ is found as first character on a new line
                  [^\n.]+                 # Include anything else
                )*
                \.?
              )?
            )

            # 3. Extract the description
            (?:
              \s*        # Some form of whitespace _must_ precede a description because a summary must be there
              (?! @\pL ) # The description may not start with an @
              (
                [^\n]+
                (?: \n+
                  (?! [ \t]* @\pL ) # End description when an @ is found as first character on a new line
                  [^\n]+            # Include anything else
                )*
              )
            )?

            # 4. Extract the tags (anything that follows)
            (\s+ [\s\S]*)? # everything that follows
            /ux',
            $comment,
            $matches
        );
        array_shift($matches);

        while (count($matches) < 4) {
            $matches[] = '';
        }

        return $matches;
    }

    protected function parseTags(string $tags): void
    {
        $result = [];
        $tags = trim($tags);
        if ('' !== $tags) {
            if ('@' !== $tags[0]) {
                throw new LogicException(
                    'tag block无效,tag block 应该以文本而不是实际标记开始：' . $tags
                );
            }

            foreach (explode("\n", $tags) as $tag_line) {
                if (isset($tag_line[0]) && $tag_line[0] === '@') {
                    $result[] = $tag_line;
                } else {
                    $result[count($result) - 1] .= "\n" . $tag_line;
                }
            }

            // create proper Tag objects
            foreach ($result as $key => $tag_line) {
                $result[$key] = Tag::createInstance(trim($tag_line), $this);
            }
        }

        $this->tags = $result;
    }

    public function getText(): string
    {
        $short = $this->getShortDescription();
        $long = $this->getLongDescription()->getContents();

        if ($long) {
            return $short . PHP_EOL . PHP_EOL . $long;
        }

        return $short;
    }

    public function setText(string $comment): static
    {
        [, $short, $long] = $this->splitDocBlock($comment);
        $this->short_description = $short;
        $this->long_description = new Description($long, $this);
        return $this;
    }

    public function getShortDescription(): string
    {
        return $this->short_description;
    }

    public function getLongDescription(): Description
    {
        return $this->long_description;
    }

    public function isTemplateStart(): bool
    {
        return $this->isTemplateStart;
    }

    public function isTemplateEnd(): bool
    {
        return $this->isTemplateEnd;
    }

    public function getContext(): ?Context
    {
        return $this->context;
    }

    public function getLocation(): ?Location
    {
        return $this->location;
    }

    /** @return Tag[] */
    public function getTags(): array
    {
        return $this->tags;
    }

    /** @return Tag[] */
    public function getTagsByName(string $name): array
    {
        return array_values(
            array_filter($this->tags, fn(Tag $tag) => $tag->getName() === $name)
        );
    }

    public function hasTag(string $name): bool
    {
        foreach ($this->tags as $tag) {
            if ($tag->getName() === $name) {
                return true;
            }
        }
        return false;
    }

    /**
     * @throws \LogicException When the tag belongs to a different Reflection.
     */
    public function appendTag(Tag $tag): Tag
    {
        if (null === $tag->getDocBlock()) {
            $tag->setDocBlock($this);
        }

        if ($tag->getDocBlock() === $this) {
            $this->tags[] = $tag;
        } else {
            throw new \LogicException(
                'This tag belongs to a different Reflection object.'
            );
        }

        return $tag;
    }

    public static function export(): never
    {
        throw new \Exception('Not yet implemented');
    }

    public function __toString(): string
    {
        return 'Not yet implemented';
    }
}
