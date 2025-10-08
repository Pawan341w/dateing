<?php
namespace App\Http\Controllers\API;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Jobs\UploadMediaJob;

class MediaController extends Controller
{
    public function upload(Request $request)
    {
        $request->validate([
            'file'=>'required|file',
            'type'=>'required|in:reel,post,story',
            'subfolder'=>'nullable|in:videos,photos,thumbnails'
        ]);

        $file = $request->file('file');
        $type = $request->type;
        $subfolder = $request->subfolder ?? 'others';

        $folder = $type.'/'.$subfolder;

        $url = null;

        UploadMediaJob::dispatch($file, $folder, function($uploadedUrl) use (&$url){
            $url = $uploadedUrl;
        });

        return response()->json([
            'success'=>true,
            'url'=>$url,
            'folder'=>$folder
        ]);
    }
}
