@extends('frontend.layouts.main')
@section('main-container')
    <!-- ======= Departments Section ======= -->
    <section id="departments" class="departments">
        <div class="container" data-aos="fade-up">

            <div class="section-title">
                <h2>Departments</h2>
                <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint
                    consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat
                    sit in iste officiis commodi quidem hic quas.</p>
            </div>
            <div class="row" data-aos="fade-up" data-aos-delay="100">
                <div class="col-lg-4 mb-5 mb-lg-0">
                    <ul class="nav nav-tabs flex-column">
                        @foreach ($departments as $index => $department)
                            <li class="nav-item">
                                <a class="nav-link {{ $index === 0 ? 'active show' : '' }}" data-bs-toggle="tab"
                                    data-bs-target="#tab{{ $department->id }}">
                                    <h4>{{ $department->depart_name }}</h4>
                                    <p>{{ $department->about }}</p>
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </div>
                <div class="col-lg-8">
                    <div class="tab-content">
                        @foreach ($departments as $index => $department)
                            <div class="tab-pane {{ $index === 0 ? 'active show' : '' }}" id="tab{{ $department->id }}">
                                <h3>{{ $department->depart_name }}</h3>
                                <p class="fst-italic">{{ $department->about }}</p>
                                <img src="{{ asset('uploads/' . $department->img) }}" alt="depart_img" class="img-fluid">
                                <p>{{ $department->description }}</p>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @if ($departments->isEmpty())
                <div class="col-12 text-center">
                    <h4>Department is not available</h4>
                </div>
            @endif

        </div><!-- End department posts list -->
        <div class="d-flex justify-content-end mt-3">
            {{ $departments->links() }}
        </div>
        </div>
    </section><!-- End Departments Section -->
@endsection
