<?php
declare(strict_types=1);
require __DIR__ . '/Workflow.php';
use Portfolio\Workflow\{Stage, Role, Workflow};

$allowed = [
    [Stage::Draft, Stage::InReview, Role::Author],
    [Stage::InReview, Stage::Draft, Role::Reviewer],
    [Stage::InReview, Stage::Approved, Role::Reviewer],
];
$count = 0;
foreach (Stage::cases() as $from) {
    foreach (Stage::cases() as $to) {
        foreach (Role::cases() as $role) {
            $expected = in_array([$from, $to, $role], $allowed, true);
            try {
                $actual = Workflow::transition($from, $to, $role) === $to;
            } catch (DomainException) {
                $actual = false;
            }
            if ($actual !== $expected) {
                throw new RuntimeException('Unexpected transition result.');
            }
            ++$count;
        }
    }
}
echo "$count transition cases passed.\n";
