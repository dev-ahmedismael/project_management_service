<?php

use Illuminate\Support\Str;

if (!function_exists('HandelSingleMedia')) {
    function HandelSingleMedia($model, $file, $collection, $update = false)
    {
        if (! $file) return;

        $update && $model->clearMediaCollection($collection);

        $safeFileName = Str::uuid() . '.' . $file->getClientOriginalExtension();

        return $model->addMedia($file)
            ->usingFileName($safeFileName)
            ->toMediaCollection($collection);
    }
}