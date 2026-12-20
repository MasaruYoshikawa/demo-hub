<?php

namespace App\Http\Controllers;

use App\Models\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\DemoRequest;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class DemoController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request): View
    {

        // $demos = Demo::paginate();
        $demos = Demo::with('song')->paginate();

        return view('demo.index', compact('demos'))
            ->with('i', ($request->input('page', 1) - 1) * $demos->perPage());
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create(): View
    {
        $demo = new Demo();

        return view('demo.create', compact('demo'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(DemoRequest $request): RedirectResponse
    {
        Demo::create($request->validated());

        return Redirect::route('demos.index')
            ->with('success', 'Demo created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show($id): View
    {
        $demo = Demo::find($id);

        return view('demo.show', compact('demo'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id): View
    {
        $demo = Demo::find($id);

        return view('demo.edit', compact('demo'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(DemoRequest $request, Demo $demo): RedirectResponse
    {
        $demo->update($request->validated());

        return Redirect::route('demos.index')
            ->with('success', 'Demo updated successfully');
    }

    public function destroy($id): RedirectResponse
    {
        Demo::find($id)->delete();

        return Redirect::route('demos.index')
            ->with('success', 'Demo deleted successfully');
    }

    /**
     * Stream a private demo audio file (or browser-safe preview) with Range support.
     */
    public function play(Request $request, Demo $demo)
    {
        $userId = Auth::id();
        $canPlay = $demo->user_id === $userId || ($demo->song && $demo->song->isAccessibleBy($userId));

        abort_unless($canPlay, 403);

        $path = $demo->playbackPath($request->boolean('original'));
        abort_unless($path && Storage::disk('local')->exists($path), 404);

        $fullPath = Storage::disk('local')->path($path);
        $ext = strtolower(pathinfo($path, PATHINFO_EXTENSION));
        $mimeTypes = [
            'mp3' => 'audio/mpeg',
            'm4a' => 'audio/mp4',
            'mp4' => 'audio/mp4',
            'aac' => 'audio/aac',
            'flac' => 'audio/flac',
            'wav' => 'audio/wav',
            'ogg' => 'audio/ogg',
            'aiff' => 'audio/aiff',
            'aif' => 'audio/aiff',
            'wma' => 'audio/x-ms-wma',
        ];
        $mimeType = $mimeTypes[$ext] ?? (Storage::disk('local')->mimeType($path) ?: 'application/octet-stream');

        return response()->file($fullPath, [
            'Content-Type' => $mimeType,
            'Accept-Ranges' => 'bytes',
        ]);
    }
}
