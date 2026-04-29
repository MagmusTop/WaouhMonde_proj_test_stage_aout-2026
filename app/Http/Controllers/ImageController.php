<?php

namespace App\Http\Controllers;

use App\Models\Image;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

/** @var \Illuminate\Filesystem\FilesystemAdapter $disk */
class ImageController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    /*public function show(Request $request, Image $image)
    {
        //
    // Vérifie que l'utilisateur connecté peut voir cet avatar
    if ($request->user()==$image->user_id){
    
    $path = $image->filepath;

    if (!$path || !Storage::disk('private')->exists($path)) {
        abort(404);
    }

    // Récupère le flux du fichier
    $stream = Storage::disk('private')->mimeType($path);
;
    $mime = Storage::disk('private')->mimeType($path);
    }
    return response()->stream(function () use ($stream) {
        fpassthru($stream);
    }, 200, [
        'Content-Type' => $mime,
        'Content-Disposition' => 'inline; filename="'.basename($path).'"',
        'Cache-Control' => 'no-store, no-cache, must-revalidate',
    ]);
}
*/

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Image $image)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Image $image)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Image $image)
    {
        //
    }
}
