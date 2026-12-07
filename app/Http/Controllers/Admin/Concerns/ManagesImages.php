<?php

namespace App\Http\Controllers\Admin\Concerns;

use Illuminate\Http\Request;
use Spatie\MediaLibrary\HasMedia;

trait ManagesImages
{
    protected function saveImages(HasMedia $entry, Request $request): void
    {
        $media = $entry->getMedia('images')->keyBy('id');

        foreach ($request->input('removed_media', []) as $id) {
            if ($item = $media->get($id)) {
                $item->delete();
                $media->forget($id);
            }
        }

        $order = 1;
        foreach ($request->input('existing_media', []) as $id) {
            if ($item = $media->pull($id)) {
                $item->order_column = $order++;
                $item->save();
            }
        }
        // Keep any media omitted from the request rather than deleting it.
        foreach ($media as $item) {
            $item->order_column = $order++;
            $item->save();
        }

        foreach ($request->file('new_images', []) as $file) {
            $entry->addMedia($file)->toMediaCollection('images');
        }
    }
}
