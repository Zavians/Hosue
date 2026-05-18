<?php

namespace App\Helpers;

class RichTextHelper
{
    public static function renderTiptap($node)
    {
        if (!$node) return '';

        $html = '';

        foreach ($node['content'] ?? [] as $item) {
            switch ($item['type']) {
                case 'heading':
                    $level = $item['attrs']['level'] ?? 2;
                    $text = self::extractText($item);
                    $html .= "<h{$level}>{$text}</h{$level}>";
                    break;
                case 'paragraph':
                    $text = self::extractText($item);

                    $align = $item['attrs']['textAlign'] ?? 'start';

                    $html .= "<p style='margin:0 0 12px 0; line-height:1.8; text-align:{$align};'>{$text}</p>";
                    break;
                case 'bulletList':
                    $html .= "<ul>";
                    foreach ($item['content'] ?? [] as $li) {
                        $html .= "<li>" . self::extractText($li) . "</li>";
                    }
                    $html .= "</ul>";
                    break;
                case 'orderedList':
                    $html .= "<ol>";
                    foreach ($item['content'] ?? [] as $li) {
                        $html .= "<li>" . self::extractText($li) . "</li>";
                    }
                    $html .= "</ol>";
                    break;
                case 'image':
                    $src = $item['attrs']['src'] ?? '';
                    $html .= "<img src='" . asset('storage/' . $src) . "' style='max-width:100%;' />";
                    break;
                case 'hardBreak':
                    $html .= "<br/>";
                    break;
            }
        }

        return $html;
    }

    public static function extractText($node)
    {
        $text = '';

        if (!empty($node['text'])) {
            return nl2br(e($node['text']));
        }

        foreach ($node['content'] ?? [] as $child) {
            $text .= self::extractText($child);
        }

        return $text;
    }
}
