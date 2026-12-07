<?php

declare(strict_types=1);

namespace Gesimatic\ActionScheduler\Queue;

final class ActionSchedulerQueue
{
    private const GROUP = 'gesimatic';

    public function scheduleSingle(int $timestamp, string $hook, array $args = []): int|false
    {
        if (!\did_action('action_scheduler_init')) {
            return false;
        }

        return \as_schedule_single_action($timestamp, $hook, $args, self::GROUP);
    }

    public function scheduleRecurring(int $timestamp, int $interval, string $hook, array $args = []): int|false
    {
        if (!\did_action('action_scheduler_init')) {
            return false;
        }

        return \as_schedule_recurring_action($timestamp, $interval, $hook, $args, self::GROUP);
    }

    public function cancel(string $hook, array $args = []): void
    {
        if (\did_action('action_scheduler_init')) {
            \as_unschedule_action($hook, $args, self::GROUP);
        }
    }

    public function cancelAll(string $hook, array $args = []): void
    {
        if (\did_action('action_scheduler_init')) {
            \as_unschedule_all_actions($hook, $args, self::GROUP);
        }
    }
}
