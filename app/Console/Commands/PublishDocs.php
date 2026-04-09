<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Documentation;

class PublishDocs extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'docs:publish';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Publish all draft documentation';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $count = Documentation::where('status', 'draft')->update(['status' => 'published']);
        
        $this->info("Published {$count} documentation(s)");
        
        if ($count > 0) {
            $this->call('docs:export');
        }
        
        return 0;
    }
}
