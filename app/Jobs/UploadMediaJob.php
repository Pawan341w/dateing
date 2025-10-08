<?php

namespace App\Jobs;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use Illuminate\Support\Facades\Storage;

class UploadMediaJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public $file;
    public $folder;
    public $callback;

    public function __construct($file, $folder, $callback)
    {
        $this->file = $file;
        $this->folder = $folder;
        $this->callback = $callback;
    }

    public function handle()
    {
        $filename = time().'_'.$this->file->getClientOriginalName();
        $storedPath = $this->file->storeAs($this->folder, $filename, 'public');
        $url = url(Storage::url($storedPath));

        if (is_callable($this->callback)) {
            ($this->callback)($url);
        }
    }
}
