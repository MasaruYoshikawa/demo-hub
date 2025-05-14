<?php

namespace App\Http\Controllers;

use App\Models\Demo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use App\Http\Requests\DemoRequest;
use Illuminate\Support\Facades\Redirect;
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
}
