<?php
declare(strict_types=1);

require __DIR__ . '/PlaceholderParser.php';

use Portfolio\NivoraForm\PlaceholderParser as Parser;

$count = 0;
function check(bool $ok, string $message): void
{
    global $count;
    if (!$ok) {
        throw new RuntimeException($message);
    }
    ++$count;
}

$fields = [[
    ['name' => 'name', 'value' => 'Synthetic <example> & "quoted"'],
    ['name' => 'zero', 'value' => 0],
    ['name' => 'choices', 'values' => [
        ['selected' => true, 'label' => 'First'],
        ['selected' => false, 'label' => 'Ignored'],
        ['selected' => true, 'value' => 'Second'],
        ['selected' => 1, 'label' => 'Not boolean true'],
        ['label' => 'Unselected'],
    ]],
    ['name' => 'array_value', 'value' => ['a', 2]],
    ['name' => 'empty', 'value' => null],
    ['name' => 'repeat', 'value' => 'one'],
], [
    ['name' => 'repeat', 'value' => 'two'],
    ['name' => 'nested', 'value' => '[zero]'],
    ['name' => 'invalid key', 'value' => 'hidden'],
    ['name' => 99, 'value' => 'hidden'],
    ['value' => 'hidden'],
    null,
], 'invalid group'];

check(Parser::parse('[name]', $fields) === 'Synthetic <example> & "quoted"', 'Plain text');
check(Parser::parse('[zero]', $fields) === '0', 'Zero survives');
check(Parser::parse('[choices]', $fields) === 'First, Second', 'Strict selected flags and label fallback');
check(Parser::parse('[array_value]', $fields) === '["a",2]', 'Array serialization');
check(Parser::parse('[empty]', $fields) === '', 'Null is empty');
check(Parser::parse('[repeat]', $fields) === 'two', 'Last field wins');
check(Parser::parse('[nested]', $fields) === '[zero]', 'No recursive expansion');
check(Parser::parse('[unknown] [invalid key]', $fields) === '[unknown] [invalid key]', 'Unknown placeholder retained');
check(Parser::availablePlaceholders($fields) === ['name','zero','choices','array_value','empty','repeat','nested'], 'Key allowlist');
check(Parser::parseHtmlText('<b>[name]</b>', $fields) === '&lt;b&gt;Synthetic &lt;example&gt; &amp; &quot;quoted&quot;&lt;/b&gt;', 'Escapes template and data');
check(Parser::parseHtmlText('[value]', [[['name'=>'value','value'=>'<script>demo</script>']]]) === '&lt;script&gt;demo&lt;/script&gt;', 'No executable HTML');
check(Parser::parse('[name]', []) === '[name]', 'Empty fields');
check(Parser::parse('**[zero]**', $fields) === '**0**', 'No raw bold conversion');
echo "$count checks passed\n";
