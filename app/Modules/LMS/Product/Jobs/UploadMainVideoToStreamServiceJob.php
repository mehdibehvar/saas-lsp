<?php

namespace App\Modules\LMS\Product\Jobs;

use App\Modules\LMS\Product\Entities\Product;
use App\Modules\LMS\Product\Exceptions\Business\ProductApplicationException;
use App\Modules\LMS\Product\Services\UploadMainVideosToStreamingService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class UploadMainVideoToStreamServiceJob implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public function __construct(private readonly Product $product)
    {
    }

    public function handle()
    {
        if (!$this->product->stream_id || !$this->product->stream_service) {
            throw ProductApplicationException::productMustHaveStreamIdAndService();
        }

        (new UploadMainVideosToStreamingService($this->product))->upload();
    }
}
