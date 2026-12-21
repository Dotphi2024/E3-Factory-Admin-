<div class="row g-3 needs-validation">
    <div class="col-md-6">
        <label for="name" class="form-label">Course Title</label>
        <input type="text" class="form-control" id="name" name="name"
            value="{{ old('name', $course->name ?? '') }}" placeholder="e.g. E3 in Actions Series" required>
        <div class="valid-feedback">Looks good!</div>
    </div>
    <div class="col-md-6">
        <label for="category" class="form-label">Category</label>
        <input type="text" class="form-control" id="category" name="category"
            value="{{ old('category', $course->category ?? '') }}" placeholder="e.g. Complete Family Education">
    </div>
    <div class="col-md-4">
        <label for="instructor" class="form-label">Instructor</label>
        <input type="text" class="form-control" id="instructor" name="instructor"
            value="{{ old('instructor', $course->instructor ?? '') }}" placeholder="e.g. Avinash Sisode">
    </div>
    <div class="col-md-4">
        <label for="duration" class="form-label">Duration</label>
        <input type="text" class="form-control" id="duration" name="duration"
            value="{{ old('duration', $course->duration ?? '') }}" placeholder="e.g. 9 Months">
    </div>
    <div class="col-md-4">
        <label for="start_date" class="form-label">Start Date</label>
        <input type="text" class="form-control" id="start_date" name="start_date"
            value="{{ old('start_date', $course->start_date ?? '') }}" placeholder="e.g. 1st September">
    </div>
    <div class="col-md-4">
        <label for="original_price" class="form-label">Original Price (₹)</label>
        <input type="number" step="0.01" min="0" class="form-control" id="original_price" name="original_price"
            value="{{ old('original_price', $course->original_price ?? '') }}" placeholder="e.g. 25000">
    </div>
    <div class="col-md-4">
        <label for="price" class="form-label">Offer / Selling Price (₹)</label>
        <input type="number" step="0.01" min="0" class="form-control" id="price" name="price"
            value="{{ old('price', $course->price ?? '') }}" placeholder="e.g. 10000">
    </div>
    <div class="col-md-4 d-flex align-items-end">
        <div class="form-check form-switch mb-2">
            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1"
                {{ old('is_active', $course->is_active ?? 1) ? 'checked' : '' }}>
            <label class="form-check-label" for="is_active">Active</label>
        </div>
    </div>
    <div class="col-md-6">
        <label for="image" class="form-label">Course Banner Image</label>
        <input type="file" class="form-control" id="image" name="image" accept="image/*">
        @if (!empty($course?->image))
            <div class="mt-2">
                <img src="{{ asset('uploads/website-courses/' . $course->image) }}" alt="{{ $course->name }}"
                    style="height: 60px; width: auto; border-radius: 6px; object-fit: cover;">
            </div>
        @endif
    </div>
    <div class="col-md-6">
        <label for="calendar_image" class="form-label">Schedule / Calendar Image</label>
        <input type="file" class="form-control" id="calendar_image" name="calendar_image" accept="image/*">
        @if (!empty($course?->calendar_image))
            <div class="mt-2">
                <img src="{{ asset('uploads/website-courses/' . $course->calendar_image) }}" alt="Schedule Calendar"
                    style="height: 60px; width: auto; border-radius: 6px; object-fit: cover;">
            </div>
        @endif
    </div>
    <div class="col-12">
        <label for="description" class="form-label">About Course</label>
        <textarea class="form-control" id="description" name="description" rows="4"
            placeholder="Detailed description about the course...">{{ old('description', $course->description ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <label for="enrollment_details" class="form-label">Enrollment Details (Fee Breakdown / Notes)</label>
        <textarea class="form-control" id="enrollment_details" name="enrollment_details" rows="3"
            placeholder="For Today: ₹10,000&#10;Afterwards: ₹15,000">{{ old('enrollment_details', $course->enrollment_details ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label for="highlights" class="form-label">What You'll Learn / Highlights (one per line)</label>
        <textarea class="form-control" id="highlights" name="highlights" rows="4"
            placeholder="22 classrooms (online sessions)&#10;3 Weekends (full day offline session)">{{ old('highlights', $course->highlights ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label for="requirements" class="form-label">Requirements (one per line)</label>
        <textarea class="form-control" id="requirements" name="requirements" rows="4"
            placeholder="Commitment to attend all sessions&#10;Willingness to engage in self-reflection&#10;Basic understanding of leadership concepts">{{ old('requirements', $course->requirements ?? '') }}</textarea>
    </div>
    <div class="col-md-6">
        <label for="tags" class="form-label">Tags (comma-separated)</label>
        <input type="text" class="form-control" id="tags" name="tags"
            value="{{ old('tags', $course->tags ?? '') }}" placeholder="e.g. E3, E3 in Actions Series">
    </div>
    <div class="col-md-6">
        <label for="audience" class="form-label">Target Audience (one per line)</label>
        <textarea class="form-control" id="audience" name="audience" rows="3"
            placeholder="Individuals seeking to enhance their leadership skills and integrate E3 principles into their daily lives.">{{ old('audience', $course->audience ?? '') }}</textarea>
    </div>
    <div class="col-12">
        <button class="btn btn-primary" type="submit">{{ $submitLabel ?? 'Submit' }}</button>
    </div>
</div>
