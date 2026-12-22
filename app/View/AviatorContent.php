<?php

namespace App\View;

use DOMDocument;

class AviatorContent
{
    public static function policyContent(string $html, string $headingPrefix = 'policy-section-'): array
    {
        $document = new DOMDocument();
        $document->loadHTML(
            '<!doctype html><html><head><meta charset="utf-8"></head><body>'.$html.'</body></html>',
            LIBXML_NONET | LIBXML_NOERROR | LIBXML_NOWARNING,
        );
        $body = $document->getElementsByTagName('body')->item(0);
        if ($body === null) {
            return [$html, []];
        }

        $headings = [];
        foreach ($body->getElementsByTagName('*') as $element) {
            if (! in_array($element->tagName, ['h2', 'h3'], true) || trim($element->textContent) === '') {
                continue;
            }

            $id = $element->getAttribute('id');
            if ($id === '') {
                $number = count($headings) + 1;
                do {
                    $id = $headingPrefix.$number++;
                } while ($document->getElementById($id) !== null);
                $element->setAttribute('id', $id);
            }
            $headings[] = ['id' => $id, 'title' => trim($element->textContent)];
        }

        $content = '';
        foreach ($body->childNodes as $node) {
            $content .= $document->saveHTML($node);
        }

        return [$content, $headings];
    }

    public static function resolveEditorImages(string $html): string
    {
        return preg_replace_callback(
            '~(<img\b[^>]*?\s+src=(["\']))(?:https?://[^/"\']+)?/(?:[^"\'<>]*/)?storage/blogs/(content/[A-Za-z0-9_-]+\.(?:jpe?g|png|webp))\2~i',
            fn (array $match) => $match[1].e(asset('storage/blogs/'.$match[3])).$match[2],
            $html,
        ) ?? $html;
    }
}
