<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Activity;
use Illuminate\Http\Request;

class ActivityController extends Controller
{
    public function index()
    {
        $activities = Activity::orderBy('year', 'desc')->orderBy('order')->paginate(20);
        return view('admin.activities.index', compact('activities'));
    }

    public function create()
    {
        return view('admin.activities.form', ['activity' => new Activity()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateActivity($request);
        if ($request->hasFile('image')) {
            $data['image'] = Activity::fileToBase64($request->file('image'));
        }
        Activity::create($data);
        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil ditambahkan.');
    }

    public function edit(Activity $activity)
    {
        return view('admin.activities.form', compact('activity'));
    }

    public function update(Request $request, Activity $activity)
    {
        $data = $this->validateActivity($request);
        if ($request->hasFile('image')) {
            $data['image'] = Activity::fileToBase64($request->file('image'));
        }
        if ($request->boolean('remove_image')) {
            $data['image'] = null;
        }
        // Reset slug jika title berubah agar auto-generate ulang
        if ($data['title'] !== $activity->title) {
            $data['slug'] = null;
        }
        $activity->update($data);
        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil diperbarui.');
    }

    public function destroy(Activity $activity)
    {
        $activity->delete();
        return redirect()->route('admin.activities.index')
            ->with('success', 'Kegiatan berhasil dihapus.');
    }

    private function validateActivity(Request $request): array
    {
        return $request->validate([
            'title'       => 'required|string|max:200',
            'year'        => 'required|digits:4',
            'location'    => 'nullable|string|max:100',
            'description' => 'required|string',
            'content'     => 'nullable|string',
            'tags'        => 'nullable|string|max:200',
            'is_active'   => 'nullable|boolean',
            'order'       => 'nullable|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);
    }
}
