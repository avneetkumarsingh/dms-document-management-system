<?php

namespace App\Http\Controllers;

use App\Models\Project;
use Illuminate\Http\Request;

class DocUploadController extends Controller
{
    public function index(Request $request, Project $project){
        $path = $request->file('file')->store(
  "docs/{$project->slug}", 'public'
);

return response()->json([
  'location' => asset("storage/$path")
]);

    }
}
