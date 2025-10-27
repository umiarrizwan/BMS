<?php
namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Blog;
use Carbon\Carbon;

class PublishScheduledBlogs extends Command
{
    protected $signature = 'blogs:publish-scheduled';
    protected $description = 'Publish blogs that are scheduled and their publish time has arrived';

    public function handle()
    {
        $now = Carbon::now();

        $blogs = Blog::where('status', 'published')
                     ->whereNotNull('published_at')
                     ->where('published_at', '<=', $now)
                     ->get();

        foreach ($blogs as $blog) {
            // If status is already published, just continue
            // (optional: you could change status to "live" instead of published)
            $this->info("Blog published: {$blog->title}");
        }

        return 0;
    }
}
