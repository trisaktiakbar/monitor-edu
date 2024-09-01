<x-admin.layout>

    <div class="pagetitle">
        <h1>Dashboard</h1>
        <nav>
            <ol class="breadcrumb">
                <li class="breadcrumb-item"><a href="/admin/dashboard">Dashboard</a></li>
                <li class="breadcrumb-item"><a href="/admin/course">Courses</a></li>
                <li class="breadcrumb-item"><a href="/admin/course/show/{{ $course->slug }}">{{ $course->title }}</a>
                </li>
                <li class="breadcrumb-item"><a
                        href="/admin/course/show/{{ $course->slug }}">{{ $course_entry->title }}</a>
                </li>
                <li class="breadcrumb-item active">New Content</li>
            </ol>
        </nav>
    </div>

    <section class="section dashboard">
        <div class="row">
            <div class="col-12 col-md-8 col-lg-8">
                <div class="card">
                    <div class="card-body">
                        <form action="/admin/course/{{ $course->slug }}/new-content/{{ $course_entry->slug }}/store"
                            method="post" enctype="multipart/form-data">

                            @csrf

                            <h5 class="card-title">New Content</h5>

                            <div class="mb-3">
                                <div class="form-floating">
                                    <input type="text" class="form-control @error('title') is-invalid @enderror"
                                        id="title" name="title" placeholder="Title">
                                    <label for="title">Title</label>
                                    @error('title')
                                        <div class="form-text text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>
                            <div class="mb-3">
                                <div class="form-floating ">
                                    <textarea class="form-control @error('description') is-invalid @enderror" placeholder="Description" id="description"
                                        name="description" style="height: 200px;"></textarea>
                                    <label for="description">Description</label>
                                    @error('description')
                                        <div class="form-text text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>

                            </div>

                            <div class="mb-3">
                                <input type="file" class="form-control" id="file" name="file"
                                    placeholder="File Attachments">
                            </div>

                            <h5 class="card-title">Submission</h5>


                            <div class="mb-3">
                                <div class="form-check">
                                    <input class="form-check-input" type="checkbox" id="enable_submission"
                                        name="enable_submission">
                                    <label class="form-check-label" for="enable_submission">
                                        Enable Submission
                                    </label>
                                </div>
                            </div>

                            <div class="mb-3">
                                <div class="form-floating" style="width: 190px">
                                    <input type="datetime-local"
                                        class="form-control @error('deadline') is-invalid @enderror" id="deadline"
                                        name="deadline" placeholder="Deadline" disabled
                                        min={{ now()->format('Y-m-d\TH:i') }} value={{ now()->format('Y-m-d\TH:i') }}>
                                    <label for="deadline">Deadline</label>
                                    @error('deadline')
                                        <div class="form-text text-danger">
                                            {{ $message }}
                                        </div>
                                    @enderror
                                </div>
                            </div>


                            <div class="mt-4">
                                <a href="/admin/course/show/{{ $course->slug }}" type="button"
                                    class="btn btn-outline-secondary" title="Back">
                                    <i class="bi bi-chevron-left"></i>
                                </a>
                                <button type="submit" class="btn btn-primary" title="Submit">Submit</button>
                            </div>


                        </form>
                    </div>

                </div>
            </div>
        </div>
    </section>

    <script>
        let deadlineEl = document.getElementById('deadline');
        document.getElementById('enable_submission').addEventListener('change', () => {
            if (event.currentTarget.checked) {
                deadlineEl.disabled = false;
            } else {
                deadlineEl.disabled = true;

            }
        })
    </script>

</x-admin.layout>
