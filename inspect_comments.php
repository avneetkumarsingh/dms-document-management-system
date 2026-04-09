<?php
require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';
$kernel = app()->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();
use App\Models\DocumentationComment;
use App\Models\Documentation;
use App\Models\User;

$comments = DocumentationComment::with(['documentation', 'user'])->get();
echo 'comments=' . $comments->count() . PHP_EOL;
foreach ($comments as $c) {
    $doc = $c->documentation;
    $user = $c->user;
    echo sprintf("%d doc=%d status=%s title=%s user=%s role=%s comment=%s\n",
        $c->id,
        $c->documentation_id,
        $doc?->status ?? 'null',
        $doc?->title ?? 'null',
        $user?->name ?? 'null',
        $user?->role ?? 'null',
        substr($c->comment, 0, 40)
    );
}
