<?php
declare(strict_types=1);
require __DIR__ . '/Template.php';
use Portfolio\Forms\Template;

$cases = [
    ['Hello {{name}}', ['name' => 'Demo'], 'Hello Demo'],
    ['{{count}}', ['count' => 0], '0'],
    ['{{missing}}', [], '{{missing}}'],
    ['<b>{{name}}</b>', ['name' => '<script>'], '&lt;b&gt;&lt;script&gt;&lt;/b&gt;'],
    ['{{name}}', ['name' => 'A & B "C"'], 'A &amp; B &quot;C&quot;'],
    ['{{name}}', ['name' => '{{other}}', 'other' => 'no'], '{{other}}'],
    ['{{name}}', ['name' => ['x']], InvalidArgumentException::class],
];
foreach ($cases as [$template, $fields, $expected]) {
    try {
        $actual = Template::render($template, $fields);
    } catch (Throwable $error) {
        $actual = $error::class;
    }
    if ($actual !== $expected) {
        throw new RuntimeException('Unexpected template result.');
    }
}
echo count($cases) . " rendering cases passed.\n";
