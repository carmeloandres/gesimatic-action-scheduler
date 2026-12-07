<?php

declare(strict_types=1);

namespace Gesimatic\ActionScheduler\Core;

use Gesimatic\ActionScheduler\Queue\ActionSchedulerQueue;

final class Core
{
    private static ?self $instance = null;
    private ?ActionSchedulerQueue $queue = null;

    private function __construct()
    {
        require_once GESIMATIC_ACTION_SCHEDULER_PATH . 'vendor/woocommerce/action-scheduler/action-scheduler.php';
    }

    public static function instance(): self
    {
        return self::$instance ??= new self();
    }

    public function get_queue(): ActionSchedulerQueue
    {
        return $this->queue ??= new ActionSchedulerQueue();
    }
}
