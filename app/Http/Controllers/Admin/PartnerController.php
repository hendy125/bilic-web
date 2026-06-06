<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Partner;
use Illuminate\Http\Request;

class PartnerController extends Controller
{
    public function index()
    {
        $partners = Partner::orderBy('order')->get();
        return view('admin.partners.index', compact('partners'));
    }

    public function create()
    {
        return view('admin.partners.form', ['partner' => new Partner()]);
    }

    public function store(Request $request)
    {
        $data = $this->validatePartner($request);

        if ($request->hasFile('logo')) {
            $data['logo'] = Partner::fileToBase64($request->file('logo'));
        }

        Partner::create($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Mitra berhasil ditambahkan.');
    }

    public function edit(Partner $partner)
    {
        return view('admin.partners.form', compact('partner'));
    }

    public function update(Request $request, Partner $partner)
    {
        $data = $this->validatePartner($request, $partner->id);

        if ($request->hasFile('logo')) {
            $data['logo'] = Partner::fileToBase64($request->file('logo'));
        }

        if ($request->boolean('remove_logo')) {
            $data['logo'] = null;
        }

        $partner->update($data);

        return redirect()->route('admin.partners.index')
            ->with('success', 'Mitra berhasil diperbarui.');
    }

    public function destroy(Partner $partner)
    {
        $partner->delete();
        return redirect()->route('admin.partners.index')
            ->with('success', 'Mitra berhasil dihapus.');
    }

    public function updateOrder(Request $request)
    {
        $request->validate(['order' => 'required|array']);
        foreach ($request->order as $index => $id) {
            Partner::where('id', $id)->update(['order' => $index]);
        }
        return response()->json(['success' => true]);
    }

    private function validatePartner(Request $request, ?int $ignoreId = null): array
    {
        return $request->validate([
            'name'        => 'required|string|max:150',
            'website_url' => 'nullable|url|max:255',
            'description' => 'nullable|string|max:300',
            'order'       => 'nullable|integer|min:0',
            'is_active'   => 'nullable|boolean',
            'logo'        => 'nullable|image|mimes:jpg,jpeg,png,webp,svg|max:2048',
        ]);
    }
}
