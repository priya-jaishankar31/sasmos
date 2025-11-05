@extends('template')

@section('main')

	<!-- sv slider start here -->
	<div class="sv_slider_sec">
		<div class="container">
			<h3><span>{{trans('messages.home.world-leading')}}</span> {{trans('messages.home.tour-and-travels-booking')}} <br> {{trans('messages.home.website-pack')}}.</h3>
		</div>
	</div>


	<div class="container">
    <div class="mg-bn-forms-up">
      <div class="mg-book-now2 mg-book-now">
          <div class="row">
            <div class="col-md-12">
              <div class="mg-bn-forms">
                <form id="front-search-form" method="post" action="{{url('search')}}">

                    <div class="col-md-4 col-xs-6 input-mb">
                      <div class="input-group date mg-check-in col-xs-12">
					  <label>{{trans('messages.search_location.where')}}</label>
                        <input class="form-control" id="front-search-field" placeholder="{{trans('messages.home.where_want_to_go')}}" autocomplete="off" name="location" type="text" required>
                      </div>
                    </div>
                    <div class="col-md-2 col-xs-6 input-mb">
                      <div class="input-group date mg-check-in">
                   	  <label>{{trans('messages.search_location.when')}}</label>
                        <input class="form-control" name="checkin" id="front-search-checkin" placeholder="{{trans('messages.search.check_in')}}" autocomplete="off" type="text" readonly="readonly" required>
                      </div>
                    </div>
                    <div class="col-md-2 col-xs-6 input-mb">
                      <div class="input-group date mg-check-out">

						<label style="opacity:0;">When</label>
                        <input class="form-control" name="checkout" id="front-search-checkout" placeholder="{{trans('messages.search.check_out')}}" type="text" readonly="readonly" required>
                      </div>
                    </div>
                    <div class="col-md-2 col-xs-6 input-mb">
                      <div class="input-group date mg-check-out">
					  <label>{{trans('messages.search_location.guests')}}</label>
                        <select id="front-search-guests" class="form-control black-select">
                          <option value="1">1 {{trans('messages.home.guest')}}</option>
                          @for($i=1;$i<=16;$i++)
                            <option value="{{ $i }}"> {{ ($i == '16') ? $i.'+ '.'Guests' : $i.' '.'Guests' }} </option>
                          @endfor
                        </select>
                      </div>
                    </div>
                    <div class="col-md-2 col-xs-12 front-search">
                      <button type="submit" class="btn btn-main btn-block">{{trans('messages.home.search')}}</button>
                    </div>

                </form>
              </div>
            </div>
          </div>

      </div>
    </div>
	</div>

	<!-- listing start here -->
	 <div class="container">
		<div class="row margin-top60 sv_mob_margin-top0">
			<h3 class="sv_title text-center">{{trans('messages.home.most-viewed')}}</h3>
			<p class="sv_sub_title text-center">{{trans('messages.home.manage-your-booking')}}</p>
			<div class="margin-top50">

		 	<?php  foreach($properties as $i=>$svproperties) { if ($i > 2) break; ?>
			<?php //if($svproperties->cover_photo!='0' ) {  ?>
				<div class="col-md-4" style="margin-bottom:20px;">
					<div class="sv_listing">
							<?php if($svproperties->photo=="") { ?>
							<a href="{{URL::to('/')}}/properties/{{$svproperties->property_id}}"><img src="{{URL::to('/')}}/images/property/default-image.jpg" class="img-responsive sv_cover_pic"></a>

							<?php } else { ?>

							<a href="{{URL::to('/')}}/properties/{{$svproperties->property_id}}"><img src="{{URL::to('/')}}/images/property/{{$svproperties->property_id}}/{{$svproperties->photo }}" class="img-responsive sv_cover_pic"></a>
							<?php } ?>


						<div class="sv_overlay"></div>
							<p class="sv_price"><span>{{ Session::get('currency')  }}<?php //echo $svproperties->currency_code; ?></span> <?php echo $svproperties->price*$_SESSION['currencyrate'];?></p>
							<p class="sv_space_type"><?php echo $svproperties->beds; ?> {{trans('messages.home.bed-room')}}</p>

							<div class="sv_content">
								<h5><a href="{{URL::to('/')}}/properties/{{$svproperties->property_id}}"><?php echo $svproperties->name; ?></a></h5>
									<?php if($svproperties->profile_image=="") { ?>
										<img src="{{URL::to('/')}}/images/profile/avatar.jpg" class="img-responsive sv_cover_pic">
									<?php } else { ?>
										<img src="{{URL::to('/')}}/images/profile/{{$svproperties->id}}/{{$svproperties->profile_image }}" class="img-responsive">
									<?php } ?>
									<span><i class="fa fa-map-marker" aria-hidden="true"></i> <?php echo $svproperties->city; ?></span>
							</div>
					</div>
				</div>



			<?php  //} ?>
		<?php } ?>
		  </div>
	</div>
	</div>

	<!-- listing end here -->






    <div class="container">
      <div class="row margin-top40 sv_city">
	  <h3 class="sv_title text-center">{{trans('messages.home.popular-city')}}</h3>
			<p class="sv_sub_title text-center">{{trans('messages.home.popular-city-sub')}}</p>
		<div class="margin-top50">
<!-- $i=0;$i<= $city_count-1;$i++ -->

	 @for($i=0;$i<= 4;$i++)

        <div class="col-md-4" style="margin-bottom:15px;">
          <div class="ex-image-container" style="background-image:url( {{URL::to('/')}}/front/images/starting_cities/{{$starting_cities[$i]->image}} );">
            <a href="{{URL::to('/')}}/search?location={{$starting_cities[$i]->name}}&source=ds">
              <div class="ex-container">
                <div class="ex-center-content">
                    <div class="h2">
                      <strong>
                       {{$starting_cities[$i]->name}}
                      </strong>
                    </div>
                </div>
              </div>
            </a>
          </div>
        </div>
        @endfor
		</div>
      </div>
    </div>









	<!-- static content -->
	<div class="container sv_sec2">
			<div class="col-md-7"><img src="public/front/images/img.jpg" class="img-responsive"></div>
			<div class="col-md-5">
				<h4>{{trans('messages.home.hosting-opens-up-a')}}<br> {{trans('messages.home.home-of-opportunity')}}</h4>
				<p>{{trans('messages.home.earn-money-sharing')}} <br>{{trans('messages.home.your-extra-space-with-travelers')}}</p>
				<button>{{trans('messages.home.read-more')}}</button>
			</div>

	</div>


	<div class="sv_icon_sec">
	<div class="container">
		<div class="col-md-4">
			<i class="fa fa-phone" aria-hidden="true"></i>
			<h4>{{trans('messages.home.customer-support')}}</h4>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>
		<div class="col-md-4">
			<i class="fa fa-shield" aria-hidden="true"></i>
			<h4>{{trans('messages.home.guarantee')}}</h4>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>
		<div class="col-md-4">
			<i class="fa fa-check" aria-hidden="true"></i>
			<h4>{{trans('messages.home.verified-user-id')}}</h4>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>

	</div>
	</div>




@stop












