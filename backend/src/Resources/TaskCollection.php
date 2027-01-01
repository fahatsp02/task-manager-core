<?php

declare(strict_types=1);

namespace TaskManager\Resources;

final class TaskCollection
{
    public static function make(array $tasks, array $pagination): array
    {
        return ['data' => array_map(fn (array $task) => TaskResource::make($task), $tasks), 'pagination' => $pagination];
    }
}
