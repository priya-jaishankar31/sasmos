<title>Become a Host</title>
@extends('template')

@section('main')



<div class="sv_banner">
	<img src="{{URL::to('/')}}/images/banner.jpg" class="img-responsive">
</div>



<div class="container sv_become">
	<div class="row">
		<div class="col-md-4">
			<h5>{{trans('messages.home.why-host-on-rent')}}</h5>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>
		<div class="col-md-4">
			<h5>{{trans('messages.home.you')}}'{{trans('messages.home.control')}}</h5>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>
		<div class="col-md-4">
			<h5>{{trans('messages.home.we')}}'{{trans('messages.home.every-step')}}</h5>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>
	</div>
</div>

<div class="container">
	<div class="row margin-top120 sv_mob_margin-top0">
		<h3 class="sv_title text-center margin-top60">{{trans('messages.home.rent-host')}}</h3>
		<p class="sv_sub_title text-center">{{trans('messages.home.manage-your-booking')}}</p>
		<div class="margin-top60">
			<div class="col-md-6">
				<img src="{{URL::to('/')}}/images/img1.jpg" class="img-responsive">
			</div>
			<div class="col-md-6">
				<h4>{{trans('messages.home.create-your-listing')}}</h4>
				<p class="margin-top20">{{trans('messages.home.lorem')}}.{{trans('messages.home.lorem')}}</p>
				<p>{{trans('messages.home.lorem')}}.</p>
			</div>
		</div>
	</div>
</div>



<div class="container">
	<div class="row">
		<div class="margin-top80">
			<div class="col-md-6">
				<h4>{{trans('messages.home.welcome-guest')}}</h4>
				<p class="margin-top20">{{trans('messages.home.lorem')}}.{{trans('messages.home.lorem')}}</p>
				<p>{{trans('messages.home.lorem')}}.</p>
			</div>
			<div class="col-md-6">
				<img src="{{URL::to('/')}}/images/img2.jpg" class="img-responsive">
			</div>
		</div>
	</div>
</div>
<div class="container">
	<div class="row">
		<div class="margin-top80">
			<div class="col-md-6">
				<img src="{{URL::to('/')}}/images/img3.jpg" class="img-responsive">
			</div>
			<div class="col-md-6">
				<h4>{{trans('messages.home.get-paid')}}</h4>
				<p class="margin-top20">{{trans('messages.home.lorem')}}.{{trans('messages.home.lorem')}}</p>
				<p>{{trans('messages.home.lorem')}}.</p>
			</div>

		</div>
	</div>
</div>


	<div class="sv_icon_sec margin-top60">
	<div class="container ">
		<h3>{{trans('messages.home.safety-on-rent')}}</h3>
		<div class="col-md-4">
			<i class="fa fa-shield" aria-hidden="true"></i>
			<h4>{{trans('messages.home.guarantee')}}</h4>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>
		<div class="col-md-4">
			<i class="fa fa-handshake-o" aria-hidden="true"></i>
			<h4>{{trans('messages.home.host-protection-insurance')}}</h4>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>

		<div class="col-md-4">
			<i class="fa fa-check" aria-hidden="true"></i>
			<h4>{{trans('messages.home.rent-is-built-on-trust')}}</h4>
			<p>{{trans('messages.home.lorem')}}.</p>
		</div>

	</div>
	</div>



	<div class="sv_faq">
<div class="container">

			<h3 class="text-center">{{trans('messages.home.faq')}}</h3>
<div class="col-md-6">
<h4>{{trans('messages.home.getting-started')}}</h4>
  <div class="panel-group" id="accordion" role="tablist" aria-multiselectable="true">
  <div class="panel panel-default">
    <div class="panel-heading active" role="tab" id="headingOne">
      <h4 class="panel-title">
        <a role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseOne" aria-expanded="true" aria-controls="collapseOne">
         {{trans('messages.home.can-i-share-room-on-rent')}}
        </a>
      </h4>
    </div>
    <div id="collapseOne" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne">
      <div class="panel-body">
       {{trans('messages.home.lorem')}}
      </div>
    </div>
  </div>
  <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="headingTwo">
      <h4 class="panel-title">
        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseTwo" aria-expanded="false" aria-controls="collapseTwo">
          {{trans('messages.home.who-can-be-on-rent-host')}}
        </a>
      </h4>
    </div>
    <div id="collapseTwo" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo">
      <div class="panel-body">
       {{trans('messages.home.lorem')}}
      </div>
    </div>
  </div>
  <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="headingThree">
      <h4 class="panel-title">
        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion" href="#collapseThree" aria-expanded="false" aria-controls="collapseThree">
         {{trans('messages.home.does-rent-screen-guest')}}
        </a>
      </h4>
    </div>
    <div id="collapseThree" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree">
      <div class="panel-body">
       {{trans('messages.home.lorem')}}
      </div>
    </div>
  </div>
</div>
</div>


<div class="col-md-6">
<h4>{{trans('messages.home.earnings')}}</h4>
  <div class="panel-group" id="accordion1" role="tablist" aria-multiselectable="true">
  <div class="panel panel-default">
    <div class="panel-heading active" role="tab" id="headingOne1">
      <h4 class="panel-title">
        <a role="button" data-toggle="collapse" data-parent="#accordion1" href="#collapseOne1" aria-expanded="true" aria-controls="collapseOne1">
         {{trans('messages.home.how-should-i-price-my-listing-on-rent')}}
        </a>
      </h4>
    </div>
    <div id="collapseOne1" class="panel-collapse collapse in" role="tabpanel" aria-labelledby="headingOne1">
      <div class="panel-body">
       {{trans('messages.home.lorem')}}
      </div>
    </div>
  </div>
  <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="headingTwo1">
      <h4 class="panel-title">
        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion1" href="#collapseTwo1" aria-expanded="false" aria-controls="collapseTwo1">
          {{trans('messages.home.how-do-rent-payments-work')}}
        </a>
      </h4>
    </div>
    <div id="collapseTwo1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingTwo1">
      <div class="panel-body">
       {{trans('messages.home.lorem')}}
      </div>
    </div>
  </div>
  <div class="panel panel-default">
    <div class="panel-heading" role="tab" id="headingThree1">
      <h4 class="panel-title">
        <a class="collapsed" role="button" data-toggle="collapse" data-parent="#accordion1" href="#collapseThree1" aria-expanded="false" aria-controls="collapseThree1">
         {{trans('messages.home.does-rent-provide-any-insurance-for-hosts')}}
        </a>
      </h4>
    </div>
    <div id="collapseThree1" class="panel-collapse collapse" role="tabpanel" aria-labelledby="headingThree1">
      <div class="panel-body">
       {{trans('messages.home.lorem')}}
      </div>
    </div>
  </div>
</div>
</div>


	</div>
</div>




<div class="sv_bg" >
	<div class="container">
			<div class="col-md-6">
				<h3>{{trans('messages.home.start-creating-your-listing')}}</h3>
				<button>{{trans('messages.home.get-started')}}</button>
			</div>
	</div>
</div>

@stop















