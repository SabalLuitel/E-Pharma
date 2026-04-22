@extends('frontend.layouts.main')
@section('main-container')
  



    <!-- ======= About Us Section ======= -->
    <section id="about" class="about">
      <div class="container" data-aos="fade-up">
       
          
      

        <div class="section-title">
          <h2>About Us</h2>
          <p>Magnam dolores commodi suscipit. Necessitatibus eius consequatur ex aliquid fuga eum quidem. Sit sint consectetur velit. Quisquam quos quisquam cupiditate. Et nemo qui impedit suscipit alias ea. Quia fugiat sit in iste officiis commodi quidem hic quas.</p>
        </div>
        

        <div class="row">
          @foreach ($abouts as $about )
          <div class="col-lg-6" data-aos="fade-right">
            <img src="{{url('frontend/assets/img/about.jpg')}}" class="img-fluid" alt="">
          </div>
          <div class="col-lg-6 pt-4 pt-lg-0 content" data-aos="fade-left">
            <h3>{{$about->sub_title}}</h3>
            <p class="fst-italic">
              {{$about->sub_desc}}
            </p>
            
            <p>
              {{$about->sub_desc}}
            </p>
          </div>
        </div>

      </div>
      @endforeach
    </section><!-- End About Us Section -->

  @endsection


 