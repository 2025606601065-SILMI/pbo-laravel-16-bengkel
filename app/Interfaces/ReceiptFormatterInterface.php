<?php

namespace App\Interfaces;

use App\Models\WorkOrder;

interface ReceiptFormatterInterface
{
    public function format(WorkOrder $workOrder): string;

    public function getChannelName(): string;
}
