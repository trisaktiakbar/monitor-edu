<x-guest.layout>
    <section class="features_area">
        <div class="container align-items-center">
            <div class="row justify-content-center align-items-center">
                <div class="col-lg-8 text-center">
                    <div class="main_title">
                        <div class="mt-5 pt-3">
                            <h2 class="mt-5 pt-5 text-purple font-weight-normal">CCTV</h2>
                        </div>
                        <p class="mb-0">
                            Realtime CCTV Monitoring Kelas Siswa
                        </p>
                    </div>
                </div>
            </div>
            <div class="row feature_inner justify-content-center">


                @forelse ($student_classes as $student_class)
                    <div class="col-md-6 col-lg-6">
                        <div class="card">

                            <div class="card-body">
                                <h4 class="card-title">
                                    {{ $student_class->class_name }}
                                </h4>

                                @forelse ($student_class->cctv as $cctv)
                                    <hr>
                                    <div class="py-3">
                                        <div>

                                            <iframe style="aspect-ratio: 16/9;"
                                                class="bg-dark rounded cursor-pointer w-100 ratio ratio-16x9"
                                                data-bs-toggle="modal" data-bs-target="#cctv{{ $cctv->id }}Modal"
                                                src="{{ $cctv->source }}" frameborder="0" allowfullscreen>
                                                Browser Anda tidak mendukung tag iframe.
                                            </iframe>

                                            <div class="d-flex align-items-center justify-content-between">
                                                <h5 class="card-title pb-0 pt-1 mb-0 cursor-pointer"
                                                    data-bs-toggle="modal"
                                                    data-bs-target="#cctv{{ $cctv->id }}Modal">{{ $cctv->name }}
                                                </h5>
                                            </div>

                                            <div class="modal fade" id="cctv{{ $cctv->id }}Modal" tabindex="-1"
                                                aria-labelledby="cctv{{ $cctv->id }}ModalLabel" aria-hidden="true">
                                                <div class="modal-dialog modal-fullscreen">
                                                    <div class="modal-content">
                                                        <div class="modal-header">
                                                            <h1 class="modal-title fs-5"
                                                                id="cctv{{ $cctv->id }}ModalLabel">
                                                                {{ $cctv->name }}
                                                            </h1>
                                                            <button type="button" class="btn-close"
                                                                data-bs-dismiss="modal" aria-label="Close"></button>
                                                        </div>
                                                        <div class="modal-body">
                                                            <div class="d-flex h-100 w-100 justify-content-center">
                                                                <iframe class="bg-dark rounded w-100"
                                                                    src="{{ $cctv->source }}" frameborder="0"
                                                                    allowfullscreen>
                                                                    Browser Anda tidak mendukung tag iframe.
                                                                </iframe>
                                                            </div>
                                                        </div>
                                                        <div class="modal-footer">
                                                            <button type="button" class="btn btn-secondary"
                                                                data-bs-dismiss="modal">Close</button>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>

                                        </div>
                                    </div>


                                @empty
                                @endforelse
                            </div>
                        </div>
                    </div>
                @empty
                @endforelse
            </div>
        </div>
    </section>
</x-guest.layout>
