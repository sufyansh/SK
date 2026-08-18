<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Popup;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PopupController extends Controller
{
    /* ── LIST ── */
    public function index()
    {
        $popups = Popup::latest()->paginate(10);

        return view('admin.popups.index', compact('popups'));
    }

    /* ── CREATE FORM ── */
    public function create()
    {
        return view('admin.popups.create');
    }

    /* ── STORE ── */
    public function store(Request $request)
    {
        $data = $request->validate([
            'title'         => 'nullable|string|max:255',
            'description'   => 'nullable|string|max:1000',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:3072',
            'button_text'   => 'nullable|string|max:80',
            'button_url'    => 'nullable|url|max:500',
            'display_on'    => 'required|in:every_visit,once_per_session,once_per_day',
            'delay_seconds' => 'required|integer|min:0|max:60',
            'is_active'     => 'sometimes|boolean',
        ]);

        /*
         * Upload image directly to:
         * public/popups/
         */
        if ($request->hasFile('image')) {

            $uploadPath = public_path('storage/popups');

            // Create folder if it doesn't exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file = $request->file('image');

            $fileName = time() . '_' . Str::random(10) . '.' .
                        $file->getClientOriginalExtension();

            $file->move($uploadPath, $fileName);

            // Store relative path in database
            $data['image'] = 'popups/' . $fileName;
        }

        $data['is_active'] = $request->boolean('is_active');

        // Deactivate all other popups when saving a new active popup
        if ($data['is_active']) {
            Popup::query()->update([
                'is_active' => false
            ]);
        }

        Popup::create($data);

        return redirect()
            ->route('admin.popups.index')
            ->with('success', 'Popup created successfully!');
    }

    /* ── EDIT FORM ── */
    public function edit(Popup $popup)
    {
        return view('admin.popups.edit', compact('popup'));
    }

    /* ── UPDATE ── */
    public function update(Request $request, Popup $popup)
    {
        $data = $request->validate([
            'title'         => 'nullable|string|max:255',
            'description'   => 'nullable|string|max:1000',
            'image'         => 'nullable|image|mimes:jpg,jpeg,png,gif,webp|max:3072',
            'button_text'   => 'nullable|string|max:80',
            'button_url'    => 'nullable|url|max:500',
            'display_on'    => 'required|in:every_visit,once_per_session,once_per_day',
            'delay_seconds' => 'required|integer|min:0|max:60',
            'is_active'     => 'sometimes|boolean',
        ]);

        /*
         * Upload new image directly to:
         * public/popups/
         */
        if ($request->hasFile('image')) {

            // Delete old image
            if ($popup->image) {
                $oldImage = public_path('storage/' .$popup->image);

                if (file_exists($oldImage)) {
                    unlink($oldImage);
                }
            }

            $uploadPath = public_path('storage/popups');

            // Create folder if it doesn't exist
            if (!file_exists($uploadPath)) {
                mkdir($uploadPath, 0755, true);
            }

            $file = $request->file('image');

            $fileName = time() . '_' . Str::random(10) . '.' .
                        $file->getClientOriginalExtension();

            $file->move($uploadPath, $fileName);

            // Store relative path in database
            $data['image'] = 'popups/' . $fileName;
        }

        $data['is_active'] = $request->boolean('is_active');

        // Only one popup can be active
        if ($data['is_active']) {
            Popup::where('id', '!=', $popup->id)
                ->update([
                    'is_active' => false
                ]);
        }

        $popup->update($data);

        return redirect()
            ->route('admin.popups.index')
            ->with('success', 'Popup updated successfully!');
    }

    /* ── TOGGLE ACTIVE ── */
    public function toggle(Popup $popup)
    {
        $newState = ! $popup->is_active;

        // Only one popup active at a time
        if ($newState) {
            Popup::query()->update([
                'is_active' => false
            ]);
        }

        $popup->update([
            'is_active' => $newState
        ]);

        return back()->with('success', 'Popup status updated.');
    }

    /* ── DELETE ── */
    public function destroy(Popup $popup)
    {
        // Delete image from public/storage/popups/
        if ($popup->image) {
            $imagePath = public_path('storage/' .$popup->image);

            if (file_exists($imagePath)) {
                unlink($imagePath);
            }
        }

        $popup->delete();

        return back()->with('success', 'Popup deleted.');
    }
}

