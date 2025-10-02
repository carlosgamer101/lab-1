<?php

$dom = new DOMDocument();

$html = "
<!DOCTYPE html>
<html>
<body>
   <div id='main-content'>
<h1>Welcome</h1>
<p>This is the first paragraph.</p>
<p>This is the second paragraph.</p>
<a href='https://example.com'>Example Link</a>
</div>
</body>
</html>"; 

$dom->loadHTML($html);

// Get all elements by tag name
$headings = $dom->getElementsByTagName("h1");
// Loop through found elements
foreach ($headings as $heading) {
echo $heading->textContent; // Get the text content
}
// Get element by ID
$element = $dom->getElementById("main-content");

// Get all paragraphs
$paragraphs = $dom->getElementsByTagName("p");
// Access the first paragraph (index 0)
$firstParagraph = $paragraphs->item(0);
echo $firstParagraph->textContent;
// Access the second paragraph (index 1)
$secondParagraph = $paragraphs->item(1);
echo $secondParagraph->textContent;
// Check how many elements were found
$count = $paragraphs->length;
echo "Found $count paragraphs";

// Get all links
$links = $dom->getElementsByTagName("a");
// Loop through links and get their href attributes
foreach ($links as $link) {
$url = $link->getAttribute("href");
$text = $link->textContent;
echo "Link: $text ($url)\n";
}
// Get a specific attribute from an element
$element = $dom->getElementById("main-content");
$class = $element->getAttribute("class");