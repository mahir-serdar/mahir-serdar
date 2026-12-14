<?php

declare(strict_types=1);

require __DIR__ . '/OutputValidationResult.php';

use App\Modules\Gino\Services\Validation\OutputValidationResult as Result;

$count = 0;
function check(bool $condition, string $message): void
{
    global $count;
    if (!$condition) {
        throw new RuntimeException($message);
    }
    ++$count;
}

$default = new Result();
check($default->isClean(), 'Default is clean');
check($default->toArray() === [
    'action' => 'pass', 'violations' => [], 'domain_adherence' => 1.0,
    'retrieval_support' => 1.0, 'warning_message' => null,
    'is_clean' => true, 'metadata' => [],
], 'Default serialization');
check(!(new Result(violations: ['synthetic violation']))->isClean(), 'Violations prevent clean status');
foreach ([Result::ACTION_WARN, Result::ACTION_CONSTRAIN, Result::ACTION_BLOCK] as $action) {
    $result = new Result(action: $action);
    check(!$result->isClean(), 'Non-pass action is not clean: ' . $action);
    check($result->toArray()['action'] === $action, 'Action round trip: ' . $action);
}
$result = new Result(
    action: Result::ACTION_CONSTRAIN,
    violations: ['synthetic issue'],
    domainAdherence: 0.75,
    retrievalSupport: 0.5,
    warningMessage: 'Synthetic warning',
    constrainedContent: 'Synthetic replacement',
    metadata: ['example' => true],
);
check($result->toArray() === [
    'action' => 'constrain', 'violations' => ['synthetic issue'],
    'domain_adherence' => 0.75, 'retrieval_support' => 0.5,
    'warning_message' => 'Synthetic warning', 'is_clean' => false,
    'metadata' => ['example' => true],
], 'Populated serialization');
check($result->constrainedContent === 'Synthetic replacement', 'Replacement remains accessible');
check(!array_key_exists('constrained_content', $result->toArray()), 'Replacement omitted from serialization');
echo "$count checks passed\n";
