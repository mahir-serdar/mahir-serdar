<?php
declare(strict_types=1);

namespace Portfolio\Workflow;

enum Stage: string
{
    case Draft = 'draft';
    case InReview = 'in_review';
    case Approved = 'approved';
}

enum Role: string
{
    case Author = 'author';
    case Reviewer = 'reviewer';
}

final class Workflow
{
    public static function transition(Stage $from, Stage $to, Role $role): Stage
    {
        $allowed = match ([$from, $to, $role]) {
            [Stage::Draft, Stage::InReview, Role::Author],
            [Stage::InReview, Stage::Draft, Role::Reviewer],
            [Stage::InReview, Stage::Approved, Role::Reviewer] => true,
            default => false,
        };
        if (!$allowed) {
            throw new \DomainException('Transition not allowed.');
        }
        return $to;
    }
}
