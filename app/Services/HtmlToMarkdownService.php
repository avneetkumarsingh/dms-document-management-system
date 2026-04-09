<?php

namespace App\Services;

class HtmlToMarkdownService
{
    /**
     * Convert HTML content to markdown
     */
    public function convert($html)
    {
        if (!$html) {
            return '';
        }

        // Decode HTML entities first
        $text = html_entity_decode($html, ENT_QUOTES | ENT_HTML5);
        
        // Specific replacements for common HTML tags
        // Replace heading tags with markdown
        $text = preg_replace('/<h1>(.*?)<\/h1>/is', "\n# $1\n", $text);
        $text = preg_replace('/<h2>(.*?)<\/h2>/is', "\n## $1\n", $text);
        $text = preg_replace('/<h3>(.*?)<\/h3>/is', "\n### $1\n", $text);
        $text = preg_replace('/<h4>(.*?)<\/h4>/is', "\n#### $1\n", $text);
        
        // Replace paragraph tags with line breaks
        $text = preg_replace('/<\/?p>/is', "\n", $text);
        
        // Replace br tags with line breaks
        $text = preg_replace('/<br\s*\/?>/is', "\n", $text);
        
        // Replace strong/bold with markdown
        $text = preg_replace('/<strong>(.*?)<\/strong>/is', "**$1**", $text);
        $text = preg_replace('/<b>(.*?)<\/b>/is', "**$1**", $text);
        
        // Replace em/italic with markdown
        $text = preg_replace('/<em>(.*?)<\/em>/is', "*$1*", $text);
        $text = preg_replace('/<i>(.*?)<\/i>/is', "*$1*", $text);
        
        // Replace lists
        $text = preg_replace('/<li>(.*?)<\/li>/is', "- $1", $text);
        $text = preg_replace('/<ul>(.*?)<\/ul>/is', "$1", $text);
        $text = preg_replace('/<ol>(.*?)<\/ol>/is', "$1", $text);
        
        // Replace images - convert img tags to markdown links
        $text = preg_replace_callback(
            '/<img[^>]+src=["\']([^"\']+)["\'][^>]*>/is',
            function ($matches) {
                $src = trim($matches[1]);
                $alt = 'Image';

                if (preg_match('/alt=["\']([^"\']*)["\']/', $matches[0], $altMatch)) {
                    $altText = trim($altMatch[1]);
                    if ($altText !== '') {
                        $alt = $altText;
                    }
                }

                return '![' . $alt . '](' . $src . ')';
            },
            $text
        );

        // Remove all remaining HTML tags
        $text = strip_tags($text);

        // Normalize storage image links to use root storage paths
        $text = preg_replace_callback(
            '/!\[([^\]]*)\]\((?:https?:\/\/[^\/]+)?(\/storage\/[^)\s]+)\)/',
            function ($matches) {
                $altText = trim($matches[1]) ?: 'Image';
                return '![' . $altText . '](' . $matches[2] . ')';
            },
            $text
        );

        // Fix common HTML entities
        $text = str_replace('&nbsp;', ' ', $text);
        $text = str_replace('&amp;', '&', $text);
        $text = str_replace('&lt;', '<', $text);
        $text = str_replace('&gt;', '>', $text);
        $text = str_replace('&quot;', '"', $text);
        $text = str_replace('&#039;', "'", $text);
        
        // Normalize storage image markdown links to root storage paths
        $text = preg_replace_callback(
            '/!\[([^\]]*)\]\((?:https?:\/\/[^\/]+)?(\/storage\/[^)]+)\)/',
            function ($matches) {
                $altText = trim($matches[1]) ?: 'Image';
                return '![' . $altText . '](' . $matches[2] . ')';
            },
            $text
        );

        // Clean up multiple consecutive line breaks
        $text = preg_replace('/\n{4,}/', "\n\n", $text);
        
        // Clean up excessive spaces within lines
        $text = preg_replace('/ {2,}/', ' ', $text);
        
        // Trim whitespace
        $text = trim($text);

        return $text;
    }
}
