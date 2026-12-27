<?php

namespace MuTMS\CommonMark\Extra;

use League\CommonMark\Node\Node;
use League\CommonMark\Renderer\ChildNodeRendererInterface;
use League\CommonMark\Renderer\NodeRendererInterface;
use League\CommonMark\Util\Xml;

final class MathInlineRenderer implements NodeRendererInterface {
    /**
     * @param MathInline $node
     * @param ChildNodeRendererInterface $childRenderer
     * @return string
     */
    public function render(Node $node, ChildNodeRendererInterface $childRenderer): string {
        MathInline::assertInstanceOf($node);
        // Escaped like math blocks, MathJax reads the decoded text.
        return '\(' . Xml::escape($node->getExpression()) . '\)';
    }
}
