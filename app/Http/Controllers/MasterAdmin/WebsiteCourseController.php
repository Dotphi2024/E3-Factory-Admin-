<?php

namespace App\Http\Controllers\MasterAdmin;

use App\Http\Controllers\Controller;
use App\Models\WebsiteCourse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class WebsiteCourseController extends Controller
{
    public function list()
    {
        $websiteCourses = WebsiteCourse::orderBy('id', 'desc')->get();
        return view('master.website_course.list', compact('websiteCourses'));
    }

    public function add()
    {
        return view('master.website_course.create');
    }

    public function store(Request $request)
    {
        $validator = $this->validateCourse($request);
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->getMessageBag()->first())->withInput();
        }

        $course = new WebsiteCourse();
        $course->added_by = Auth::user()->id;
        $this->saveCourse($course, $request);

        return redirect()->route('master.website-courses.list')->with('success', 'Course Added Successfully');
    }

    public function edit($id)
    {
        $course = WebsiteCourse::findOrFail($id);
        return view('master.website_course.edit', compact('course'));
    }

    public function update(Request $request, $id)
    {
        $validator = $this->validateCourse($request);
        if ($validator->fails()) {
            return redirect()->back()->with('error', $validator->getMessageBag()->first())->withInput();
        }

        $course = WebsiteCourse::findOrFail($id);
        $this->saveCourse($course, $request);

        return redirect()->route('master.website-courses.list')->with('success', 'Course Updated Successfully');
    }

    public function delete($id)
    {
        $course = WebsiteCourse::findOrFail($id);
        foreach (['image', 'calendar_image'] as $field) {
            if ($course->$field && file_exists(public_path('uploads/website-courses/' . $course->$field))) {
                unlink(public_path('uploads/website-courses/' . $course->$field));
            }
        }
        $course->delete();

        return redirect()->route('master.website-courses.list')->with('success', 'Course Deleted Successfully');
    }

    private function validateCourse(Request $request)
    {
        return Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'category' => 'nullable|string|max:255',
            'instructor' => 'nullable|string|max:255',
            'duration' => 'nullable|string|max:255',
            'start_date' => 'nullable|string|max:255',
            'original_price' => 'nullable|numeric|min:0',
            'price' => 'nullable|numeric|min:0',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'calendar_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:4096',
            'description' => 'nullable|string',
            'enrollment_details' => 'nullable|string',
            'highlights' => 'nullable|string',
            'requirements' => 'nullable|string',
            'tags' => 'nullable|string|max:500',
            'audience' => 'nullable|string',
        ]);
    }

    private function saveCourse(WebsiteCourse $course, Request $request): void
    {
        $course->name = $request->name;
        $course->category = $request->category;
        $course->instructor = $request->instructor;
        $course->duration = $request->duration;
        $course->start_date = $request->start_date;
        $course->original_price = $request->original_price;
        $course->price = $request->price;
        $course->description = $request->description;
        $course->enrollment_details = $request->enrollment_details;
        $course->highlights = $request->highlights;
        $course->requirements = $request->requirements;
        $course->tags = $request->tags;
        $course->audience = $request->audience;
        $course->is_active = $request->has('is_active') ? 1 : 0;

        foreach (['image', 'calendar_image'] as $field) {
            if ($request->hasFile($field)) {
                $this->uploadCourseImage($course, $request, $field);
            }
        }

        $course->save();
    }

    private function uploadCourseImage(WebsiteCourse $course, Request $request, string $field): void
    {
        $uploadDir = public_path('uploads/website-courses');
        if ($course->$field && file_exists($uploadDir . '/' . $course->$field)) {
            unlink($uploadDir . '/' . $course->$field);
        }
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }
        $file = $request->file($field);
        $fileName = time() . '_' . $field . '_' . str_replace(' ', '-', $file->getClientOriginalName());
        $file->move($uploadDir, $fileName);
        $course->$field = $fileName;
    }
}
