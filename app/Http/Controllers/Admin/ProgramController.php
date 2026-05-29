<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Program;
use App\Traits\HasBase64Image;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class ProgramController extends Controller
{
    public function index()
    {
        $programs = Program::orderBy('order')->get();
        return view('admin.programs.index', compact('programs'));
    }

    public function create()
    {
        return view('admin.programs.form', ['program' => new Program()]);
    }

    public function store(Request $request)
    {
        $data = $this->validateProgram($request);
        $data['slug']     = Str::slug($data['title']);
        $data['benefits'] = $this->parseBenefits($request->input('benefits_raw', ''));

        if ($request->hasFile('image')) {
            $data['image'] = Program::fileToBase64($request->file('image'));
        }

        Program::create($data);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program berhasil ditambahkan.');
    }

    public function edit(Program $program)
    {
        return view('admin.programs.form', compact('program'));
    }

    public function update(Request $request, Program $program)
    {
        $data = $this->validateProgram($request, $program->id);
        $data['slug']     = Str::slug($data['title']);
        $data['benefits'] = $this->parseBenefits($request->input('benefits_raw', ''));

        if ($request->hasFile('image')) {
            $data['image'] = Program::fileToBase64($request->file('image'));
        }

        if ($request->boolean('remove_image')) {
            $data['image'] = null;
        }

        $program->update($data);

        return redirect()->route('admin.programs.index')
            ->with('success', 'Program berhasil diperbarui.');
    }

    public function destroy(Program $program)
    {
        $program->delete();
        return redirect()->route('admin.programs.index')
            ->with('success', 'Program berhasil dihapus.');
    }

    public function updateOrder(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $index => $id) {
            Program::where('id', $id)->update(['order' => $index]);
        }
        return response()->json(['success' => true]);
    }

    private function validateProgram(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'title'       => 'required|string|max:120',
            'tagline'     => 'nullable|string|max:200',
            'icon'        => 'required|string|max:50',
            'color'       => 'required|string|max:20',
            'description' => 'required|string',
            'order'       => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp|max:3072',
        ]);
    }

    private function parseBenefits(string $raw): array
    {
        return array_values(array_filter(array_map('trim', explode("\n", $raw))));
    }
}
