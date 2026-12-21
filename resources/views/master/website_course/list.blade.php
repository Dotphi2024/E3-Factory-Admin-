@extends('master.layout.layout')
@section('main_content')
    <h6 class="mb-0 text-uppercase">Course List</h6>
    <hr />
    <div class="card">
        <div class="card-body">
            @can('course add')
                <a href="{{ route('master.website-courses.add') }}">
                    <div class="col" style="float: right">
                        <button type="button" class="btn btn-primary px-5">Add New Course</button>
                    </div>
                </a>
            @endcan
            <br><br>
            <hr>
            <div class="table-responsive">
                <table id="example" class="table table-striped table-bordered" style="width:100%">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Image</th>
                            <th>Course Title</th>
                            <th>Category</th>
                            <th>Instructor</th>
                            <th>Price</th>
                            <th>Status</th>
                            <th>Created At</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($websiteCourses as $course)
                            <tr>
                                <td>{{ $loop->iteration }}</td>
                                <td>
                                    @if ($course->image)
                                        <img src="{{ asset('uploads/website-courses/' . $course->image) }}" alt="{{ $course->name }}"
                                            style="height: 45px; width: 65px; object-fit: cover; border-radius: 6px;">
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>{{ $course->name }}</td>
                                <td>{{ $course->category ?? '-' }}</td>
                                <td>{{ $course->instructor ?? '-' }}</td>
                                <td>
                                    @if ($course->price !== null)
                                        ₹{{ number_format($course->price, 2) }}
                                        @if ($course->original_price !== null && $course->original_price > $course->price)
                                            <br><small class="text-muted text-decoration-line-through">₹{{ number_format($course->original_price, 2) }}</small>
                                        @endif
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <span class="badge {{ $course->is_active ? 'bg-success' : 'bg-secondary' }}">
                                        {{ $course->is_active ? 'Active' : 'Inactive' }}
                                    </span>
                                </td>
                                <td>{{ $course->created_at ? $course->created_at->format('d-m-Y') : '-' }}</td>
                                <td>
                                    @can('course edit')
                                        <a href="{{ route('master.website-courses.edit', $course->id) }}"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="feather feather-edit-2">
                                                <path d="M17 3a2.828 2.828 0 1 1 4 4L7.5 20.5 2 22l1.5-5.5L17 3z"></path>
                                            </svg>
                                        </a>
                                        &nbsp;&nbsp;
                                    @endcan
                                    @can('course delete')
                                        <a href="{{ route('master.website-courses.delete', $course->id) }}"><svg
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                                stroke-linecap="round" stroke-linejoin="round" class="feather feather-delete">
                                                <path d="M21 4H8l-7 8 7 8h13a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2z"></path>
                                                <line x1="18" y1="9" x2="12" y2="15"></line>
                                                <line x1="12" y1="9" x2="18" y2="15"></line>
                                            </svg>
                                        </a>
                                    @endcan
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
