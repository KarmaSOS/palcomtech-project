<?php

namespace App\Support;

use DOMDocument;
use DOMElement;
use DOMNode;
use DOMText;
use DOMXPath;

/**
 * Whitelist-based HTML sanitizer for user-written rich text (Terms of Service).
 *
 * The editor stores HTML, and that HTML is later shown to OTHER users, so it must
 * never be trusted. Everything that is not explicitly allowed is removed:
 *  - only a small set of formatting tags survives (unknown tags are "unwrapped",
 *    i.e. their text is kept but the tag is dropped; dangerous tags are deleted whole)
 *  - every attribute is dropped, except a sanitised `style` and a safe `href` on links
 *  - inline styles are limited to a handful of harmless properties with strict values
 *
 * Old plain-text terms (saved before the rich editor existed) are converted to
 * paragraphs so they keep their line breaks.
 */
class HtmlSanitizer
{
    /** Tags that may stay in the output. */
    private const ALLOWED_TAGS = [
        'p', 'br', 'div', 'span',
        'strong', 'b', 'em', 'i', 'u', 's', 'strike', 'sub', 'sup',
        'h1', 'h2', 'h3', 'h4',
        'ul', 'ol', 'li', 'blockquote', 'hr', 'a',
    ];

    /** Tags removed together with everything inside them. */
    private const DROP_TAGS = [
        'script', 'style', 'iframe', 'frame', 'frameset', 'object', 'embed', 'applet',
        'link', 'meta', 'base', 'form', 'input', 'button', 'textarea', 'select', 'option',
        'svg', 'math', 'noscript', 'template', 'audio', 'video', 'source', 'canvas', 'img', 'head', 'title',
    ];

    public static function clean(?string $html): string
    {
        $html = trim((string) $html);
        if ($html === '') {
            return '';
        }

        // Legacy plain text (no tags at all) -> paragraphs
        if ($html === strip_tags($html)) {
            return self::fromPlainText($html);
        }

        if (!class_exists(DOMDocument::class)) {
            // Extremely defensive fallback: keep a few tags, no attributes at all.
            return strip_tags($html, '<p><br><strong><b><em><i><u><s><h1><h2><h3><ul><ol><li><blockquote><hr>');
        }

        $previous = libxml_use_internal_errors(true);
        $dom = new DOMDocument('1.0', 'UTF-8');
        $dom->loadHTML(
            '<?xml encoding="utf-8" ?><html><body><div id="amau-root">' . $html . '</div></body></html>',
            LIBXML_HTML_NOIMPLIED | LIBXML_HTML_NODEFDTD
        );
        libxml_clear_errors();
        libxml_use_internal_errors($previous);

        $xpath = new DOMXPath($dom);
        $roots = $xpath->query('//div[@id="amau-root"]');
        if (!$roots || $roots->length === 0) {
            return self::fromPlainText(strip_tags($html));
        }
        $root = $roots->item(0);

        self::cleanChildren($root);

        $out = '';
        foreach ($root->childNodes as $child) {
            $out .= $dom->saveHTML($child);
        }

        return trim($out);
    }

    /** True when the (already clean) HTML has no visible text, image-free and rule-free. */
    public static function isBlank(?string $html): bool
    {
        $html = (string) $html;
        if (stripos($html, '<hr') !== false) {
            return false;
        }
        $text = html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xC2\xA0", ' ', $text); // non-breaking space
        return trim($text) === '';
    }

    private static function fromPlainText(string $text): string
    {
        $text = str_replace(["\r\n", "\r"], "\n", $text);
        $blocks = preg_split("/\n{2,}/", trim($text));
        $html = '';
        foreach ($blocks as $block) {
            $html .= '<p>' . nl2br(e(trim($block)), false) . '</p>';
        }
        return $html;
    }

    private static function cleanChildren(DOMNode $parent): void
    {
        // Copy to an array first: we modify the tree while iterating.
        foreach (iterator_to_array($parent->childNodes) as $child) {
            if ($child instanceof DOMText) {
                continue;
            }
            if (!($child instanceof DOMElement)) {
                // comments, CDATA, processing instructions ...
                $parent->removeChild($child);
                continue;
            }

            $tag = strtolower($child->nodeName);

            if (in_array($tag, self::DROP_TAGS, true)) {
                $parent->removeChild($child);
                continue;
            }

            // Clean the inside first, then decide what to do with this element.
            self::cleanChildren($child);

            if (!in_array($tag, self::ALLOWED_TAGS, true)) {
                // Unknown tag: keep its (already cleaned) content, drop the tag.
                while ($child->firstChild) {
                    $parent->insertBefore($child->firstChild, $child);
                }
                $parent->removeChild($child);
                continue;
            }

            self::cleanAttributes($child, $tag);
        }
    }

    private static function cleanAttributes(DOMElement $el, string $tag): void
    {
        $style = $el->hasAttribute('style') ? $el->getAttribute('style') : '';
        $href = ($tag === 'a' && $el->hasAttribute('href')) ? trim($el->getAttribute('href')) : '';

        // Remove every attribute, then add back only what we trust.
        foreach (iterator_to_array($el->attributes) as $attr) {
            $el->removeAttribute($attr->nodeName);
        }

        $style = self::cleanStyle($style);
        if ($style !== '') {
            $el->setAttribute('style', $style);
        }

        if ($tag === 'a') {
            if ($href !== '' && self::isSafeUrl($href)) {
                $el->setAttribute('href', $href);
                $el->setAttribute('target', '_blank');
                $el->setAttribute('rel', 'noopener noreferrer nofollow');
            }
        }
    }

    private static function isSafeUrl(string $url): bool
    {
        // Strip control chars/whitespace that browsers ignore inside schemes ("java\tscript:")
        $compact = preg_replace('/[\x00-\x20\x7F]+/', '', $url);
        return (bool) preg_match('#^(https?://|mailto:|tel:)#i', $compact);
    }

    private static function cleanStyle(string $style): string
    {
        if (trim($style) === '') {
            return '';
        }

        $colour = '/^(#[0-9a-f]{3,8}|rgba?\(\s*\d{1,3}\s*(,\s*\d{1,3}\s*){2}(,\s*(0|1|0?\.\d+)\s*)?\)|[a-z]{3,20})$/i';
        $out = [];

        foreach (explode(';', $style) as $declaration) {
            $parts = explode(':', $declaration, 2);
            if (count($parts) !== 2) {
                continue;
            }
            $prop = strtolower(trim($parts[0]));
            $value = trim($parts[1]);
            $value = preg_replace('/\s*!important$/i', '', $value);

            if ($value === '' || stripos($value, 'url(') !== false || stripos($value, 'expression') !== false || strpos($value, '\\') !== false) {
                continue;
            }

            $ok = false;
            switch ($prop) {
                case 'color':
                case 'background-color':
                    $ok = (bool) preg_match($colour, $value);
                    break;
                case 'font-size':
                    $ok = (bool) preg_match('/^(x-small|small|medium|large|x-large|xx-large|xxx-large|smaller|larger|\d{1,3}(\.\d{1,2})?(px|pt|em|rem|%))$/i', $value);
                    break;
                case 'font-family':
                    $ok = (bool) preg_match('/^[\w\s,\'"\-]{1,120}$/u', $value);
                    break;
                case 'text-align':
                    $ok = (bool) preg_match('/^(left|right|center|justify)$/i', $value);
                    break;
                case 'font-weight':
                    $ok = (bool) preg_match('/^(normal|bold|bolder|lighter|[1-9]00)$/i', $value);
                    break;
                case 'font-style':
                    $ok = (bool) preg_match('/^(normal|italic|oblique)$/i', $value);
                    break;
                case 'text-decoration':
                case 'text-decoration-line':
                    $ok = (bool) preg_match('/^(none|underline|line-through|\s)+$/i', $value);
                    break;
                case 'margin-left':
                case 'padding-left':
                    $ok = (bool) preg_match('/^\d{1,3}(px|em|rem)$/i', $value);
                    break;
            }

            if ($ok) {
                $out[] = $prop . ': ' . $value;
            }
        }

        return implode('; ', $out);
    }
}
