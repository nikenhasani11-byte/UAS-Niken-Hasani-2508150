@extends('layout.user')

@section('content')
		<!-- START HOME -->
		<section class="home_bg hb_height" style="background-image: url({{ asset('assetsUser/img/bg/home-bg.jpg') }}); background-size:cover; background-position: center center;">
			<div class="container">
				<div class="row">
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text ht_top">
						<h1><span>Your Ideas</span> 
						</br>
						Our Design!</h1>
						<p>Wujudkan design impianmu bersama RupaKa
						</br>
						Mudah, cepat dan profesional
						</p>
					</div>					
				  </div><!--- END COL -->
				  <div class="col-lg-6 col-sm-12 col-xs-12">
					<div class="hero-text-img" style="text-align: right; transform: translateX(70px);">
						<img src="{{ asset('assetsUser/img/home-img2.png') }}"
							class="img-fluid"
							alt="RupaKa Banner"
							style="width: 75%; max-width: 850px; height: auto; ">
					</div>					
				  </div><!--- END COL -->						  
				</div><!--- END ROW -->
			</div><!--- END CONTAINER -->
		</section>
		<!-- END  HOME -->			
@endsection
