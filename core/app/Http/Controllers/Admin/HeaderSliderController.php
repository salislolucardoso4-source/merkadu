<?php

namespace App\Http\Controllers\Admin;

use App\HeaderSlider;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class HeaderSliderController extends Controller
{
    protected function uploadPath(): string
    {
        $path = base_path('../assets/images/header_sliders');
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        return $path;
    }

    public function index()
    {
        $page_title = 'Header Sliders';
        $empty_message = 'No header slider found.';
        $sliders = HeaderSlider::orderBy('sort_order', 'asc')->orderBy('id', 'desc')->paginate(getPaginate());

        return view('admin.header_sliders.index', compact('page_title', 'empty_message', 'sliders'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:180',
            'badge'       => 'nullable|string|max:80',
            'subtitle'    => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:60',
            'button_link' => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        $slider = new HeaderSlider();
        $slider->badge       = $request->badge;
        $slider->title       = $request->title;
        $slider->subtitle    = $request->subtitle;
        $slider->button_text = $request->button_text;
        $slider->button_link = $request->button_link;
        $slider->sort_order  = (int) ($request->sort_order ?? 0);
        $slider->status      = $request->has('status') ? 1 : 0;

        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $filename = 'slider_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($this->uploadPath(), $filename);
            $slider->image = $filename;
        }

        $slider->save();

        $notify[] = ['success', 'Header slider created successfully.'];
        return back()->withNotify($notify);
    }

    public function update(Request $request, $id)
    {
        $slider = HeaderSlider::findOrFail($id);

        $request->validate([
            'title'       => 'required|string|max:180',
            'badge'       => 'nullable|string|max:80',
            'subtitle'    => 'nullable|string|max:500',
            'button_text' => 'nullable|string|max:60',
            'button_link' => 'nullable|string|max:255',
            'sort_order'  => 'nullable|integer|min:0',
            'image'       => 'nullable|image|mimes:jpg,jpeg,png,webp,gif|max:4096',
        ]);

        $slider->badge       = $request->badge;
        $slider->title       = $request->title;
        $slider->subtitle    = $request->subtitle;
        $slider->button_text = $request->button_text;
        $slider->button_link = $request->button_link;
        $slider->sort_order  = (int) ($request->sort_order ?? 0);
        $slider->status      = $request->has('status') ? 1 : 0;

        if ($request->hasFile('image')) {
            if ($slider->image) {
                $oldFile = $this->uploadPath() . DIRECTORY_SEPARATOR . $slider->image;
                if (file_exists($oldFile)) {
                    @unlink($oldFile);
                }
            }
            $file = $request->file('image');
            $filename = 'slider_' . uniqid() . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($this->uploadPath(), $filename);
            $slider->image = $filename;
        }

        $slider->save();

        $notify[] = ['success', 'Header slider updated successfully.'];
        return back()->withNotify($notify);
    }

    public function toggleStatus($id)
    {
        $slider = HeaderSlider::findOrFail($id);
        $slider->status = !$slider->status;
        $slider->save();

        $notify[] = ['success', 'Slider status updated successfully.'];
        return back()->withNotify($notify);
    }

    public function destroy($id)
    {
        $slider = HeaderSlider::findOrFail($id);

        if ($slider->image) {
            $oldFile = $this->uploadPath() . DIRECTORY_SEPARATOR . $slider->image;
            if (file_exists($oldFile)) {
                @unlink($oldFile);
            }
        }

        $slider->delete();

        $notify[] = ['success', 'Header slider deleted successfully.'];
        return back()->withNotify($notify);
    }
}
