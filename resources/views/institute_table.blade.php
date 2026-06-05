<table class="table table-bordered table-hover mt-3">
    <thead class="table-light">
        <tr>
            <th>Institute Name</th>
            <th>Course Name</th>
            <th>Address</th>
            <th>State</th>
            <th>District</th>
        </tr>
    </thead>
    <tbody>
        @forelse ($institutes as $institute)
            <tr>
                <td>{{ $institute->institute_name }} &nbsp; &nbsp; {{ $institute->institute_code }}</td>
                @php
                    $course = is_array($institute->course_name)
                        ? $institute->course_name
                        : json_decode($institute->course_name, true);
                @endphp

                <td>{{ $institute->course_name }}</td>
                <td>{{ $institute->address }} </td>
                <td>{{ $institute->state }}</td>
                <td>{{ $institute->district }} <br> {{ $institute->pincode }}</td>
            </tr>
        @empty
            <tr>
                <td colspan="7" class="text-center text-danger py-4">No Institutes Found!</td>
            </tr>
        @endforelse
    </tbody>
</table>

<div class="d-flex justify-content-center">
   {{ $institutes->links('pagination::bootstrap-5') }}
</div>
