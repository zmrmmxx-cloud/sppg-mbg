<?php
$ch = curl_init();
curl_setopt($ch, CURLOPT_URL, "https://www.bgn.go.id/news/artikel/");
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_FOLLOWLOCATION, true);
curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
curl_setopt($ch, CURLOPT_USERAGENT, 'Mozilla/5.0 (Windows NT 10.0; Win64; x64) AppleWebKit/537.36 (KHTML, like Gecko) Chrome/120 Safari/537.36');
$html = curl_exec($ch);
curl_close($ch);

if ($html) {
    libxml_use_internal_errors(true);
    $dom = new DOMDocument();
    $dom->loadHTML($html);
    libxml_clear_errors();
    $xpath = new DOMXPath($dom);
    
    // Find all 'a' tags where href is just a slug (no slashes, no dots, length > 20)
    $nodes = $xpath->query('//a[not(contains(@href, "/")) and not(contains(@href, ".")) and string-length(@href) > 20]');
    echo "Found " . $nodes->length . " article link nodes.\n";
    $printed = 0;
    foreach ($nodes as $node) {
        $parent = $node->parentNode;
        while ($parent && $parent->nodeName !== 'div' && $parent->nodeName !== 'li' && $parent->nodeName !== 'article' && $parent->nodeName !== 'body') {
            $parent = $parent->parentNode;
        }
        if ($parent && $printed < 1) {
            echo "--- ARTICLE CONTAINER HTML ---\n";
            echo $dom->saveHTML($parent) . "\n";
            $printed++;
        }
    }
}
?>
