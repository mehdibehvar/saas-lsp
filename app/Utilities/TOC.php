<?php

namespace App\Utilities;

use DOMDocument;
use DOMElement;
use DOMNodeList;
use DOMXPath;

/**
 * Table of Contents utility class.
 */
class TOC
{
    private DOMDocument $dom;
    private DOMXPath $xpath;

    public function generate(string $text): array
    {
        if (empty($text)) {
            return [];
        }
        $this->initializeDom($text);
        $headings = $this->getHeadings();
        return $this->buildTableOfContents($headings);
    }

    private function initializeDom(string $text): void
    {
        $this->dom = new DOMDocument();
        libxml_use_internal_errors(true);
        $this->dom->loadHTML(mb_convert_encoding($text, 'HTML-ENTITIES', 'UTF-8'));
        libxml_clear_errors();
        $this->xpath = new DOMXPath($this->dom);
    }

    private function getHeadings(): DOMNodeList
    {
        return $this->xpath->query('//h1|//h2|//h3|//h4|//h5|//h6');
    }

    private function buildTableOfContents(DOMNodeList $headings): array
    {
        $toc = [];
        $stack = [&$toc];
        $previousLevel = 0;

        foreach ($headings as $heading) {
            $level = $this->getHeadingLevel($heading);
            $content = $this->getHeadingContent($heading);
            $item = $this->createTocItem($content, $heading->nodeName);

            $this->addItemToToc($item, $level, $stack, $previousLevel);
            $previousLevel = $level;
        }

        return $toc;
    }

    private function getHeadingLevel(DOMElement $heading): int
    {
        return (int) substr($heading->nodeName, 1);
    }

    private function getHeadingContent(DOMElement $heading): string
    {
        return trim($heading->textContent);
    }

    private function createTocItem(string $content, string $tagName): array
    {
        return ['title' => $content, $tagName => []];
    }

    private function addItemToToc(array $item, int $level, array &$stack, int &$previousLevel): void
    {
        if ($level > $previousLevel) {
            $this->addChildItem($item, $stack);
        } else {
            $this->addSiblingItem($item, $level, $stack, $previousLevel);
        }
    }

    private function addChildItem(array $item, array &$stack): void
    {
        $parent = &$stack[count($stack) - 1];
        $parent[array_key_first($item)][] = $item;
        $stack[] = &$parent[array_key_first($item)][count($parent[array_key_first($item)]) - 1];
    }

    private function addSiblingItem(array $item, int $level, array &$stack, int &$previousLevel): void
    {
        while ($level <= $previousLevel) {
            array_pop($stack);
            $previousLevel--;
        }
        $this->addChildItem($item, $stack);
    }

}
