<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\HomePage;
use Illuminate\Http\Request;

class HomePageController extends Controller
{
    public function index()
    {
        $homepages = HomePage::get();
        return view('admin.homepages.index', compact('homepages'));
    }

    public function create()
    {
        return view('admin.homepages.create');
    }

    public function store(Request $request)
    {

        $validated = $request->validate([
            'title.en' => 'nullable|string|max:255',
            'title.kh' => 'nullable|string|max:255',
            'title.cn' => 'nullable|string|max:255',

            'sub_title.en' => 'nullable|string|max:255',
            'sub_title.kh' => 'nullable|string|max:255',
            'sub_title.cn' => 'nullable|string|max:255',
        ]);


        HomePage::create([
            'title' => [
                'en' => $validated['title']['en'],
                'kh' => $validated['title']['kh'],
                'cn' => $validated['title']['cn'],
            ],
            'sub_title' => [
                'en' => $validated['sub_title']['en'] ?? '',
                'kh' => $validated['sub_title']['kh'] ?? '',
                'cn' => $validated['sub_title']['cn'] ?? '',
            ],
        ]);

        return redirect()->route('homepage.index')
            ->with('success', 'Homepage content created successfully.');
    }

    public function edit(string $id)
    {
        $homepage = HomePage::findOrFail($id);
        return view('admin.homepages.edit', compact('homepage'));
    }

    public function update(Request $request, string $id)
    {
        $homepage = HomePage::findOrFail($id);

        $validated = $request->validate([
            'title.en' => 'nullable|string|max:255',
            'title.kh' => 'nullable|string|max:255',
            'title.cn' => 'nullable|string|max:255',

            'sub_title.en' => 'nullable|string|max:255',
            'sub_title.kh' => 'nullable|string|max:255',
            'sub_title.cn' => 'nullable|string|max:255',
        ]);

        $data = [
            'title' => [
                'en' => $validated['title']['en'],
                'kh' => $validated['title']['kh'],
                'cn' => $validated['title']['cn'],
            ],
            'sub_title' => [
                'en' => $validated['sub_title']['en'] ?? '',
                'kh' => $validated['sub_title']['kh'] ?? '',
                'cn' => $validated['sub_title']['cn'] ?? '',
            ],
        ];

        $i = $homepage->update($data);

        return $i
            ? redirect()->route('homepage.index')->with('success', 'Homepage has been updated successfully!')
            : redirect()->back()->with('error', 'Failed to update Homepage.')->withInput();
    }
}
