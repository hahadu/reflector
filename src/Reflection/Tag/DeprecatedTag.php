<?php

namespace Hahadu\Reflector\Reflection\Tag;

use Hahadu\Reflector\Reflection;
use Hahadu\Reflector\Reflection\Location;

class DeprecatedTag extends VersionTag
{
    public function __construct(
        string $name,
        string $content,
        ?Reflection $docblock = null,
        ?Location $location = null,
    ) {
        parent::__construct($name, $content, $docblock, $location);
    }
}
