<?php

namespace App\Services;

class MarkdownService
{
    public function parse(string $markdown): string
    {
        $html = $this->escapeHtml($markdown);
        $html = $this->parseBold($html);
        $html = $this->parseItalic($html);
        $html = $this->parseStrikethrough($html);
        $html = $this->parseCode($html);
        $html = $this->parseCodeBlock($html);
        $html = $this->parseBlockquote($html);
        $html = $this->parseUnorderedList($html);
        $html = $this->parseOrderedList($html);
        $html = $this->parseHorizontalRule($html);
        $html = $this->parseImages($html);
        $html = $this->parseLinks($html);
        $html = $this->parseHeadings($html);
        $html = $this->parseParagraphs($html);

        return $html;
    }

    private function escapeHtml(string $text): string
    {
        return htmlspecialchars($text, ENT_QUOTES, 'UTF-8');
    }

    private function parseHeadings(string $text): string
    {
        $text = preg_replace('/^###### (.+)$/m', '<h6>$1</h6>', $text);
        $text = preg_replace('/^##### (.+)$/m', '<h5>$1</h5>', $text);
        $text = preg_replace('/^#### (.+)$/m', '<h4>$1</h4>', $text);
        $text = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $text);
        $text = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $text);
        $text = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $text);
        return $text;
    }

    private function parseBold(string $text): string
    {
        return preg_replace('/\*\*(.+?)\*\*/', '<strong>$1</strong>', $text);
    }

    private function parseItalic(string $text): string
    {
        return preg_replace('/\*(.+?)\*/', '<em>$1</em>', $text);
    }

    private function parseStrikethrough(string $text): string
    {
        return preg_replace('/~~(.+?)~~/', '<del>$1</del>', $text);
    }

    private function parseCode(string $text): string
    {
        return preg_replace('/`(.+?)`/', '<code>$1</code>', $text);
    }

    private function parseCodeBlock(string $text): string
    {
        return preg_replace('/```(\w*)\n(.+?)```/s', '<pre><code class="language-$1">$2</code></pre>', $text);
    }

    private function parseBlockquote(string $text): string
    {
        $text = preg_replace('/^&gt; (.+)$/m', '<blockquote>$1</blockquote>', $text);
        $text = preg_replace('/<\/blockquote>\n<blockquote>/', "\n", $text);
        return $text;
    }

    private function parseUnorderedList(string $text): string
    {
        if (preg_match('/^[\s]*[-*] .+/m', $text)) {
            $text = preg_replace('/(^[\s]*[-*] .+\n?)+/m', function ($matches) {
                $items = preg_split('/\n/', trim($matches[0]));
                $lis = '';
                foreach ($items as $item) {
                    $item = preg_replace('/^[\s]*[-*] /', '', $item);
                    $lis .= '<li>' . $item . '</li>';
                }
                return '<ul>' . $lis . '</ul>';
            }, $text);
        }
        return $text;
    }

    private function parseOrderedList(string $text): string
    {
        if (preg_match('/^[\s]*\d+\. .+/m', $text)) {
            $text = preg_replace('/(^[\s]*\d+\. .+\n?)+/m', function ($matches) {
                $items = preg_split('/\n/', trim($matches[0]));
                $lis = '';
                foreach ($items as $item) {
                    $item = preg_replace('/^[\s]*\d+\. /', '', $item);
                    $lis .= '<li>' . $item . '</li>';
                }
                return '<ol>' . $lis . '</ol>';
            }, $text);
        }
        return $text;
    }

    private function parseHorizontalRule(string $text): string
    {
        return preg_replace('/^---$/m', '<hr>', $text);
    }

    private function parseImages(string $text): string
    {
        return preg_replace_callback('/!\[([^\]]*)\]\(([^)]+)\)/', function ($matches) {
            $url = $this->sanitizeUrl($matches[2]);
            return '<img src="' . $url . '" alt="' . $matches[1] . '">';
        }, $text);
    }

    private function parseLinks(string $text): string
    {
        return preg_replace_callback('/\[([^\]]+)\]\(([^)]+)\)/', function ($matches) {
            $url = $this->sanitizeUrl($matches[2]);
            return '<a href="' . $url . '">' . $matches[1] . '</a>';
        }, $text);
    }

    private function sanitizeUrl(string $url): string
    {
        $allowedProtocols = ['http://', 'https://', 'mailto:'];
        foreach ($allowedProtocols as $protocol) {
            if (str_starts_with(strtolower($url), $protocol)) {
                return $url;
            }
        }
        return '#';
    }

    private function parseParagraphs(string $text): string
    {
        $blocks = preg_split('/\n{2,}/', $text);
        $result = [];
        foreach ($blocks as $block) {
            $block = trim($block);
            if (empty($block)) continue;
            if (preg_match('/^<(h[1-6]|ul|ol|li|blockquote|pre|hr|table)/', $block)) {
                $result[] = $block;
            } else {
                $result[] = '<p>' . str_replace("\n", '<br>', $block) . '</p>';
            }
        }
        return implode("\n", $result);
    }
}