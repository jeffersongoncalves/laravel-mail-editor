<?php

use JeffersonGoncalves\MailEditor\Blocks\ButtonBlock;
use JeffersonGoncalves\MailEditor\Blocks\HeadingBlock;
use JeffersonGoncalves\MailEditor\Blocks\TestimonialBlock;
use JeffersonGoncalves\MailEditor\Support\LinkChecker;

it('renders the heading level given as "h2" or 2', function (mixed $level, string $tag, string $size) {
    $html = (new HeadingBlock)->render(['text' => 'Title', 'level' => $level]);

    expect($html)
        ->toContain("<{$tag} ")
        ->toContain("</{$tag}>")
        ->toContain("font-size:{$size}px");
})->with([
    'default h2' => ['h2', 'h2', '24'],
    'h3 string' => ['h3', 'h3', '20'],
    'uppercase' => ['H4', 'h4', '16'],
    'integer' => [1, 'h1', '32'],
]);

it('renders the block default heading level as h2', function () {
    $html = (new HeadingBlock)->render(HeadingBlock::defaultProps() + ['text' => 'Title']);

    expect($html)->toContain('<h2 ')->not->toContain('<h1 ');
});

it('renders the testimonial author and role from the block defaults keys', function () {
    $html = (new TestimonialBlock)->render(['quote' => 'Great', 'author' => 'Ann Lee', 'role' => 'CEO']);

    expect($html)->toContain('Ann Lee')->toContain('CEO');
});

it('still renders the legacy author_name and author_role keys', function () {
    $html = (new TestimonialBlock)->render(['quote' => 'Great', 'author_name' => 'Bob', 'author_role' => 'CTO']);

    expect($html)->toContain('Bob')->toContain('CTO');
});

it('renders the button table attributes unescaped', function () {
    $auto = (new ButtonBlock)->render(['text' => 'Go', 'url' => 'https://example.com', 'align' => 'left']);
    $full = (new ButtonBlock)->render(['text' => 'Go', 'url' => 'https://example.com', 'width' => 'full']);

    expect($auto)->toContain('style="margin:0 auto;" align="left"')->not->toContain('&quot;');
    expect($full)->toContain('width="100%" style="width:100%;"');
});

it('escapes the button align value', function () {
    $html = (new ButtonBlock)->render(['text' => 'Go', 'url' => 'https://example.com', 'align' => '"><script>x</script>']);

    expect($html)->not->toContain('<script>x</script>');
});

it('extracts the video-thumb video URL', function () {
    $urls = (new LinkChecker)->extractUrls([
        ['type' => 'video-thumb', 'props' => ['video_url' => 'https://example.com/video', 'thumb_src' => 'https://example.com/thumb.jpg']],
    ]);

    expect(array_column($urls, 'url'))->toBe(['https://example.com/video', 'https://example.com/thumb.jpg']);
});
