<?php
declare(strict_types=1);

require __DIR__ . '/SurveyHelper.php';
require __DIR__ . '/ApiSurveyType.php';
require __DIR__ . '/ValidatorHelper.php';

$count = 0;
function check(bool $condition, string $message): void
{
    global $count;
    if (!$condition) {
        throw new RuntimeException($message);
    }
    ++$count;
}

$expected = [
    'text' => ['Text', 'TextAnswer'],
    'textarea' => ['TextArea', 'TextAnswer'],
    'select' => ['singleOption', 'multipleOption'],
    'radio' => ['singleOption', 'singleOption'],
    'check' => ['multipleOption', 'multipleOption'],
];
foreach ($expected as $input => [$survey, $api]) {
    check(get_question_type_convert($input) === $survey, "Survey mapping: $input");
    check(api_get_survey_type_convert($input) === $api, "API mapping: $input");
}

// Synthetic stand-in for an object exposing Laravel MessageBag's all() contract.
// This does not test Laravel validation rules or HTTP responses.
final class SyntheticErrors
{
    public function __construct(private array $messages) {}
    public function all(): array { return $this->messages; }
}

check(validator_error_json(new SyntheticErrors([])) === [], 'No errors');
check(validator_error_json(new SyntheticErrors(['Required'])) === ['Required'], 'Single message');
check(validator_error_json(new SyntheticErrors(['First', 'İkinci', 'First'])) === ['First', 'İkinci', 'First'], 'Order, Unicode and duplicates retained');
check(validator_error_json(new SyntheticErrors([5 => 'First', 9 => 'Second'])) === ['First', 'Second'], 'Sequential keys');
echo "$count checks passed\n";
