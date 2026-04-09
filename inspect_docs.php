<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';
$kernel = app()->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\Documentation;

foreach ([5, 6] as $id) {
    $doc = Documentation::with('comments.user')->find($id);
    if ($doc) {
        echo sprintf("doc=%d title=%s comments=%d\n", $doc->id, $doc->title, $doc->comments->count());
        foreach ($doc->comments as $comment) {
            echo sprintf("  comment=%d user=%s role=%s text=%s\n", $comment->id, $comment->user?->name ?? 'null', $comment->user?->role ?? 'null', substr($comment->comment, 0, 40));
        }
    } else {
        echo "missing doc $id\n";
    }
}
